<?php

namespace App\Services;

use App\Models\ApprovedAbsence;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AttendanceProcessingService
{
    /**
     * Process a verified student's attendance.
     *
     * The sixth argument supports both:
     * - An integer selected schedule ID (existing callers).
     * - A classroom number string (classroom-based device callers).
     *
     * The seventh argument optionally supplies the classroom number
     * when a selected schedule ID is also provided.
     */
    public function process(
        Student $student,
        Device $device,
        string $eventId,
        string $rfidUid,
        int $fingerprintTemplateId,
        int|string|null $selectedScheduleId = null,
        ?string $classroomNumber = null
    ): array {
        // Backward compatibility:
        // If the sixth argument is a string, treat it as the classroom.
        if (is_string($selectedScheduleId) && $classroomNumber === null) {
            $classroomNumber = $selectedScheduleId;
            $selectedScheduleId = null;
        }

        $selectedScheduleId = is_numeric($selectedScheduleId)
            ? (int) $selectedScheduleId
            : null;

        $classroomNumber = $classroomNumber !== null
            ? trim($classroomNumber)
            : null;

        $result = DB::transaction(function () use (
            $student,
            $device,
            $eventId,
            $rfidUid,
            $fingerprintTemplateId,
            $selectedScheduleId,
            $classroomNumber
        ) {
            $timezone = 'Asia/Manila';
            $now = now($timezone);
            $currentDate = $now->toDateString();
            $currentTime = $now->format('H:i:s');
            $weekday = strtolower($now->format('l'));

            // Lock the student record during attendance processing.
            $student = Student::query()
                ->whereKey($student->id)
                ->lockForUpdate()
                ->first();

            if (!$student || $student->enrollment_status !== 'active') {
                return $this->rejected(
                    'Student is not currently active.',
                    $classroomNumber ?? ''
                );
            }

            // Check approved absence for the current date.
            $approvedAbsence = ApprovedAbsence::query()
                ->where('student_id', $student->id)
                ->whereDate('absence_date', $currentDate)
                ->exists();

            if ($approvedAbsence) {
                return $this->rejected(
                    'Attendance cannot be recorded because this student has an approved absence today.',
                    $classroomNumber ?? ''
                );
            }

            /*
             * Find active schedules assigned to this student.
             *
             * If a schedule ID was supplied, use that schedule.
             * Otherwise, match the classroom selected on the device.
             */
            $assignedSchedules = Schedule::query()
                ->where('is_active', true)
                ->whereHas('students', function ($query) use ($student) {
                    $query->where('students.id', $student->id)
                        ->where('students.enrollment_status', 'active');
                })
                ->when(
                    $selectedScheduleId !== null,
                    fn ($query) => $query->whereKey($selectedScheduleId)
                )
                ->when(
                    $classroomNumber !== null && $classroomNumber !== '',
                    fn ($query) => $query->whereRaw(
                        'TRIM(classroom) = ?',
                        [$classroomNumber]
                    )
                )
                ->orderBy('id')
                ->get();

            if ($assignedSchedules->isEmpty()) {
                if ($selectedScheduleId !== null) {
                    return $this->rejected(
                        'This student does not belong to the selected active schedule.',
                        $classroomNumber ?? ''
                    );
                }

                if ($classroomNumber === null || $classroomNumber === '') {
                    return $this->rejected(
                        'No classroom or schedule was selected on the attendance device.',
                        ''
                    );
                }

                return $this->rejected(
                    "Student is not assigned to an active schedule in classroom {$classroomNumber}.",
                    $classroomNumber
                );
            }

            /*
             * Keep schedules that:
             * - Include the current weekday; and
             * - Have an active attendance window, or an unfinished
             *   attendance record that is eligible for Time Out.
             */
            $matchingSchedules = $assignedSchedules
                ->filter(function (Schedule $schedule) use (
                    $weekday,
                    $currentTime,
                    $student,
                    $currentDate,
                    $timezone
                ) {
                    $days = $schedule->school_days ?? [];

                    if (is_string($days)) {
                        $days = json_decode($days, true) ?? [];
                    }

                    if (!is_array($days)) {
                        return false;
                    }

                    $validDays = array_map(
                        fn ($day) => strtolower(trim((string) $day)),
                        $days
                    );

                    if (!in_array($weekday, $validDays, true)) {
                        return false;
                    }

                    // An unfinished attendance remains eligible for Time Out.
                    $unfinishedAttendance = Attendance::query()
                        ->where('student_id', $student->id)
                        ->where('schedule_id', $schedule->id)
                        ->whereDate('attendance_date', $currentDate)
                        ->whereNotNull('time_in')
                        ->whereNull('time_out')
                        ->exists();

                    if ($unfinishedAttendance) {
                        return true;
                    }

                    // A new Time In must be within the configured window.
                    if (
                        !$schedule->attendance_start_time ||
                        !$schedule->attendance_cutoff
                    ) {
                        return false;
                    }

                    $start = Carbon::parse(
                        $currentDate . ' ' . $schedule->attendance_start_time,
                        $timezone
                    )->format('H:i:s');

                    $cutoff = Carbon::parse(
                        $currentDate . ' ' . $schedule->attendance_cutoff,
                        $timezone
                    )->format('H:i:s');

                    return $currentTime >= $start
                        && $currentTime <= $cutoff;
                })
                ->values();

            if ($matchingSchedules->isEmpty()) {
                return $this->rejected(
                    "No attendance schedule for classroom "
                    . ($classroomNumber ?? 'selected')
                    . " matches the current day and time. Check the schedule's school days and attendance hours.",
                    $classroomNumber ?? ''
                );
            }

            /*
             * Do not arbitrarily select a schedule if more than one
             * schedule matches the student, classroom, day and time.
             */
            if ($matchingSchedules->count() > 1) {
                $conflicts = $matchingSchedules
                    ->map(function (Schedule $schedule) {
                        return 'Classroom '
                            . ($schedule->classroom ?? 'Unassigned')
                            . ' ('
                            . ($schedule->name ?? 'Schedule #' . $schedule->id)
                            . ')';
                    })
                    ->implode(', ');

                Log::warning('Ambiguous attendance schedule match.', [
                    'student_id' => $student->id,
                    'event_id' => $eventId,
                    'classroom_number' => $classroomNumber,
                    'selected_schedule_id' => $selectedScheduleId,
                    'matching_schedule_ids' => $matchingSchedules->pluck('id')->all(),
                    'matching_schedules' => $conflicts,
                    'device_id' => $device->id,
                ]);

                return $this->rejected(
                    'Attendance rejected because more than one assigned schedule matches the current time: '
                    . $conflicts
                    . '. Please ask the administrator to correct the overlapping schedules.',
                    $classroomNumber ?? ''
                );
            }

            /** @var Schedule $schedule */
            $schedule = $matchingSchedules->first();

            $resolvedClassroom = (string) ($schedule->classroom ?? '');

            // Retrieve and lock today's attendance record, if one exists.
            $attendance = Attendance::query()
                ->where('student_id', $student->id)
                ->where('schedule_id', $schedule->id)
                ->whereDate('attendance_date', $currentDate)
                ->lockForUpdate()
                ->first();

            /*
             * EXISTING ATTENDANCE
             *
             * Completed:
             * - Do not record another scan.
             *
             * Timed in:
             * - Allow Time Out only at or after the scheduled time.
             */
            if ($attendance) {
                if ($attendance->time_out !== null) {
                    return $this->attendanceResponse(
                        $attendance,
                        $schedule,
                        $now,
                        'already_completed',
                        'Time In and Time Out have already been recorded for this schedule today.',
                        false
                    );
                }

                if ($attendance->time_in !== null) {
                    if (!$schedule->time_out_time) {
                        return $this->rejected(
                            'The scheduled Time Out is not configured. Please contact the administrator.',
                            $resolvedClassroom,
                            $schedule
                        );
                    }

                    $timeOutAt = Carbon::parse(
                        $currentDate . ' ' . $schedule->time_out_time,
                        $timezone
                    );

                    if ($now->lt($timeOutAt)) {
                        return $this->attendanceResponse(
                            $attendance,
                            $schedule,
                            $now,
                            'already_timed_in',
                            'Time In has already been recorded. Please scan again at or after the scheduled Time Out.',
                            false
                        );
                    }

                    $timeIn = Carbon::parse(
                        $attendance->time_in,
                        $timezone
                    );

                    $attendance->update([
                        'time_out' => $now,
                        'duration_minutes' => (int) $timeIn->diffInMinutes($now),
                    ]);

                    $attendance->refresh();

                    return $this->attendanceResponse(
                        $attendance,
                        $schedule,
                        $now,
                        'time_out',
                        'Time Out recorded successfully.',
                        true,
                        'time_out'
                    );
                }

                return $this->rejected(
                    'An attendance record already exists without a Time In. Please ask the administrator to review it.',
                    $resolvedClassroom,
                    $schedule
                );
            }

            // Validate schedule configuration before creating Time In.
            if (
                !$schedule->attendance_start_time ||
                !$schedule->attendance_cutoff ||
                !$schedule->late_threshold
            ) {
                return $this->rejected(
                    'The attendance start, cutoff, or late threshold is not configured for this schedule.',
                    $resolvedClassroom,
                    $schedule
                );
            }

            $attendanceStart = Carbon::parse(
                $currentDate . ' ' . $schedule->attendance_start_time,
                $timezone
            );

            $attendanceCutoff = Carbon::parse(
                $currentDate . ' ' . $schedule->attendance_cutoff,
                $timezone
            );

            if ($now->lt($attendanceStart)) {
                return $this->rejected(
                    "Attendance scanning for classroom {$resolvedClassroom} has not started yet.",
                    $resolvedClassroom,
                    $schedule
                );
            }

            if ($now->gt($attendanceCutoff)) {
                return $this->rejected(
                    "The Time In cutoff for classroom {$resolvedClassroom} has passed.",
                    $resolvedClassroom,
                    $schedule
                );
            }

            $lateThreshold = Carbon::parse(
                $currentDate . ' ' . $schedule->late_threshold,
                $timezone
            );

            $status = $now->gt($lateThreshold)
                ? 'late'
                : 'present';

            // Create the attendance record.
            $attendance = Attendance::create([
                'student_id' => $student->id,
                'schedule_id' => $schedule->id,
                'device_id' => $device->id,
                'attendance_date' => $currentDate,
                'time_in' => $now,
                'time_out' => null,
                'duration_minutes' => null,
                'status' => $status,
                'verification_method' => 'rfid_fingerprint',
                'fingerprint_template_id' => $fingerprintTemplateId,
                'rfid_uid' => strtoupper(
                    preg_replace('/[^A-F0-9]/i', '', $rfidUid)
                ),
                'device_event_id' => $eventId,
                'remarks' => null,
            ]);

            return $this->attendanceResponse(
                $attendance,
                $schedule,
                $now,
                'time_in',
                $status === 'late'
                    ? 'Late attendance recorded successfully.'
                    : 'Present attendance recorded successfully.',
                true,
                $status
            );
        }, 3);

        /*
         * Queue SMS after the attendance transaction has completed.
         * SMS errors must not undo a successfully saved attendance record.
         */
        if (!empty($result['_sms_event'])) {
            try {
                $attendance = Attendance::with('student')
                    ->find($result['attendance']['id'] ?? null);

                if ($attendance) {
                    app(SmsNotificationService::class)
                        ->queueForAttendance(
                            $attendance,
                            $result['_sms_event']
                        );
                }
            } catch (Throwable $exception) {
                Log::error('Failed to queue attendance SMS notification.', [
                    'attendance_id' => $result['attendance']['id'] ?? null,
                    'event_type' => $result['_sms_event'],
                    'error' => $exception->getMessage(),
                ]);
            }

            unset($result['_sms_event']);
        }

        return $result;
    }

    /**
     * Build a successful attendance-processing response.
     */
    private function attendanceResponse(
        Attendance $attendance,
        Schedule $schedule,
        Carbon $now,
        string $action,
        string $message,
        bool $recorded,
        ?string $smsEvent = null
    ): array {
        $automation = app(ClassroomAutomationService::class)
            ->getStatus($now);

        $response = [
            'success' => true,
            'verified' => true,
            'attendance_recorded' => $recorded,

            'schedule_id' => $schedule->id,
            'classroom_number' => (string) ($schedule->classroom ?? ''),

            'action' => $action,
            'message' => $message,

            'student' => [
                'id' => $attendance->student_id,
                'classroom' => $schedule->classroom,
            ],

            'schedule' => [
                'id' => $schedule->id,
                'name' => $schedule->name,
                'classroom' => $schedule->classroom,
                'course' => $schedule->course,
                'year_level' => $schedule->year_level,
                'section' => $schedule->section,
            ],

            'attendance' => $this->attendanceData($attendance),

            'classroom_automation' => $automation,
        ];

        if ($recorded && $smsEvent !== null) {
            $response['_sms_event'] = $smsEvent;
        }

        return $response;
    }

    /**
     * Build an attendance rejection response.
     *
     * Identity can still be verified even when attendance is rejected
     * because of schedule or attendance rules.
     */
    private function rejected(
        string $message,
        string $classroomNumber,
        ?Schedule $schedule = null
    ): array {
        return [
            'success' => false,
            'verified' => true,
            'attendance_recorded' => false,

            'schedule_id' => $schedule?->id,
            'classroom_number' => $schedule
                ? (string) ($schedule->classroom ?? '')
                : $classroomNumber,

            'action' => 'rejected',
            'message' => $message,

            'student' => null,

            'schedule' => $schedule ? [
                'id' => $schedule->id,
                'name' => $schedule->name,
                'classroom' => $schedule->classroom,
                'course' => $schedule->course,
                'year_level' => $schedule->year_level,
                'section' => $schedule->section,
            ] : null,

            'attendance' => null,
            'classroom_automation' => null,
        ];
    }

    /**
     * Convert an attendance model into JSON-safe data.
     */
    private function attendanceData(Attendance $attendance): array
    {
        return [
            'id' => $attendance->id,
            'student_id' => $attendance->student_id,
            'schedule_id' => $attendance->schedule_id,

            'date' => $attendance->attendance_date
                ? Carbon::parse($attendance->attendance_date)->format('Y-m-d')
                : null,

            'time_in' => $attendance->time_in
                ? Carbon::parse($attendance->time_in)->format('Y-m-d H:i:s')
                : null,

            'time_out' => $attendance->time_out
                ? Carbon::parse($attendance->time_out)->format('Y-m-d H:i:s')
                : null,

            'duration_minutes' => $attendance->duration_minutes,
            'status' => $attendance->status,
        ];
    }
}