<?php

namespace App\Http\Controllers;

use App\Models\ApprovedAbsence;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function timezone(): string
    {
        return 'Asia/Manila';
    }

    /**
     * Display attendance reports and analytics.
     */
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $report = $this->buildReport($filters);

        return view('reports.index', [
            'filters' => $filters,
            'report' => $report,

            'reportTypes' => [
                'overview' => 'Attendance Overview',
                'daily' => 'Daily Attendance Report',
                'schedule' => 'Class / Schedule Report',
                'student' => 'Student Attendance Report',
                'exceptions' => 'Absence and Lateness Report',
                'detailed' => 'Detailed Attendance Records',
            ],
        ]);
    }

    /**
     * Export the currently filtered report to CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $report = $this->buildReport($filters);

        $exportRows = $filters['report_type'] === 'exceptions'
            ? $report['exceptions']
            : collect($report['rows']);

        $filename = 'attendance-'
            .$filters['report_type']
            .'-report-'
            .$filters['date_from']
            .'-to-'
            .$filters['date_to']
            .'.csv';

        return response()->streamDownload(function () use ($exportRows) {
            $output = fopen('php://output', 'w');

            // BOM allows spreadsheet applications to display UTF-8 names.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Attendance Date',
                'Schedule',
                'Classroom',
                'Course',
                'Year Level',
                'Section',
                'Student ID',
                'Student Name',
                'Attendance Status',
                'Time In',
                'Time Out',
                'Duration (Minutes)',
                'Session Status',
            ]);

            foreach ($exportRows as $row) {
                fputcsv($output, [
                    $row['date'],
                    $row['schedule_name'],
                    $row['classroom'],
                    $row['course'],
                    $row['year_level'],
                    $row['section'],
                    $row['student_id'],
                    $row['student_name'],
                    $row['status'],
                    $row['time_in'],
                    $row['time_out'],
                    $row['duration_minutes'],
                    $row['session_status'],
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Validate and normalize the filters submitted by the report form.
     */
    private function validatedFilters(Request $request): array
    {
        $validated = $request->validate([
            'date_from' => [
                'nullable',
                'date',
            ],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
            'schedule_id' => [
                'nullable',
                'integer',
                'exists:schedules,id',
            ],
            'report_type' => [
                'nullable',
                'string',
                'in:overview,daily,schedule,student,exceptions,detailed',
            ],
        ]);

        $today = Carbon::now($this->timezone())->toDateString();

        $dateFromValue = $validated['date_from']
            ?? Carbon::now($this->timezone())->startOfMonth()->toDateString();

        $dateToValue = $validated['date_to'] ?? $today;

        $dateFrom = Carbon::parse(
            $dateFromValue,
            $this->timezone()
        )->startOfDay();

        $dateTo = Carbon::parse(
            $dateToValue,
            $this->timezone()
        )->startOfDay();

        if ($dateFrom->greaterThan($dateTo)) {
            abort(422, 'The start date cannot be later than the end date.');
        }

        if ($dateFrom->diffInDays($dateTo) > 366) {
            abort(422, 'Please select a date range of no more than 367 days.');
        }

        return [
            'date_from' => $dateFrom->toDateString(),
            'date_to' => $dateTo->toDateString(),

            'schedule_id' => ! empty($validated['schedule_id'])
                ? (int) $validated['schedule_id']
                : null,

            'report_type' => $validated['report_type'] ?? 'overview',
        ];
    }

    /**
     * Build report data using attendance sessions, schedule students,
     * attendance records, and approved absences.
     */
    private function buildReport(array $filters): array
    {
        /*
         * Load sessions within the selected date range.
         * If a schedule was selected, only that schedule is included.
         */
        $sessions = AttendanceSession::query()
            ->with([
                'schedule.students',
            ])
            ->whereDate('attendance_date', '>=', $filters['date_from'])
            ->whereDate('attendance_date', '<=', $filters['date_to'])
            ->when(
                $filters['schedule_id'],
                fn ($query) => $query->where(
                    'schedule_id',
                    $filters['schedule_id']
                )
            )
            ->whereHas('schedule')
            ->orderBy('attendance_date')
            ->orderBy('schedule_id')
            ->orderBy('id')
            ->get();

        /*
         * Group sessions by schedule and date.
         * Multiple session records for the same schedule/date count
         * as one reporting session.
         */
        $sessionGroups = $sessions->groupBy(function (AttendanceSession $session) {
            return $session->schedule_id.'|'
                .Carbon::parse(
                    $session->attendance_date,
                    $this->timezone()
                )->toDateString();
        });

        $summary = $this->emptySummary();

        $daily = [];
        $scheduleStats = [];
        $studentStats = [];
        $rows = [];

        foreach ($sessionGroups as $group) {
            /** @var AttendanceSession|null $firstSession */
            $firstSession = $group->first();

            if (! $firstSession) {
                continue;
            }

            $schedule = $firstSession->schedule;

            if (! $schedule) {
                continue;
            }

            $date = Carbon::parse(
                $firstSession->attendance_date,
                $this->timezone()
            )->toDateString();

            /*
             * A schedule/date is completed only when every session
             * belonging to that group has ended.
             */
            $closed = $group->every(function (AttendanceSession $session) {
                return $session->ended_at !== null
                    || in_array(
                        strtolower((string) $session->status),
                        ['ended', 'completed'],
                        true
                    );
            });

            $sessionStatus = $closed
                ? 'Completed'
                : 'In Progress';

            /*
             * Use the students assigned to the selected schedule.
             * This uses the existing Schedule::students relationship.
             */
            $students = $schedule->students
                ->sortBy([
                    ['last_name', 'asc'],
                    ['first_name', 'asc'],
                ])
                ->values();

            if ($students->isEmpty()) {
                continue;
            }

            $studentIds = $students->pluck('id')->all();

            /*
             * Get the latest attendance record for each student
             * for this schedule and attendance date.
             */
            $attendanceRecords = Attendance::query()
                ->where('schedule_id', $schedule->id)
                ->whereDate('attendance_date', $date)
                ->whereIn('student_id', $studentIds)
                ->orderByDesc('id')
                ->get()
                ->unique('student_id')
                ->keyBy('student_id');

            /*
             * Approved absences are used only when the student
             * does not already have an attendance record.
             */
            $approvedAbsences = ApprovedAbsence::query()
                ->whereDate('absence_date', $date)
                ->whereIn('student_id', $studentIds)
                ->pluck('student_id')
                ->flip();

            $classSummary = $this->emptySummary();

            foreach ($students as $student) {
                $record = $attendanceRecords->get($student->id);

                /*
                 * Status priority:
                 * 1. Existing attendance record
                 * 2. Approved absence
                 * 3. Absent if the session is completed
                 * 4. Not Yet Scanned if the session is ongoing
                 */
                if ($record) {
                    $status = match (strtolower((string) $record->status)) {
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
                } elseif ($approvedAbsences->has($student->id)) {
                    $status = 'Excused';
                } else {
                    $status = $closed
                        ? 'Absent'
                        : 'Not Yet Scanned';
                }

                $statusKey = match ($status) {
                    'Present' => 'present',
                    'Late' => 'late',
                    'Absent' => 'absent',
                    'Excused' => 'excused',
                    'Not Yet Scanned' => 'not_scanned',
                    default => null,
                };

                $classSummary['total']++;

                if ($statusKey !== null) {
                    $classSummary[$statusKey]++;
                }

                $studentName = trim(implode(' ', array_filter([
                    $student->first_name,
                    $student->middle_name,
                    $student->last_name,
                ])));

                $row = [
                    'date' => $date,

                    'schedule_id' => $schedule->id,
                    'schedule_name' => $schedule->name,

                    'classroom' => $schedule->classroom ?: 'Not Assigned',
                    'course' => $schedule->course ?: 'Not Specified',
                    'year_level' => $schedule->year_level ?: '—',
                    'section' => $schedule->section ?: '—',

                    'student_id' => $student->student_id,
                    'student_name' => $studentName ?: 'Unnamed Student',

                    'status' => $status,

                    'time_in' => $record && $record->time_in
                        ? Carbon::parse(
                            $record->time_in,
                            $this->timezone()
                        )->format('h:i A')
                        : '—',

                    'time_out' => $record && $record->time_out
                        ? Carbon::parse(
                            $record->time_out,
                            $this->timezone()
                        )->format('h:i A')
                        : '—',

                    'duration_minutes' => $record
                        ? ($record->duration_minutes ?? '—')
                        : '—',

                    'session_status' => $sessionStatus,
                ];

                $rows[] = $row;

                /*
                 * Student report totals.
                 * A student is counted once for each schedule/date session.
                 */
                if (! isset($studentStats[$student->id])) {
                    $studentStats[$student->id] = [
                        'student_id' => $student->student_id,
                        'student_name' => $studentName ?: 'Unnamed Student',
                        'course' => $student->course ?: '—',
                        'year_level' => $student->year_level ?: '—',

                        'total' => 0,
                        'present' => 0,
                        'late' => 0,
                        'absent' => 0,
                        'excused' => 0,
                        'not_scanned' => 0,
                    ];
                }

                $studentStats[$student->id]['total']++;

                if ($statusKey !== null) {
                    $studentStats[$student->id][$statusKey]++;
                }
            }

            /*
             * Add this schedule/date's totals to the overall summary.
             */
            foreach ([
                'total',
                'present',
                'late',
                'absent',
                'excused',
                'not_scanned',
            ] as $key) {
                $summary[$key] += $classSummary[$key];
            }

            /*
             * Daily attendance trend.
             */
            if (! isset($daily[$date])) {
                $daily[$date] = [
                    'date' => $date,
                    'label' => Carbon::parse(
                        $date,
                        $this->timezone()
                    )->format('M d'),

                    'present' => 0,
                    'late' => 0,
                    'absent' => 0,
                    'excused' => 0,
                    'not_scanned' => 0,
                ];
            }

            foreach ([
                'present',
                'late',
                'absent',
                'excused',
                'not_scanned',
            ] as $key) {
                $daily[$date][$key] += $classSummary[$key];
            }

            /*
             * Schedule/classroom report.
             */
            if (! isset($scheduleStats[$schedule->id])) {
                $scheduleStats[$schedule->id] = [
                    'schedule_id' => $schedule->id,
                    'schedule_name' => $schedule->name,

                    'classroom' => $schedule->classroom ?: 'Not Assigned',
                    'course' => $schedule->course ?: 'Not Specified',
                    'year_level' => $schedule->year_level ?: '—',
                    'section' => $schedule->section ?: '—',

                    'sessions' => 0,
                    'total' => 0,
                    'present' => 0,
                    'late' => 0,
                    'absent' => 0,
                    'excused' => 0,
                    'not_scanned' => 0,
                ];
            }

            $scheduleStats[$schedule->id]['sessions']++;

            foreach ([
                'total',
                'present',
                'late',
                'absent',
                'excused',
                'not_scanned',
            ] as $key) {
                $scheduleStats[$schedule->id][$key] += $classSummary[$key];
            }
        }

        /*
         * Overall attendance rate.
         * Excused students are excluded from the denominator.
         */
        $rateDenominator = max(
            0,
            $summary['total'] - $summary['excused']
        );

        $summary['attendance_rate'] = $rateDenominator > 0
            ? round(
                (
                    ($summary['present'] + $summary['late'])
                    / $rateDenominator
                ) * 100,
                1
            )
            : 0;

        /*
         * Count unique schedule/date sessions, not individual
         * AttendanceSession database rows.
         */
        $summary['sessions'] = $sessionGroups->count();

        $summary['completed_sessions'] = $sessionGroups
            ->filter(function (Collection $group) {
                return $group->every(function (AttendanceSession $session) {
                    return $session->ended_at !== null
                        || in_array(
                            strtolower((string) $session->status),
                            ['ended', 'completed'],
                            true
                        );
                });
            })
            ->count();

        $summary['active_sessions'] = max(
            0,
            $summary['sessions'] - $summary['completed_sessions']
        );

        /*
         * Prepare chart and table datasets.
         */
        $daily = collect($daily)
            ->sortBy('date')
            ->values();

        $scheduleStats = collect($scheduleStats)
            ->map(function (array $item) {
                $denominator = max(
                    0,
                    $item['total'] - $item['excused']
                );

                $item['attendance_rate'] = $denominator > 0
                    ? round(
                        (
                            ($item['present'] + $item['late'])
                            / $denominator
                        ) * 100,
                        1
                    )
                    : 0;

                return $item;
            })
            ->sortBy('schedule_name')
            ->values();

        $studentStats = collect($studentStats)
            ->map(function (array $item) {
                $denominator = max(
                    0,
                    $item['total'] - $item['excused']
                );

                $item['attendance_rate'] = $denominator > 0
                    ? round(
                        (
                            ($item['present'] + $item['late'])
                            / $denominator
                        ) * 100,
                        1
                    )
                    : 0;

                return $item;
            })
            ->sortBy('attendance_rate')
            ->values();

        $rows = collect($rows)
            ->sortByDesc('date')
            ->values();

        $exceptionRows = $rows
            ->filter(fn (array $row) => in_array(
                $row['status'],
                ['Late', 'Absent', 'Excused'],
                true
            ))
            ->values();

        /*
         * Detailed attendance history.
         * This is kept separate from the session-generated report rows.
         */
        $attendanceHistory = Attendance::query()
            ->with([
                'student',
                'schedule',
            ])
            ->whereDate('attendance_date', '>=', $filters['date_from'])
            ->whereDate('attendance_date', '<=', $filters['date_to'])
            ->when(
                $filters['schedule_id'],
                fn ($query) => $query->where(
                    'schedule_id',
                    $filters['schedule_id']
                )
            )
            ->orderByDesc('attendance_date')
            ->orderByDesc('time_in')
            ->limit(30)
            ->get();

        /*
         * Schedule options for the schedule filter.
         * Do not limit these to schedules that already have attendance.
         */
        $availableSchedules = Schedule::query()
            ->orderBy('classroom')
            ->orderBy('name')
            ->get();

        /*
         * Each report type has a designated section in the Blade view.
         * The full datasets are still returned so the overview charts
         * and other report sections can use the same calculated data.
         */
        $sectionMap = [
            'overview' => 'overview',
            'daily' => 'daily',
            'schedule' => 'schedule',
            'student' => 'student',
            'exceptions' => 'exceptions',
            'detailed' => 'detailed',
        ];

        return [
            'summary' => $summary,

            'daily' => $daily,

            'schedules' => $scheduleStats,

            'students' => $studentStats
                ->take(20)
                ->values(),

            'rows' => $rows,

            'exceptions' => $exceptionRows,

            'history' => $attendanceHistory,

            'available_schedules' => $availableSchedules,

            'report_type' => $filters['report_type'],

            'active_section' => $sectionMap[$filters['report_type']]
                ?? 'overview',

            'date_from' => $filters['date_from'],
            'date_to' => $filters['date_to'],
            'schedule_id' => $filters['schedule_id'],
        ];
    }

    /**
     * Default summary values.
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

            'attendance_rate' => 0,

            'sessions' => 0,
            'completed_sessions' => 0,
            'active_sessions' => 0,
        ];
    }
}
