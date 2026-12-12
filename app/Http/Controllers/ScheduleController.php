<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Schedule;
use App\Models\Setting;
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
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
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

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    /**
     * Show the schedule creation form.
     */
    public function create()
    {
        $schedule = new Schedule;

        // Pass every active, non-deleted student.
        // Program and year filtering is handled by the form.
        $students = $this->eligibleStudents()->get();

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
        $this->normalizeProgramInput($request);

        $validated = $this->validateSchedule($request);

        $schedule = DB::transaction(function () use ($validated, $request) {
            $studentIds = $validated['student_ids'];

            unset($validated['student_ids']);

            $validated['name'] = $validated['course'];
            $validated['is_active'] = $request->boolean('is_active');

            $schedule = Schedule::create($validated);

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

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    /**
     * Show the schedule edit form.
     */
    public function edit(Schedule $schedule)
    {
        $schedule->load('students');

        // Include every active student, not only assigned students.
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
        $this->normalizeProgramInput($request);

        $validated = $this->validateSchedule($request, $schedule);

        $oldValues = $this->scheduleSnapshot($schedule);

        $updatedSchedule = DB::transaction(function () use (
            $validated,
            $request,
            $schedule
        ) {
            $studentIds = $validated['student_ids'];

            unset($validated['student_ids']);

            $validated['name'] = $validated['course'];
            $validated['is_active'] = $request->boolean('is_active');

            $schedule->update($validated);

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

    /*
    |--------------------------------------------------------------------------
    | Schedule Status
    |--------------------------------------------------------------------------
    */

    /**
     * Activate a schedule.
     */
    public function activate(Schedule $schedule)
    {
        if (! $schedule->is_active) {
            $oldValues = $this->scheduleSnapshot($schedule);

            $schedule->update(['is_active' => true]);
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

            $schedule->update(['is_active' => false]);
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

    /*
    |--------------------------------------------------------------------------
    | Program Input Normalization
    |--------------------------------------------------------------------------
    */

    /**
     * Normalize a typed program value to its configured or registered name.
     */
    private function normalizeProgramInput(Request $request): void
    {
        $typedProgram = trim((string) $request->input('program', ''));

        if ($typedProgram === '') {
            return;
        }

        $request->merge([
            'program' => $this->canonicalProgramName($typedProgram),
        ]);
    }

    /**
     * Normalize common degree abbreviations to the configured program name.
     */
    private function canonicalProgramName(string $program): string
    {
        foreach (array_keys($this->getProgramCourses()) as $configuredProgram) {
            if (
                $this->normalizeProgramName($configuredProgram) ===
                $this->normalizeProgramName($program)
            ) {
                return $configuredProgram;
            }
        }

        return trim($program);
    }

    /**
     * Return a stable key for full degree names and their common abbreviations.
     */
    private function normalizeProgramName(string $program): string
    {
        $normalized = mb_strtolower(trim($program));
        $normalized = preg_replace(
            '/^bachelor of science in\s+/u',
            'bs ',
            $normalized
        ) ?? $normalized;
        $normalized = preg_replace(
            '/^bachelor of arts in\s+/u',
            'ba ',
            $normalized
        ) ?? $normalized;
        $normalized = preg_replace(
            '/^(bs|ba) in\s+/u',
            '$1 ',
            $normalized
        ) ?? $normalized;

        return trim(preg_replace('/\s+/u', ' ', $normalized) ?? $normalized);
    }

    /**
     * Return normalized program values that identify the same configured degree.
     *
     * @return array<int, string>
     */
    private function programIdentityKeys(string $program): array
    {
        $canonicalProgram = $this->canonicalProgramName($program);
        $aliases = [$canonicalProgram];

        if (preg_match(
            '/^Bachelor of Science in\s+(.+)$/iu',
            $canonicalProgram,
            $matches
        )) {
            $aliases[] = 'BS '.$matches[1];
            $aliases[] = 'BS in '.$matches[1];
        } elseif (preg_match(
            '/^Bachelor of Arts in\s+(.+)$/iu',
            $canonicalProgram,
            $matches
        )) {
            $aliases[] = 'BA '.$matches[1];
            $aliases[] = 'BA in '.$matches[1];
        }

        return collect($aliases)
            ->map(fn ($alias) => mb_strtolower(trim($alias)))
            ->unique()
            ->values()
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Student Eligibility
    |--------------------------------------------------------------------------
    */

    /**
     * Return all active, non-deleted students.
     *
     * This query deliberately does not filter by:
     * - Program
     * - Year level
     * - Subject
     *
     * The schedule form uses Program and Year Level to filter
     * the returned students.
     */
    private function eligibleStudents()
    {
        return Student::query()
            ->whereRaw(
                'LOWER(TRIM(enrollment_status)) = ?',
                ['active']
            )
            ->orderBy('program')
            ->orderBy('year_level')
            ->orderBy('last_name')
            ->orderBy('first_name');
    }

    /*
    |--------------------------------------------------------------------------
    | Program and Subject Configuration
    |--------------------------------------------------------------------------
    */

    /**
     * Get configured degree programs.
     */
    private function getProgramCourses(): array
    {
        $programs = config('um_programs', []);

        return is_array($programs) ? $programs : [];
    }

    /**
     * Get program options from both configuration and active students.
     */
    private function getProgramOptions()
    {
        $configuredPrograms = collect(
            array_keys($this->getProgramCourses())
        );

        $registeredPrograms = Student::query()
            ->whereRaw(
                'LOWER(TRIM(enrollment_status)) = ?',
                ['active']
            )
            ->whereNotNull('program')
            ->whereRaw("TRIM(program) != ''")
            ->distinct()
            ->pluck('program');

        return $configuredPrograms
            ->merge($registeredPrograms)
            ->map(fn ($program) => $this->canonicalProgramName((string) $program))
            ->filter()
            ->unique(fn ($program) => $this->normalizeProgramName($program))
            ->sort()
            ->values();
    }

    /**
     * Get available year levels for a specific program.
     *
     * Year levels come from:
     * - Configured program subjects.
     * - Active students registered under the program.
     * - Existing schedules under the program.
     */
    private function getYearLevelsFor(string $program): array
    {
        $programs = $this->getProgramCourses();

        $configuredYearLevels = [];

        foreach ($programs as $configuredProgram => $programConfig) {
            if (
                $this->normalizeProgramName((string) $configuredProgram) !==
                $this->normalizeProgramName($program)
            ) {
                continue;
            }

            $subjects = is_array($programConfig)
                ? ($programConfig['subjects'] ?? [])
                : [];

            $configuredYearLevels = is_array($subjects)
                ? array_keys($subjects)
                : [];

            break;
        }

        $studentYearLevels = Student::query()
            ->whereRaw(
                'LOWER(TRIM(enrollment_status)) = ?',
                ['active']
            )
            ->whereIn(
                DB::raw('LOWER(TRIM(program))'),
                $this->programIdentityKeys($program)
            )
            ->whereNotNull('year_level')
            ->whereRaw("TRIM(year_level) != ''")
            ->distinct()
            ->pluck('year_level');

        $scheduleYearLevels = Schedule::query()
            ->whereIn(
                DB::raw('LOWER(TRIM(program))'),
                $this->programIdentityKeys($program)
            )
            ->whereNotNull('year_level')
            ->whereRaw("TRIM(year_level) != ''")
            ->distinct()
            ->pluck('year_level');

        return collect($configuredYearLevels)
            ->merge($studentYearLevels)
            ->merge($scheduleYearLevels)
            ->map(fn ($year) => trim((string) $year))
            ->filter()
            ->unique(fn ($year) => mb_strtolower($year))
            ->values()
            ->all();
    }

    /**
     * Get subjects belonging to a program and year level.
     *
     * Subjects are intentionally independent of student eligibility.
     */
    private function getSubjectsFor(
        string $program,
        string $yearLevel
    ): array {
        $programs = $this->getProgramCourses();

        foreach ($programs as $configuredProgram => $programConfig) {
            if (
                $this->normalizeProgramName((string) $configuredProgram) !==
                $this->normalizeProgramName($program)
            ) {
                continue;
            }

            $subjects = is_array($programConfig)
                ? ($programConfig['subjects'] ?? [])
                : [];

            if (! is_array($subjects)) {
                return [];
            }

            foreach ($subjects as $configuredYear => $configuredSubjects) {
                if (
                    mb_strtolower(trim((string) $configuredYear)) !==
                    mb_strtolower(trim($yearLevel))
                ) {
                    continue;
                }

                if (! is_array($configuredSubjects)) {
                    return [];
                }

                return collect($configuredSubjects)
                    ->filter(fn ($subject) => is_string($subject))
                    ->map(fn ($subject) => trim($subject))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();
            }
        }

        return [];
    }

    /*
    |--------------------------------------------------------------------------
    | Schedule Form Options
    |--------------------------------------------------------------------------
    */

    /**
     * Get available options for schedule forms.
     */
    private function getScheduleOptions(): array
    {
        $programCourses = $this->getProgramCourses();

        // Configured programs + programs of active registered students.
        $programOptions = $this->getProgramOptions();

        // Collect year levels from configured programs.
        $configuredYearLevels = collect($programCourses)
            ->flatMap(function ($program) {
                if (! is_array($program)) {
                    return [];
                }

                $subjects = $program['subjects'] ?? [];

                return is_array($subjects)
                    ? array_keys($subjects)
                    : [];
            });

        // Standard year levels are available as general options.
        $standardYearLevels = collect([
            '1st Year',
            '2nd Year',
            '3rd Year',
            '4th Year',
            '5th Year',
            'Graduate',
            'Other',
        ]);

        // Year levels belonging to active students.
        $studentYears = Student::query()
            ->whereRaw(
                'LOWER(TRIM(enrollment_status)) = ?',
                ['active']
            )
            ->whereNotNull('year_level')
            ->whereRaw("TRIM(year_level) != ''")
            ->distinct()
            ->pluck('year_level');

        // Year levels already used by schedules.
        $scheduleYears = Schedule::query()
            ->whereNotNull('year_level')
            ->whereRaw("TRIM(year_level) != ''")
            ->distinct()
            ->pluck('year_level');

        $yearLevelOptions = $standardYearLevels
            ->merge($configuredYearLevels)
            ->merge($studentYears)
            ->merge($scheduleYears)
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique(fn ($value) => mb_strtolower($value))
            ->values();

        // Subjects from configuration.
        $configuredSubjects = collect($programCourses)
            ->flatMap(function ($program) {
                if (! is_array($program)) {
                    return [];
                }

                $subjects = $program['subjects'] ?? [];

                if (! is_array($subjects)) {
                    return [];
                }

                return collect($subjects)->flatten();
            });

        // Preserve subjects already used by existing schedules.
        $existingScheduleSubjects = Schedule::query()
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->distinct()
            ->pluck('course');

        $courseOptions = $configuredSubjects
            ->merge($existingScheduleSubjects)
            ->filter(fn ($value) => is_string($value))
            ->map(fn ($value) => trim($value))
            ->filter()
            ->unique(fn ($value) => mb_strtolower($value))
            ->sort()
            ->values();

        // Academic year options.
        $academicYearOptions = Schedule::query()
            ->whereNotNull('academic_year')
            ->where('academic_year', '!=', '')
            ->distinct()
            ->pluck('academic_year');

        $defaultAcademicYear = (string) (
            Setting::query()->where('key', 'academic_year')->value('value') ?? ''
        );

        $academicYearOptions->prepend($defaultAcademicYear);

        if (
            Schema::hasTable('students') &&
            Schema::hasColumn('students', 'academic_year')
        ) {
            $studentAcademicYears = Student::query()
                ->whereRaw(
                    'LOWER(TRIM(enrollment_status)) = ?',
                    ['active']
                )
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
            ->unique(fn ($value) => mb_strtolower($value))
            ->sort()
            ->values();

        // Semester options.
        $semesterOptions = collect([
            '1st Semester',
            '2nd Semester',
            'Summer',
        ]);

        $defaultSemester = (string) (
            Setting::query()->where('key', 'semester')->value('value') ?? ''
        );

        $semesterOptions->prepend($defaultSemester);

        $existingSemesters = Schedule::query()
            ->whereNotNull('semester')
            ->where('semester', '!=', '')
            ->distinct()
            ->pluck('semester');

        $semesterOptions = $semesterOptions
            ->merge($existingSemesters)
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique(fn ($value) => mb_strtolower($value))
            ->values();

        return compact(
            'programCourses',
            'programOptions',
            'courseOptions',
            'yearLevelOptions',
            'academicYearOptions',
            'semesterOptions',
            'defaultAcademicYear',
            'defaultSemester'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    /**
     * Validate schedule information and assigned students.
     */
    private function validateSchedule(
        Request $request,
        ?Schedule $schedule = null
    ): array {
        $selectedProgram = trim(
            (string) $request->input('program', '')
        );

        $selectedYearLevel = trim(
            (string) $request->input('year_level', '')
        );

        $allowedPrograms = $this->getProgramOptions()->all();

        $allowedYearLevels = $this->getYearLevelsFor(
            $selectedProgram
        );

        $allowedSubjects = $this->getSubjectsFor(
            $selectedProgram,
            $selectedYearLevel
        );

        $validated = $request->validate([
            'program' => [
                'required',
                'string',
                'max:255',
                Rule::in($allowedPrograms),
            ],

            'year_level' => [
                'required',
                'string',
                'max:100',
                Rule::in($allowedYearLevels),
            ],

            'course' => [
                'required',
                'string',
                'max:255',
                Rule::in($allowedSubjects),
            ],

            'section' => [
                'nullable',
                'string',
                'max:100',
            ],

            'classroom' => [
                'required',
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
                'required',
                'array',
                'min:1',
            ],

            'student_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:students,id',
            ],
        ]);

        /*
         * Verify that every selected student:
         * - Is not soft deleted.
         * - Is actively enrolled.
         * - Belongs to the selected program.
         * - Belongs to the selected year level.
         *
         * Subject is deliberately not checked here.
         */
        $studentIds = $validated['student_ids'];

        $validStudentIds = $this->eligibleStudents()
            ->whereIn(
                DB::raw('LOWER(TRIM(program))'),
                $this->programIdentityKeys($validated['program'])
            )
            ->whereRaw(
                'LOWER(TRIM(year_level)) = ?',
                [mb_strtolower(trim($validated['year_level']))]
            )
            ->whereIn('id', $studentIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($validStudentIds) !== count($studentIds)) {
            throw ValidationException::withMessages([
                'student_ids' => 'One or more selected students do not belong to the selected Program or Year Level, or are not actively enrolled. Please review your student assignments.',
            ]);
        }

        if (
            empty($validated['classroom']) &&
            ! empty($validated['classroom_number'])
        ) {
            $validated['classroom'] = $validated['classroom_number'];
        }

        unset($validated['classroom_number']);

        $validated['name'] = $validated['course'];

        return $validated;
    }

    /*
    |--------------------------------------------------------------------------
    | Audit History
    |--------------------------------------------------------------------------
    */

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
                'program',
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
