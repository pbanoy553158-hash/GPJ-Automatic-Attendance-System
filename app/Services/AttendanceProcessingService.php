<?php

namespace App\Services;

use App\Models\ApprovedAbsence;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class AttendanceProcessingService
{
    public function process(
        Student $student,
        $device,
        string $eventId,
        string $rfidUid,
        int $fingerprintTemplateId,
        ?int $selectedScheduleId = null
    ): array {
        return DB::transaction(function () use (
            $student,
            $device,
            $eventId,
            $rfidUid,
            $fingerprintTemplateId,
            $selectedScheduleId
        ) {
            $now = now(config('app.timezone', 'Asia/Manila'));

            $student = Student::whereKey($student->id)
                ->lockForUpdate()
                ->first();

            if (!$student || $student->enrollment_status !== 'active') {
                return $this->rejected('Student is not active.');
            }

            $approvedAbsence = ApprovedAbsence::where('student_id', $student->id)
                ->whereDate('absence_date', $now->toDateString())
                ->exists();

            if ($approvedAbsence) {
                return $this->rejected(
                    'Attendance cannot be recorded because this student has an approved absence today.'
                );
            }

            // Use the schedule selected by the administrator.
            $scheduleQuery = Schedule::query()
                ->where('is_active', true)
                ->where(function ($query) use ($student) {
                    $query->whereNull('course')
                        ->orWhere('course', $student->course);
                })
                ->where(function ($query) use ($student) {
                    $query->whereNull('year_level')
                        ->orWhere('year_level', $student->year_level);
                })
                ->where(function ($query) use ($student) {
                    $query->whereNull('section')
                        ->orWhere('section', $student->section);
                });

            if ($selectedScheduleId) {
                $scheduleQuery->whereKey($selectedScheduleId);
            } else {
                // Backward-compatible fallback for other callers.
                $scheduleQuery
                    ->orderByRaw(
                        '(course IS NOT NULL) DESC,
                         (year_level IS NOT NULL) DESC,
                         (section IS NOT NULL) DESC'
                    );
            }

            $schedule = $scheduleQuery
                ->lockForUpdate()
                ->first();

            if (!$schedule) {
                return $this->rejected(
                    $selectedScheduleId
                        ? 'This student does not belong to the selected schedule.'
                        : 'No active schedule matches this student.'
                );
            }

            $schoolDays = $schedule->school_days ?? [];
            $today = strtolower($now->format('l'));

            $validSchoolDays = array_map(
                fn ($day) => strtolower((string) $day),
                $schoolDays
            );

            if (!in_array($today, $validSchoolDays, true)) {
                return $this->rejected(
                    'There is no attendance schedule for this student today.'
                );
            }

            $currentTime = $now->format('H:i:s');

            $attendance = Attendance::where('student_id', $student->id)
                ->where('schedule_id', $schedule->id)
                ->whereDate('attendance_date', $now->toDateString())
                ->lockForUpdate()
                ->first();

            // FIRST SCAN: TIME IN.
            if (!$attendance) {
                if ($currentTime < $schedule->attendance_start_time) {
                    return $this->rejected(
                        'Attendance scanning has not started yet.'
                    );
                }

                if ($currentTime > $schedule->attendance_cutoff) {
                    return $this->rejected(
                        'The attendance time-in cutoff has passed.'
                    );
                }

                $status = $currentTime > $schedule->late_threshold
                    ? 'late'
                    : 'present';

                $attendance = Attendance::create([
                    'student_id' => $student->id,
                    'schedule_id' => $schedule->id,
                    'device_id' => $device->id,
                    'attendance_date' => $now->toDateString(),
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
                    $now,
                    'time_in',
                    'Time In recorded successfully.',
                    true
                );
            }

            // ATTENDANCE ALREADY COMPLETED.
            if ($attendance->time_out !== null) {
                return $this->attendanceResponse(
                    $attendance,
                    $now,
                    'already_completed',
                    'Time In and Time Out have already been recorded today.',
                    false
                );
            }

            // Do not record Time Out before its scheduled time.
            if ($currentTime < $schedule->time_out_time) {
                return $this->attendanceResponse(
                    $attendance,
                    $now,
                    'already_timed_in',
                    'Time In has already been recorded. Please scan again at the scheduled Time Out.',
                    false
                );
            }

            // TIME OUT.
            $timeIn = \Carbon\Carbon::parse($attendance->time_in);

            $attendance->update([
                'time_out' => $now,
                'duration_minutes' => (int) $timeIn->diffInMinutes($now),
            ]);

            $attendance->refresh();

            return $this->attendanceResponse(
                $attendance,
                $now,
                'time_out',
                'Time Out recorded successfully.',
                true
            );
        }, 3);
    }

    private function attendanceResponse(
        Attendance $attendance,
        $now,
        string $action,
        string $message,
        bool $recorded
    ): array {
        $automation = app(ClassroomAutomationService::class)
            ->getStatus($now);

        return [
            'success' => true,
            'attendance_recorded' => $recorded,
            'action' => $action,
            'message' => $message,
            'attendance' => $this->attendanceData($attendance),
            'classroom_automation' => $automation,
        ];
    }

    private function rejected(string $message): array
    {
        return [
            'success' => false,
            'attendance_recorded' => false,
            'action' => 'rejected',
            'message' => $message,
            'attendance' => null,
            'classroom_automation' => null,
        ];
    }

    private function attendanceData(Attendance $attendance): array
    {
        return [
            'id' => $attendance->id,
            'date' => $attendance->attendance_date?->format('Y-m-d'),
            'time_in' => $attendance->time_in?->format('Y-m-d H:i:s'),
            'time_out' => $attendance->time_out?->format('Y-m-d H:i:s'),
            'duration_minutes' => $attendance->duration_minutes,
            'status' => $attendance->status,
        ];
    }
}
