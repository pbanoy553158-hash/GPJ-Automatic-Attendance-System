<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    /**
     * Display the schedule list.
     */
    public function index(Request $request)
    {
        // Calculate summary counts independently of search and filters.
        $totalSchedules = Schedule::count();

        $activeSchedules = Schedule::where('is_active', true)->count();

        $inactiveSchedules = Schedule::where('is_active', false)->count();

        // Count all assigned student relationships.
        $assignedStudents = Schedule::withCount('students')
            ->get()
            ->sum('students_count');

        $summary = [
            'total' => $totalSchedules,
            'active' => $activeSchedules,
            'inactive' => $inactiveSchedules,
            'students' => $assignedStudents,
        ];

        // Get the currently active schedule.
        $activeSchedule = Schedule::where('is_active', true)
            ->orderByDesc('updated_at')
            ->first();

        // Build schedule records query.
        $query = Schedule::query()
            ->withCount(['students', 'attendance']);

        // Search filter.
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

        // Status filter.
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

        return view('schedules.create', compact(
            'students',
            'schedule'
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

            // New schedules are active by default unless unchecked.
            $validated['is_active'] = $request->has('is_active')
                ? $request->boolean('is_active')
                : true;

            $schedule = Schedule::create($validated);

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

        return view('schedules.edit', compact(
            'schedule',
            'students'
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

            // An unchecked checkbox must save false.
            $validated['is_active'] = $request->boolean('is_active');

            $schedule->update($validated);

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

        // Support forms using classroom_number instead of classroom.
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
