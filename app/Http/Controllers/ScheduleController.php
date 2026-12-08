<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    /**
     * Display the schedule list.
     */
    public function index(Request $request)
    {
        $totalSchedules = Schedule::count();

        $activeSchedules = Schedule::where('is_active', true)->count();

        $inactiveSchedules = Schedule::where('is_active', false)->count();

        $assignedStudents = Schedule::withCount('students')
            ->get()
            ->sum('students_count');

        $summary = [
            'total' => $totalSchedules,
            'active' => $activeSchedules,
            'inactive' => $inactiveSchedules,
            'students' => $assignedStudents,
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
        $students = Student::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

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

        DB::transaction(function () use ($validated, $request) {
            $studentIds = $validated['student_ids'] ?? [];

            unset($validated['student_ids']);

            $validated['is_active'] = $request->has('is_active')
                ? $request->boolean('is_active')
                : true;

            $schedule = Schedule::create($validated);

            /*
             * Assign students to this schedule only.
             *
             * A student can also belong to other schedules.
             * This does not remove their assignments from other schedules.
             */
            $schedule->students()->sync($studentIds);
        });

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

        $students = Student::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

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

        DB::transaction(function () use ($validated, $request, $schedule) {
            $studentIds = $validated['student_ids'] ?? [];

            unset($validated['student_ids']);

            $validated['is_active'] = $request->boolean('is_active');

            $schedule->update($validated);

            /*
             * Sync only this schedule's assignments.
             * Other schedules assigned to the same students are untouched.
             */
            $schedule->students()->sync($studentIds);
        });

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    /**
     * Activate a schedule.
     */
    public function activate(Schedule $schedule)
    {
        $schedule->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule activated successfully.');
    }

    /**
     * Deactivate a schedule.
     */
    public function deactivate(Schedule $schedule)
    {
        $schedule->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule deactivated successfully.');
    }

    /**
     * Delete a schedule.
     */
    public function destroy(Schedule $schedule)
    {
        try {
            DB::transaction(function () use ($schedule) {
                $schedule->students()->detach();

                $schedule->delete();
            });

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
     * Get available dropdown options.
     *
     * Options are collected from both:
     * - Existing student records
     * - Existing schedule records
     *
     * This means an existing course, year level, or academic year
     * remains selectable even if no new student was registered.
     */
    private function getScheduleOptions(): array
    {
        $studentCourses = Student::query()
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

        /*
         * Include student academic years too, if that column exists
         * in the current students table.
         */
        if (Schema::hasColumn('students', 'academic_year')) {
            $studentAcademicYears = Student::query()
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
         * Make sure only existing, non-archived students are assigned.
         * This also prevents assigning soft-deleted students.
         */
        $studentIds = $validated['student_ids'] ?? [];

        if (!empty($studentIds)) {
            $validStudentIds = Student::query()
                ->whereIn('id', $studentIds)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (count($validStudentIds) !== count($studentIds)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'student_ids' => 'One or more selected students are unavailable or archived.',
                ]);
            }
        }

        /*
         * Support forms using classroom_number instead of classroom.
         */
        if (
            empty($validated['classroom']) &&
            !empty($validated['classroom_number'])
        ) {
            $validated['classroom'] = $validated['classroom_number'];
        }

        unset($validated['classroom_number']);

        return $validated;
    }
}
