<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceLog;
use App\Models\AttendanceSession;
use App\Models\ApprovedAbsence;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceMonitoringController extends Controller
{
    private function timezone(): string
    {
        return 'Asia/Manila';
    }

    /*
    |--------------------------------------------------------------------------
    | Live Monitoring Dashboard
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $date = $this->getSelectedDate($request);

        [$scheduleGroups, $summary] = $this->buildDashboard($date);

        $today = now($this->timezone())->startOfDay();

        $availableSchedules = Schedule::query()
            ->where('is_active', true)
            ->orderBy('classroom')
            ->orderBy('course')
            ->orderBy('year_level')
            ->orderBy('name')
            ->get()
            ->filter(function (Schedule $schedule) use ($today) {
                $schoolDays = $schedule->school_days ?? [];

                if (is_string($schoolDays)) {
                    $schoolDays = json_decode($schoolDays, true) ?? [];
                }

                if (!is_array($schoolDays)) {
                    return false;
                }

                $schoolDays = array_map(
                    fn ($day) => strtolower(trim((string) $day)),
                    $schoolDays
                );

                return in_array(
                    strtolower($today->format('l')),
                    $schoolDays,
                    true
                );
            })
            ->values();

        $activeSession = AttendanceSession::query()
            ->with('schedule')
            ->whereDate('attendance_date', $date->toDateString())
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->latest('id')
            ->first();

        $latestLogId = (int) AttendanceLog::query()
            ->where('event_type', 'dual_verification')
            ->whereDate('event_at', $date->toDateString())
            ->max('id');

        return view('monitoring.index', [
            'date' => $date,
            'dateValue' => $date->toDateString(),
            'monitoringDate' => $date->toDateString(),

            'scheduleGroups' => $scheduleGroups,
            'summary' => $summary,
            'initialSummary' => $summary,

            'availableSchedules' => $availableSchedules,
            'activeSession' => $activeSession,

            'latestLogId' => $latestLogId,
            'initialLatestLogId' => $latestLogId,
            'activeScheduleCount' => $scheduleGroups->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Live Monitoring Feed
    |--------------------------------------------------------------------------
    */

    public function feed(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'after_log_id' => ['nullable', 'integer', 'min:0'],
            'last_event_id' => ['nullable', 'integer', 'min:0'],
        ]);

        $date = Carbon::parse(
            $validated['date'] ?? now($this->timezone())->toDateString(),
            $this->timezone()
        )->startOfDay();

        $afterLogId = (int) (
            $validated['after_log_id']
            ?? $validated['last_event_id']
            ?? 0
        );

        [$scheduleGroups, $summary] = $this->buildDashboard($date);

        $logs = AttendanceLog::query()
            ->with(['student', 'device'])
            ->where('event_type', 'dual_verification')
            ->whereDate('event_at', $date->toDateString())
            ->where('id', '>', $afterLogId)
            ->orderBy('id')
            ->limit(100)
            ->get();

        $events = [];

        foreach ($logs as $log) {
            $metadata = $this->decodeMetadata($log->metadata);

            /*
             * Resolve attendance using the ESP32 event ID.
             */
            $attendanceRecord = null;

            if (!empty($log->event_id)) {
                $attendanceRecord = Attendance::query()
                    ->where('device_event_id', $log->event_id)
                    ->whereDate('attendance_date', $date->toDateString())
                    ->first();
            }

            /*
             * Fallback: resolve attendance using metadata.
             */
            if (!$attendanceRecord) {
                $metadataAttendanceId = data_get(
                    $metadata,
                    'attendance.id'
                );

                if ($metadataAttendanceId) {
                    $attendanceRecord = Attendance::find(
                        $metadataAttendanceId
                    );
                }
            }

            /*
             * Resolve student.
             */
            $studentModel = null;

            if ($attendanceRecord) {
                $studentModel = Student::find(
                    $attendanceRecord->student_id
                );
            }

            if (!$studentModel) {
                $studentPrimaryKey = $log->student_id
                    ?? data_get($metadata, 'student.id')
                    ?? data_get($metadata, 'student.student_model_id')
                    ?? data_get($metadata, 'student_id');

                if (
                    $studentPrimaryKey !== null
                    && is_numeric($studentPrimaryKey)
                ) {
                    $studentModel = Student::find(
                        $studentPrimaryKey
                    );
                }
            }

            if (!$studentModel && $log->student) {
                $studentModel = $log->student;
            }

            $studentData = $studentModel
                ? $this->studentData($studentModel)
                : null;

            /*
             * Resolve attendance metadata.
             */
            $attendanceData = data_get(
                $metadata,
                'attendance',
                []
            );

            if (!is_array($attendanceData)) {
                $attendanceData = [];
            }

            $scheduleId = $attendanceRecord?->schedule_id
                ?? data_get($metadata, 'schedule_id')
                ?? data_get($attendanceData, 'schedule_id');

            /*
             * Use the actual saved attendance record when available.
             */
            if ($attendanceRecord) {
                $attendanceData = [
                    'id' => $attendanceRecord->id,
                    'student_id' => $attendanceRecord->student_id,
                    'schedule_id' => $attendanceRecord->schedule_id,
                    'status' => $attendanceRecord->status,
                    'attendance_date' => $attendanceRecord->attendance_date,
                    'date' => $attendanceRecord->attendance_date,
                    'time_in' => $attendanceRecord->time_in,
                    'time_out' => $attendanceRecord->time_out,
                    'duration_minutes' => $attendanceRecord->duration_minutes,
                    'rfid_uid' => $attendanceRecord->rfid_uid,
                    'fingerprint_template_id' =>
                        $attendanceRecord->fingerprint_template_id,
                ];
            } elseif ($studentModel) {
                /*
                 * Fallback: find attendance by student and date.
                 */
                $attendanceQuery = Attendance::query()
                    ->where('student_id', $studentModel->id)
                    ->whereDate(
                        'attendance_date',
                        $date->toDateString()
                    );

                if ($scheduleId) {
                    $attendanceQuery->where(
                        'schedule_id',
                        $scheduleId
                    );
                }

                $attendanceRecord = $attendanceQuery
                    ->orderByDesc('id')
                    ->first();

                if ($attendanceRecord) {
                    $attendanceData = [
                        'id' => $attendanceRecord->id,
                        'student_id' => $attendanceRecord->student_id,
                        'schedule_id' => $attendanceRecord->schedule_id,
                        'status' => $attendanceRecord->status,
                        'attendance_date' => $attendanceRecord->attendance_date,
                        'date' => $attendanceRecord->attendance_date,
                        'time_in' => $attendanceRecord->time_in,
                        'time_out' => $attendanceRecord->time_out,
                        'duration_minutes' =>
                            $attendanceRecord->duration_minutes,
                        'rfid_uid' => $attendanceRecord->rfid_uid,
                        'fingerprint_template_id' =>
                            $attendanceRecord->fingerprint_template_id,
                    ];

                    $scheduleId = $attendanceRecord->schedule_id;
                }
            }

            /*
             * Resolve schedule.
             */
            $scheduleModel = $scheduleId
                ? Schedule::find($scheduleId)
                : null;

            $scheduleData = $scheduleModel
                ? $this->scheduleData($scheduleModel)
                : [];

            $metadataSchedule = data_get(
                $metadata,
                'schedule',
                []
            );

            if (is_array($metadataSchedule)) {
                $scheduleData = array_merge(
                    $metadataSchedule,
                    $scheduleData
                );
            }

            /*
             * Determine verification result.
             */
            $logResult = strtolower(
                trim((string) $log->result)
            );

            $metadataVerified = data_get(
                $metadata,
                'identity_verified'
            );

            if ($metadataVerified === null) {
                $metadataVerified = data_get(
                    $metadata,
                    'verified'
                );
            }

            if ($metadataVerified !== null) {
                $identityVerified = (bool) $metadataVerified;
            } elseif (
                $log->rfid_verified
                && $log->fingerprint_verified
            ) {
                $identityVerified = true;
            } else {
                $identityVerified = in_array(
                    $logResult,
                    [
                        'verified',
                        'success',
                        'accepted',
                        'attendance_recorded',
                    ],
                    true
                );
            }

            $attendanceRecorded = $attendanceRecord !== null;

            $action = data_get($metadata, 'action')
                ?? (
                    $attendanceRecorded
                        ? 'attendance_recorded'
                        : (
                            $identityVerified
                                ? 'verified'
                                : 'rejected'
                        )
                );

            $attendanceStatus = data_get(
                $attendanceData,
                'status'
            );

            $rfidUid = $log->rfid_uid
                ?: data_get($attendanceData, 'rfid_uid');

            $fingerprintId = $log->fingerprint_template_id
                ?: data_get(
                    $attendanceData,
                    'fingerprint_template_id'
                );

            $timestamp = $log->event_at
                ?? $log->created_at;

            $eventTime = $timestamp
                ? Carbon::parse(
                    $timestamp,
                    $this->timezone()
                )->timezone($this->timezone())
                    ->format('h:i:s A')
                : null;

            $events[] = [
                'id' => (int) $log->id,
                'log_id' => (int) $log->id,
                'event_id' => $log->event_id,

                'accepted' => $identityVerified,
                'verified' => $identityVerified,
                'identity_verified' => $identityVerified,
                'attendance_recorded' => $attendanceRecorded,

                'result' => $attendanceRecorded
                    ? 'attendance_recorded'
                    : (
                        $identityVerified
                            ? 'verified'
                            : 'rejected'
                    ),

                'action' => $action,
                'message' => $log->message,

                'reason' => data_get($metadata, 'reason')
                    ?? data_get($metadata, 'rejection_reason'),

                'date' => $date->format('M d, Y'),

                'student' => $studentData,
                'schedule' => $scheduleData,

                'attendance' => $attendanceRecord
                    ? [
                        'id' => $attendanceRecord->id,
                        'schedule_id' => $attendanceRecord->schedule_id,
                        'status' => $attendanceStatus,
                        'date' => $date->toDateString(),
                        'attendance_date' => $date->toDateString(),
                        'time_in' => $this->formatEventTime(
                            $attendanceRecord->time_in
                        ),
                        'time_out' => $this->formatEventTime(
                            $attendanceRecord->time_out
                        ),
                        'duration_minutes' =>
                            $attendanceRecord->duration_minutes,
                    ]
                    : null,

                'student_id' => $studentData['student_id'] ?? null,
                'student_name' => $studentData['name'] ?? null,

                'course' => $studentData['course']
                    ?? ($scheduleData['course'] ?? null),

                'year_level' => $studentData['year_level']
                    ?? ($scheduleData['year_level'] ?? null),

                'section' => $studentData['section']
                    ?? ($scheduleData['section'] ?? null),

                'classroom_number' => data_get(
                    $metadata,
                    'classroom_number'
                ) ?? ($scheduleData['classroom'] ?? null),

                'rfid_uid' => $rfidUid,
                'fingerprint_template_id' => $fingerprintId,
                'fingerprint_slot' => $fingerprintId,

                'confidence' => data_get(
                    $metadata,
                    'confidence'
                ),

                'event_at' => $eventTime,
            ];
        }

        $latestLogId = $logs->isNotEmpty()
            ? (int) $logs->max('id')
            : $afterLogId;

        /*
         * Render the attendance roster partial.
         */
        $html = view('monitoring.partials.logs', [
            'scheduleGroups' => $scheduleGroups,
        ])->render();

        /*
         * Get the active database-backed attendance session.
         */
        $activeSession = AttendanceSession::query()
            ->with('schedule')
            ->whereDate(
                'attendance_date',
                $date->toDateString()
            )
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->latest('id')
            ->first();

        $latestEvent = !empty($events)
            ? end($events)
            : null;

        return response()->json([
            'success' => true,

            'html' => $html,
            'summary' => $summary,

            'events' => $events,
            'attendance_events' => $events,
            'latest_event' => $latestEvent,

            'latest_log_id' => $latestLogId,
            'last_event_id' => $latestLogId,

            'active_schedule_count' => $scheduleGroups->count(),

            'active_session' => $activeSession
                ? [
                    'id' => $activeSession->id,
                    'schedule_id' => $activeSession->schedule_id,
                    'schedule_name' => $activeSession->schedule?->name,
                    'attendance_date' => Carbon::parse(
                        $activeSession->attendance_date,
                        $this->timezone()
                    )->toDateString(),
                    'status' => $activeSession->status,
                    'started_at' => $activeSession->started_at
                        ? Carbon::parse(
                            $activeSession->started_at,
                            $this->timezone()
                        )->timezone($this->timezone())
                            ->format('M d, Y h:i:s A')
                        : null,
                ]
                : null,

            'updated_at' => now($this->timezone())
                ->format('M d, Y h:i:s A'),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Past Attendance
    |--------------------------------------------------------------------------
    */

    
    public function past(Request $request)
    {
        $validated = $request->validate([
            'classroom' => ['nullable', 'string', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
            'schedule_id' => [
                'nullable',
                'integer',
                'exists:schedules,id',
            ],
        ]);

        $completedSessions = AttendanceSession::query()
            ->with('schedule')
            ->where(function ($query) {
                $query->whereNotNull('ended_at')
                    ->orWhereIn('status', [
                        'ended',
                        'completed',
                    ]);
            })
            ->orderByDesc('attendance_date')
            ->orderByDesc('started_at')
            ->get();

        $classGroups = $completedSessions
            ->filter(fn ($session) => $session->schedule !== null)
            ->groupBy(fn ($session) =>
                $session->schedule_id . '|'
                . Carbon::parse(
                    $session->attendance_date,
                    $this->timezone()
                )->toDateString()
            )
            ->map(function ($sessions) {
                $first = $sessions->first();
                $schedule = $first->schedule;

                $startedTimes = $sessions->pluck('started_at')
                    ->filter()
                    ->map(fn ($value) => Carbon::parse($value));

                $endedTimes = $sessions->pluck('ended_at')
                    ->filter()
                    ->map(fn ($value) => Carbon::parse($value));

                // Format the schedule times for display.
                $formatTime = function ($time) {
                    if (!$time) {
                        return null;
                    }

                    return Carbon::parse(
                        $time,
                        $this->timezone()
                    )->format('g:i A');
                };

                $startTime = $formatTime($schedule->school_start_time);
                $endTime = $formatTime($schedule->time_out_time);

                return [
                    'session' => $sessions->sortByDesc('id')->first(),
                    'schedule' => $schedule,
                    'schedule_id' => $schedule->id,

                    'attendance_date' => Carbon::parse(
                        $first->attendance_date,
                        $this->timezone()
                    )->toDateString(),

                    'classroom' => $schedule->classroom
                        ?: 'Not Assigned',

                    'course' => $schedule->course
                        ?: 'Not Specified',

                    'year_level' => $schedule->year_level,
                    'schedule_name' => $schedule->name,

                    // Example: 9:00 AM - 10:00 AM
                    'time_schedule' => ($startTime && $endTime)
                        ? $startTime . ' - ' . $endTime
                        : 'Not Set',

                    'school_start_time' => $schedule->school_start_time,
                    'time_out_time' => $schedule->time_out_time,

                    'started_at' => $startedTimes->isNotEmpty()
                        ? $startedTimes->min()
                        : null,

                    'ended_at' => $endedTimes->isNotEmpty()
                        ? $endedTimes->max()
                        : null,

                    'session_count' => $sessions->count(),
                ];
            })
            ->values();

        $classrooms = $classGroups
            ->pluck('classroom')
            ->unique()
            ->sort()
            ->values();

        $courses = $classGroups
            ->pluck('course')
            ->unique()
            ->sort()
            ->values();

        $schedules = $classGroups
            ->pluck('schedule')
            ->unique('id')
            ->sortBy('name')
            ->values();

        $filteredGroups = $classGroups
            ->filter(function ($group) use ($validated) {
                if (
                    !empty($validated['classroom'])
                    && $group['classroom'] !== $validated['classroom']
                ) {
                    return false;
                }

                if (
                    !empty($validated['course'])
                    && $group['course'] !== $validated['course']
                ) {
                    return false;
                }

                if (
                    !empty($validated['schedule_id'])
                    && (int) $group['schedule_id']
                        !== (int) $validated['schedule_id']
                ) {
                    return false;
                }

                return true;
            })
            ->sortByDesc('attendance_date')
            ->values();

        return view('monitoring.past', [
            'classGroups' => $filteredGroups,
            'classrooms' => $classrooms,
            'courses' => $courses,
            'schedules' => $schedules,
            'filters' => $validated,
        ]);
    }


        /*
        |--------------------------------------------------------------------------
        | Past Attendance Details
        |--------------------------------------------------------------------------
        */

        public function pastShow(AttendanceSession $session)
        {
            abort_unless(
                $session->ended_at !== null
                    || in_array(
                        $session->status,
                        ['ended', 'completed'],
                        true
                    ),
                404
            );

            $schedule = Schedule::findOrFail(
                $session->schedule_id
            );

            $date = Carbon::parse(
                $session->attendance_date,
                $this->timezone()
            )->startOfDay();

            [$students, $summary] = $this->getClassAttendance(
                $schedule,
                $date,
                true,
                false
            );

            $relatedSessions = AttendanceSession::query()
                ->where('schedule_id', $schedule->id)
                ->whereDate(
                    'attendance_date',
                    $date->toDateString()
                )
                ->where(function ($query) {
                    $query->whereNotNull('ended_at')
                        ->orWhereIn('status', [
                            'ended',
                            'completed',
                        ]);
                })
                ->orderBy('started_at')
                ->get();

            return view('monitoring.past-show', [
                'session' => $session,
                'relatedSessions' => $relatedSessions,
                'schedule' => $schedule,
                'date' => $date,
                'students' => $students,
                'summary' => $summary,
            ]);
        }

    /*
    |--------------------------------------------------------------------------
    | Build Live Dashboard
    |--------------------------------------------------------------------------
    */

    private function buildDashboard(Carbon $date): array
    {
        $summary = $this->emptySummary();
        $groups = collect();

        /*
         * Only schedules with active database sessions appear
         * in the live monitoring roster.
         */
        $activeScheduleIds = AttendanceSession::query()
            ->whereDate(
                'attendance_date',
                $date->toDateString()
            )
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->pluck('schedule_id')
            ->unique()
            ->values();

        if ($activeScheduleIds->isEmpty()) {
            return [$groups, $summary];
        }

        $schedules = Schedule::query()
            ->where('is_active', true)
            ->whereIn('id', $activeScheduleIds)
            ->with('students')
            ->orderBy('classroom')
            ->orderBy('course')
            ->orderBy('year_level')
            ->orderBy('name')
            ->get();

        foreach ($schedules as $schedule) {
            [$students, $classSummary] = $this->getClassAttendance(
                $schedule,
                $date->copy()->startOfDay()
            );

            $groups->push([
                'schedule' => $schedule,
                'students' => $students,
                'summary' => $classSummary,
            ]);

            foreach (array_keys($summary) as $key) {
                $summary[$key] += $classSummary[$key] ?? 0;
            }
        }

        return [$groups, $summary];
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Attendance for One Schedule
    |--------------------------------------------------------------------------
    */

    private function getClassAttendance(
        Schedule $schedule,
        Carbon $date,
        bool $forceClosed = false,
        bool $activeOnly = true
    ): array {
        $studentQuery = $schedule->students();

        if ($activeOnly) {
            $studentQuery->where(
                'students.enrollment_status',
                'active'
            );
        }

        $students = $studentQuery
            ->orderBy('students.last_name')
            ->orderBy('students.first_name')
            ->get();

        if ($students->isEmpty()) {
            return [
                $students,
                $this->emptySummary(),
            ];
        }

        $studentIds = $students->pluck('id');

        /*
         * Get the latest attendance record per student.
         */
        $attendanceRecords = Attendance::query()
            ->where('schedule_id', $schedule->id)
            ->whereDate(
                'attendance_date',
                $date->toDateString()
            )
            ->whereIn('student_id', $studentIds)
            ->orderByDesc('id')
            ->get()
            ->unique('student_id')
            ->keyBy('student_id');

        /*
         * Approved absences.
         */
        $approvedAbsences = ApprovedAbsence::query()
            ->whereDate(
                'absence_date',
                $date->toDateString()
            )
            ->whereIn('student_id', $studentIds)
            ->pluck('student_id')
            ->flip();

        $now = now($this->timezone());

        $cutoff = $schedule->attendance_cutoff
            ? Carbon::parse(
                $date->toDateString()
                . ' '
                . $schedule->attendance_cutoff,
                $this->timezone()
            )
            : null;

        $closed = $forceClosed
            || $date->lt($now->copy()->startOfDay())
            || (
                $date->isSameDay($now)
                && $cutoff
                && $now->greaterThanOrEqualTo($cutoff)
            );

        $students->each(function (Student $student) use (
            $attendanceRecords,
            $approvedAbsences,
            $closed
        ) {
            $record = $attendanceRecords->get($student->id);

            $student->monitoring_attendance = $record;

            $student->monitoring_time_in = $this->formatRosterTime(
                $record?->time_in
            );

            $student->monitoring_time_out = $this->formatRosterTime(
                $record?->time_out
            );

            if ($record) {
                $student->monitoring_status = match (
                    strtolower((string) $record->status)
                ) {
                    'present' => 'Present',
                    'late' => 'Late',
                    'absent' => 'Absent',
                    'excused' => 'Excused',

                    default => ucfirst(
                        str_replace(
                            '_',
                            ' ',
                            (string) $record->status
                        )
                    ),
                };

                return;
            }

            if ($approvedAbsences->has($student->id)) {
                $student->monitoring_status = 'Excused';
                return;
            }

            $student->monitoring_status = $closed
                ? 'Absent'
                : 'Not Yet Scanned';
        });

        $summary = [
            'total' => $students->count(),

            'present' => $students
                ->where('monitoring_status', 'Present')
                ->count(),

            'late' => $students
                ->where('monitoring_status', 'Late')
                ->count(),

            'absent' => $students
                ->where('monitoring_status', 'Absent')
                ->count(),

            'excused' => $students
                ->where('monitoring_status', 'Excused')
                ->count(),

            'not_scanned' => $students
                ->where('monitoring_status', 'Not Yet Scanned')
                ->count(),
        ];

        return [$students, $summary];
    }

    /*
    |--------------------------------------------------------------------------
    | Student Data for Device Events
    |--------------------------------------------------------------------------
    */

    private function studentData(Student $student): array
    {
        $fullName = $this->firstNonEmpty([
            $student->getAttribute('full_name'),
            $student->getAttribute('name'),
        ]);

        if (!$fullName) {
            $fullName = trim(implode(' ', array_filter([
                $student->getAttribute('first_name'),
                $student->getAttribute('middle_name'),
                $student->getAttribute('last_name'),
                $student->getAttribute('suffix'),
            ])));
        }

        $photo = $this->firstNonEmpty([
            $student->getAttribute('profile_photo_url'),
            $student->getAttribute('photo_url'),
            $student->getAttribute('avatar_url'),
            $student->getAttribute('profile_picture_url'),
            $student->getAttribute('profile_photo'),
            $student->getAttribute('profile_picture'),
            $student->getAttribute('profile_image'),
            $student->getAttribute('photo_path'),
            $student->getAttribute('photo'),
            $student->getAttribute('avatar'),
            $student->getAttribute('image'),
        ]);

        $photoUrl = $this->resolveStudentPhotoUrl($photo);

        return [
            'id' => $student->id,
            'student_id' => $student->getAttribute('student_id'),

            'name' => $fullName ?: 'Unnamed Student',
            'full_name' => $fullName ?: 'Unnamed Student',

            'first_name' => $student->getAttribute('first_name'),
            'middle_name' => $student->getAttribute('middle_name'),
            'last_name' => $student->getAttribute('last_name'),
            'suffix' => $student->getAttribute('suffix'),

            'email' => $student->getAttribute('email'),
            'course' => $student->getAttribute('course'),
            'year_level' => $student->getAttribute('year_level'),
            'section' => $student->getAttribute('section'),

            'profile_photo_url' => $photoUrl,
            'photo_url' => $photoUrl,
            'avatar_url' => $photoUrl,
            'profile_picture_url' => $photoUrl,
        ];
    }

    private function resolveStudentPhotoUrl($photo): ?string
    {
        if (!is_string($photo) || trim($photo) === '') {
            return null;
        }

        $photo = trim($photo);

        if (preg_match('/^(https?:\/\/|data:image\/)/i', $photo)) {
            return $photo;
        }

        if (str_starts_with($photo, '/')) {
            return $photo;
        }

        $photo = ltrim($photo, '/');

        $photo = preg_replace(
            '#^(public/|storage/)#',
            '',
            $photo
        );

        return asset('storage/' . $photo);
    }

    private function firstNonEmpty(array $values): ?string
    {
        foreach ($values as $value) {
            if (
                $value !== null
                && is_scalar($value)
                && trim((string) $value) !== ''
            ) {
                return trim((string) $value);
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Schedule Data for Device Events
    |--------------------------------------------------------------------------
    */

    private function scheduleData(Schedule $schedule): array
    {
        return [
            'id' => $schedule->id,
            'name' => $schedule->name,

            'classroom' => $schedule->classroom,
            'classroom_number' => $schedule->classroom,

            'course' => $schedule->course,
            'year_level' => $schedule->year_level,
            'section' => $schedule->section,

            'school_start_time' => $schedule->school_start_time,
            'attendance_start_time' => $schedule->attendance_start_time,
            'attendance_cutoff' => $schedule->attendance_cutoff,
            'time_out_time' => $schedule->time_out_time,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Metadata Helpers
    |--------------------------------------------------------------------------
    */

    private function decodeMetadata($metadata): array
    {
        if (is_string($metadata)) {
            $metadata = json_decode($metadata, true) ?? [];
        }

        if (is_object($metadata)) {
            $metadata = (array) $metadata;
        }

        return is_array($metadata)
            ? $metadata
            : [];
    }

    /*
    |--------------------------------------------------------------------------
    | Date and Time Helpers
    |--------------------------------------------------------------------------
    */

    private function getSelectedDate(Request $request): Carbon
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        return Carbon::parse(
            $validated['date']
                ?? now($this->timezone())->toDateString(),
            $this->timezone()
        )->startOfDay();
    }

    private function formatRosterTime($value): ?string
    {
        if (!$value) {
            return null;
        }

        return Carbon::parse(
            $value,
            $this->timezone()
        )->timezone($this->timezone())
            ->format('h:i A');
    }

    private function formatEventTime($value): ?string
    {
        if (!$value) {
            return null;
        }

        return Carbon::parse(
            $value,
            $this->timezone()
        )->timezone($this->timezone())
            ->format('h:i:s A');
    }

    /*
    |--------------------------------------------------------------------------
    | Empty Summary
    |--------------------------------------------------------------------------
    */

    private function emptySummary(): array
    {
        return [
            'total' => 0,
            'present' => 0,
            'late' => 0,
            'absent' => 0,
            'excused' => 0,
            'not_scanned' => 0,
        ];
    }
}