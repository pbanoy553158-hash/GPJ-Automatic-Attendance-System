<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    private function formData(): array
    {
        $currentYear = (int) now()->format('Y');

        $academicYears = [];

        for ($year = $currentYear - 2; $year <= $currentYear + 2; $year++) {
            $academicYears[] = $year . '-' . ($year + 1);
        }

        return [
            'courses' => Student::whereNotNull('course')
                ->distinct()->orderBy('course')->pluck('course'),

            'yearLevels' => Student::whereNotNull('year_level')
                ->distinct()->orderBy('year_level')->pluck('year_level'),

            'sections' => Student::whereNotNull('section')
                ->distinct()->orderBy('section')->pluck('section'),

            'academicYears' => $academicYears,

            'days' => [
                'Monday', 'Tuesday', 'Wednesday', 'Thursday',
                'Friday', 'Saturday', 'Sunday',
            ],
        ];
    }

    public function index()
    {
        $schedules = Schedule::orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10);

        $activeSchedule = Schedule::where('is_active', true)->first();

        return view('schedules.index', compact(
            'schedules',
            'activeSchedule'
        ));
    }

    public function create()
    {
        return view('schedules.form', array_merge(
            $this->formData(),
            [
                'schedule' => new Schedule(),
                'isEdit' => false,
            ]
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        DB::transaction(function () use ($validated) {
            Schedule::query()->lockForUpdate()->get();

            if ($validated['is_active']) {
                Schedule::where('is_active', true)
                    ->update(['is_active' => false]);
            }

            Schedule::create($validated);
        });

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function edit(Schedule $schedule)
    {
        return view('schedules.form', array_merge(
            $this->formData(),
            [
                'schedule' => $schedule,
                'isEdit' => true,
            ]
        ));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $this->validateSchedule($request);

        DB::transaction(function () use ($schedule, $validated) {
            Schedule::query()->lockForUpdate()->get();

            if ($validated['is_active']) {
                Schedule::where('is_active', true)
                    ->where('id', '!=', $schedule->id)
                    ->update(['is_active' => false]);
            }

            $schedule->update($validated);
        });

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function activate(Schedule $schedule)
    {
        DB::transaction(function () use ($schedule) {
            Schedule::query()->lockForUpdate()->get();

            Schedule::where('is_active', true)
                ->where('id', '!=', $schedule->id)
                ->update(['is_active' => false]);

            $schedule->update(['is_active' => true]);
        });

        return redirect()
            ->route('schedules.index')
            ->with('success', $schedule->name . ' is now the active schedule.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                Rule::in([
                    'Morning',
                    'Afternoon',
                    'Whole Day',
                    'Custom Class Time',
                ]),
            ],

            'course' => ['nullable', 'string', 'max:255'],
            'year_level' => ['nullable', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],

            'school_start_time' => ['required', 'date_format:H:i'],
            'attendance_start_time' => ['required', 'date_format:H:i'],
            'late_threshold' => ['required', 'date_format:H:i'],
            'attendance_cutoff' => ['required', 'date_format:H:i'],
            'time_out_time' => ['required', 'date_format:H:i'],

            'school_days' => ['required', 'array', 'min:1'],
            'school_days.*' => [
                'required',
                Rule::in([
                    'Monday', 'Tuesday', 'Wednesday',
                    'Thursday', 'Friday', 'Saturday', 'Sunday',
                ]),
            ],

            'academic_year' => ['nullable', 'string', 'max:20'],
            'semester' => [
                'nullable',
                Rule::in(['1st Semester', '2nd Semester', 'Summer']),
            ],

            'is_active' => ['required', Rule::in(['0', '1'])],
        ]);
    }
}
