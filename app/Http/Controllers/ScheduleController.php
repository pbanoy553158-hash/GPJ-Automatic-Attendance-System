<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    /**
     * Display the schedule list.
     */
    public function index(Request $request)
    {
        $summary = [
            'total' => Schedule::count(),
            'active' => Schedule::where('is_active', true)->count(),
            'inactive' => Schedule::where('is_active', false)->count(),
            'students' => Schedule::withCount('students')
                ->get()
                ->sum('students_count'),
        ];

        $activeSchedule = Schedule::where('is_active', true)
            ->orderByDesc('updated_at')
            ->first();

        $query = Schedule::query()
            ->withCount(['students', 'attendance']);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('course', 'like', "%{$search}%")
                    ->orWhere('year_level', 'like', "%{$search}%")
                    ->orWhere('section', 'like', "%{$search}%")
                    ->orWhere('classroom', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $schedules = $query
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('schedules.index', compact(
            'schedules',
            'summary',
            'activeSchedule'
        ));
    }

    /**
     * Show the schedule creation form.
     */
    public function create()
    {
        $students = $this->eligibleStudents()->get();

        $schedule = new Schedule();

        $options = $this->getScheduleOptions();

        return view('schedules.create', array_merge(
            compact('students', 'schedule'),
            $options
        ));
    }

    /**
     * Store a new schedule.
     */
    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        $schedule = DB::transaction(function () use ($validated, $request) {
            $studentIds = $validated['student_ids'] ?? [];

            unset($validated['student_ids']);

            $validated['is_active'] = $request->has('is_active')
                ? $request->boolean('is_active')
                : true;

            $schedule = Schedule::create($validated);

            // Only synchronizes this schedule's assignments.
            $schedule->students()->sync($studentIds);

            return $schedule->fresh();
        });

        $this->writeAuditLog(
            'create',
            $schedule,
            null,
            $this->scheduleSnapshot($schedule),
            'Created a new class schedule.'
        );

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    /**
     * Show the schedule edit form.
     */
    public function edit(Schedule $schedule)
    {
        $schedule->load('students');

        $students = $this->eligibleStudents()->get();

        $options = $this->getScheduleOptions();

        return view('schedules.edit', array_merge(
            compact('schedule', 'students'),
            $options
        ));
    }

    /**
     * Update an existing schedule.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $this->validateSchedule($request, $schedule);

        $oldValues = $this->scheduleSnapshot($schedule);

        $updatedSchedule = DB::transaction(function () use (
            $validated,
            $request,
            $schedule
        ) {
            $studentIds = $validated['student_ids'] ?? [];

            unset($validated['student_ids']);

            $validated['is_active'] = $request->boolean('is_active');

            $schedule->update($validated);

            // Other schedules assigned to these students are untouched.
            $schedule->students()->sync($studentIds);

            return $schedule->fresh();
        });

        $this->writeAuditLog(
            'update',
            $updatedSchedule,
            $oldValues,
            $this->scheduleSnapshot($updatedSchedule),
            'Updated schedule information or student assignments.'
        );

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    /**
     * Activate a schedule.
     */
    public function activate(Schedule $schedule)
    {
        if (!$schedule->is_active) {
            $oldValues = $this->scheduleSnapshot($schedule);

            $schedule->update([
                'is_active' => true,
            ]);

            $schedule->refresh();

            $this->writeAuditLog(
                'activate',
                $schedule,
                $oldValues,
                $this->scheduleSnapshot($schedule),
                'Activated a class schedule.'
            );
        }

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule activated successfully.');
    }

    /**
     * Deactivate a schedule.
     */
    public function deactivate(Schedule $schedule)
    {
        if ($schedule->is_active) {
            $oldValues = $this->scheduleSnapshot($schedule);

            $schedule->update([
                'is_active' => false,
            ]);

            $schedule->refresh();

            $this->writeAuditLog(
                'deactivate',
                $schedule,
                $oldValues,
                $this->scheduleSnapshot($schedule),
                'Deactivated a class schedule.'
            );
        }

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule deactivated successfully.');
    }

    /**
     * Delete a schedule.
     */
    public function destroy(Schedule $schedule)
    {
        $oldValues = $this->scheduleSnapshot($schedule);

        try {
            DB::transaction(function () use ($schedule) {
                $schedule->students()->detach();

                $schedule->delete();
            });

            $this->writeAuditLog(
                'delete',
                $schedule,
                $oldValues,
                null,
                'Deleted a class schedule.'
            );

            return redirect()
                ->route('schedules.index')
                ->with('success', 'Schedule deleted successfully.');

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Unable to delete this schedule. It may have existing attendance records.'
            );
        }
    }

    /**
     * Return only active, non-archived students.
     */
    private function eligibleStudents()
    {
        return Student::query()
            ->where('enrollment_status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name');
    }

    /**
     * Get available dropdown options.
     */
    private function getScheduleOptions(): array
    {
        $studentCourses = Student::query()
            ->where('enrollment_status', 'active')
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->distinct()
            ->pluck('course');

        $scheduleCourses = Schedule::query()
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->distinct()
            ->pluck('course');

        $courseOptions = $studentCourses
            ->merge($scheduleCourses)
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique(fn ($value) => strtolower($value))
            ->sort()
            ->values();

        $studentYears = Student::query()
            ->where('enrollment_status', 'active')
            ->whereNotNull('year_level')
            ->where('year_level', '!=', '')
            ->distinct()
            ->pluck('year_level');

        $scheduleYears = Schedule::query()
            ->whereNotNull('year_level')
            ->where('year_level', '!=', '')
            ->distinct()
            ->pluck('year_level');

        $yearLevelOptions = $studentYears
            ->merge($scheduleYears)
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique(fn ($value) => strtolower($value))
            ->sort()
            ->values();

        $academicYearOptions = Schedule::query()
            ->whereNotNull('academic_year')
            ->where('academic_year', '!=', '')
            ->distinct()
            ->pluck('academic_year');

        if (Schema::hasColumn('students', 'academic_year')) {
            $studentAcademicYears = Student::query()
                ->where('enrollment_status', 'active')
                ->whereNotNull('academic_year')
                ->where('academic_year', '!=', '')
                ->distinct()
                ->pluck('academic_year');

            $academicYearOptions = $academicYearOptions
                ->merge($studentAcademicYears);
        }

        $academicYearOptions = $academicYearOptions
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique(fn ($value) => strtolower($value))
            ->sort()
            ->values();

        $semesterOptions = collect([
            '1st Semester',
            '2nd Semester',
            'Summer',
        ]);

        $existingSemesters = Schedule::query()
            ->whereNotNull('semester')
            ->where('semester', '!=', '')
            ->distinct()
            ->pluck('semester');

        $semesterOptions = $semesterOptions
            ->merge($existingSemesters)
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique(fn ($value) => strtolower($value))
            ->values();

        return compact(
            'courseOptions',
            'yearLevelOptions',
            'academicYearOptions',
            'semesterOptions'
        );
    }

    /**
     * Validate schedule information.
     */
    private function validateSchedule(
        Request $request,
        ?Schedule $schedule = null
    ): array {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'course' => [
                'required',
                'string',
                'max:255',
            ],

            'year_level' => [
                'required',
                'string',
                'max:100',
            ],

            'section' => [
                'nullable',
                'string',
                'max:100',
            ],

            'classroom' => [
                'nullable',
                'string',
                'max:100',
            ],

            'classroom_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'class_end_month' => [
                'required',
                'string',
                Rule::in([
                    'January',
                    'February',
                    'March',
                    'April',
                    'May',
                    'June',
                    'July',
                    'August',
                    'September',
                    'October',
                    'November',
                    'December',
                ]),
            ],

            'school_start_time' => [
                'required',
                'date_format:H:i',
            ],

            'attendance_start_time' => [
                'required',
                'date_format:H:i',
            ],

            'late_threshold' => [
                'required',
                'date_format:H:i',
            ],

            'attendance_cutoff' => [
                'required',
                'date_format:H:i',
            ],

            'time_out_time' => [
                'required',
                'date_format:H:i',
            ],

            'school_days' => [
                'required',
                'array',
                'min:1',
            ],

            'school_days.*' => [
                'required',
                Rule::in([
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday',
                ]),
            ],

            'academic_year' => [
                'nullable',
                'string',
                'max:50',
            ],

            'semester' => [
                'nullable',
                'string',
                'max:50',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],

            'student_ids' => [
                'nullable',
                'array',
            ],

            'student_ids.*' => [
                'integer',
                'distinct',
                'exists:students,id',
            ],
        ]);

        /*
         * Enforce eligibility on the server.
         * A manually submitted inactive or archived student ID
         * will not be accepted.
         */
        $studentIds = $validated['student_ids'] ?? [];

        if (!empty($studentIds)) {
            $validStudentIds = $this->eligibleStudents()
                ->whereIn('id', $studentIds)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (count($validStudentIds) !== count($studentIds)) {
                throw ValidationException::withMessages([
                    'student_ids' => 'One or more selected students are inactive, archived, or unavailable. Please select active students only.',
                ]);
            }
        }

        /*
         * Support forms using classroom_number instead of classroom.
         */
        if (
            empty($validated['classroom'])
            && !empty($validated['classroom_number'])
        ) {
            $validated['classroom'] = $validated['classroom_number'];
        }

        unset($validated['classroom_number']);

        return $validated;
    }

    /**
     * Create a consistent snapshot for audit history.
     */
    private function scheduleSnapshot(Schedule $schedule): array
    {
        $schedule->loadMissing('students');

        return [
            'schedule' => $schedule->only([
                'id',
                'name',
                'course',
                'year_level',
                'section',
                'classroom',
                'class_end_month',
                'school_start_time',
                'attendance_start_time',
                'late_threshold',
                'attendance_cutoff',
                'time_out_time',
                'school_days',
                'academic_year',
                'semester',
                'is_active',
            ]),
            'student_ids' => $schedule->students
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all(),
        ];
    }

    /**
     * Write schedule activity to the audit log.
     */
    private function writeAuditLog(
        string $action,
        Schedule $schedule,
        ?array $oldValues,
        ?array $newValues,
        string $description
    ): void {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => 'schedules',
                'record_type' => Schedule::class,
                'record_id' => $schedule->id,
                'description' => $description,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
