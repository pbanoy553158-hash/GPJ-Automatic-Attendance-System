
@php
    /*
    |--------------------------------------------------------------------------
    | Schedule Form Data
    |--------------------------------------------------------------------------
    */

    $programCourses = $programCourses ?? config('um_programs', []);

    $programOptions = collect(
        $programOptions ?? array_keys($programCourses)
    );

    $normalizeProgram = static function ($program): string {
        $normalized = mb_strtolower(trim((string) $program));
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
    };

    $selectedProgram = old('program', $schedule->program ?? '');

    foreach (array_keys($programCourses) as $configuredProgram) {
        if ($normalizeProgram($configuredProgram) === $normalizeProgram($selectedProgram)) {
            $selectedProgram = $configuredProgram;

            break;
        }
    }

    $selectedCourse = old('course', $schedule->course ?? '');
    $selectedYear = old('year_level', $schedule->year_level ?? '');

    $selectedClassroom = old('classroom', $schedule->classroom ?? '');
    $selectedClassEndMonth = old('class_end_month', $schedule->class_end_month ?? '');
    $defaultAcademicYear = isset($schedule) && $schedule->exists
        ? ($schedule->academic_year ?? '')
        : ($defaultAcademicYear ?? '');
    $defaultSemester = isset($schedule) && $schedule->exists
        ? ($schedule->semester ?? '')
        : ($defaultSemester ?? '');
    $selectedAcademicYear = old('academic_year', $defaultAcademicYear);
    $selectedSemester = old('semester', $defaultSemester);

    $selectedDays = old(
        'school_days',
        isset($schedule) ? ($schedule->school_days ?? []) : []
    );

    if (is_string($selectedDays)) {
        $selectedDays = json_decode($selectedDays, true) ?? [];
    }

    $selectedDays = is_array($selectedDays) ? $selectedDays : [];

    $days = [
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
        'Sunday',
    ];

    $selectedStudentIds = collect(old(
        'student_ids',
        isset($schedule) && $schedule->exists
            ? $schedule->students()->pluck('students.id')->all()
            : []
    ))->map(fn ($id) => (string) $id)->all();

    /*
    |--------------------------------------------------------------------------
    | Load Active Students
    |--------------------------------------------------------------------------
    |
    | The controller normally passes the active students.
    | The fallback loads them if the collection is empty.
    |
    | Soft-deleted students are automatically excluded.
    */

    $students = collect($students ?? []);

    if ($students->isEmpty()) {
        $students = \App\Models\Student::query()
            ->whereRaw(
                'LOWER(TRIM(enrollment_status)) = ?',
                ['active']
            )
            ->orderBy('program')
            ->orderBy('year_level')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Registered Student Year Levels By Program
    |--------------------------------------------------------------------------
    |
    | This makes registered student year levels available even when
    | they are not listed in the program curriculum configuration.
    |
    */

    $studentYearLevelsByProgram = $students
        ->filter(function ($student) {
            return trim((string) ($student->program ?? '')) !== ''
                && trim((string) ($student->year_level ?? '')) !== '';
        })
        ->groupBy(function ($student) use ($normalizeProgram) {
            return $normalizeProgram($student->program);
        })
        ->map(function ($programStudents) {
            return $programStudents
                ->pluck('year_level')
                ->map(fn ($year) => trim((string) $year))
                ->filter()
                ->unique(fn ($year) => mb_strtolower($year))
                ->sort()
                ->values()
                ->all();
        })
        ->all();

    /*
    |--------------------------------------------------------------------------
    | Program -> Year Level -> Subject
    |--------------------------------------------------------------------------
    |
    | Year levels come from BOTH:
    | 1. Program configuration.
    | 2. Active registered students.
    |
    | Subjects still come from the program configuration.
    |
    */

    $selectedProgramConfig = $programCourses[$selectedProgram] ?? [];

    $programSubjects = $selectedProgramConfig['subjects'] ?? [];

    $configuredYearLevels = collect(array_keys($programSubjects));

    $registeredYearLevels = collect(
        $studentYearLevelsByProgram[
            $normalizeProgram($selectedProgram)
        ] ?? []
    );

    $yearLevelOptions = $configuredYearLevels
        ->merge($registeredYearLevels)
        ->filter(fn ($year) => trim((string) $year) !== '')
        ->unique(fn ($year) => mb_strtolower(trim((string) $year)))
        ->values();

    if (
        $selectedYear !== '' &&
        !$yearLevelOptions->contains(
            fn ($year) => mb_strtolower((string) $year)
                === mb_strtolower((string) $selectedYear)
        )
    ) {
        $yearLevelOptions->push($selectedYear);
    }

    $courseOptions = collect(
        $programSubjects[$selectedYear] ?? []
    )
        ->filter(fn ($subject) => is_string($subject) && trim($subject) !== '')
        ->map(fn ($subject) => trim($subject))
        ->unique()
        ->values();

    if (
        $selectedCourse !== '' &&
        !$courseOptions->contains($selectedCourse)
    ) {
        $courseOptions->push($selectedCourse);
    }

    /*
    |--------------------------------------------------------------------------
    | Classroom Options
    |--------------------------------------------------------------------------
    */

    $classroomOptions = collect([
        '201',
        '202',
        '203',
        '204',
        '205',
    ]);

    if (
        $selectedClassroom !== '' &&
        !$classroomOptions->contains($selectedClassroom)
    ) {
        $classroomOptions->push($selectedClassroom);
    }

    /*
    |--------------------------------------------------------------------------
    | Class End Month Options
    |--------------------------------------------------------------------------
    */

    $classEndMonthOptions = collect([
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
    ]);

    /*
    |--------------------------------------------------------------------------
    | Academic Year And Semester
    |--------------------------------------------------------------------------
    */

    $academicYearOptions = collect($academicYearOptions ?? []);

    $semesterOptions = collect($semesterOptions ?? [
        '1st Semester',
        '2nd Semester',
        'Summer',
    ]);

    if (
        $selectedAcademicYear !== '' &&
        !$academicYearOptions->contains($selectedAcademicYear)
    ) {
        $academicYearOptions->push($selectedAcademicYear);
    }

    if (
        $selectedSemester !== '' &&
        !$semesterOptions->contains($selectedSemester)
    ) {
        $semesterOptions->push($selectedSemester);
    }

    /*
    |--------------------------------------------------------------------------
    | Form State
    |--------------------------------------------------------------------------
    */

    $editing = isset($schedule) && $schedule->exists;

    $formatTime = function ($value, $default) {
        return empty($value) ? $default : substr((string) $value, 0, 5);
    };
@endphp

<style>
    .schedule-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    .schedule-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 22px;
    }

    .schedule-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 35px solid rgba(255,255,255,.055);
        border-radius: 50%;
        right: -55px;
        top: -100px;
        pointer-events: none;
    }

    .schedule-hero-icon,
    .schedule-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: transparent;
        color: #e87924;
        font-size: 25px;
    }

    .schedule-hero-icon {
        color: #f4a259;
        font-size: 30px;
    }

    .schedule-hero h3 {
        font-size: 23px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .schedule-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
    }

    .schedule-breadcrumb {
        font-size: 13px;
        color: var(--bs-secondary-color);
    }

    .schedule-breadcrumb a {
        color: #e87924;
        text-decoration: none;
    }

    .schedule-breadcrumb a:hover {
        text-decoration: underline;
    }

    .schedule-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .schedule-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .schedule-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .schedule-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .schedule-card-body {
        padding: 24px;
    }

    .schedule-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: var(--bs-body-color);
    }

    .schedule-page .form-control,
    .schedule-page .form-select {
        height: 44px;
        min-height: 44px;
        border-radius: 9px;
        font-size: 14px;
        border-color: #dedede;
        box-shadow: none;
    }

    .schedule-page .form-control:focus,
    .schedule-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.12);
    }

    .schedule-page .form-control:disabled,
    .schedule-page .form-select:disabled {
        background-color: var(--bs-tertiary-bg);
        cursor: not-allowed;
        opacity: .8;
    }

    .schedule-page .form-control::placeholder {
        color: #9aa0a6;
        font-size: 14px;
    }

    .schedule-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    /* SEARCHABLE PROGRAM DROPDOWN */

    .program-dropdown {
        position: relative;
    }

    .program-dropdown-toggle {
        width: 100%;
        height: 44px;
        min-height: 44px;
        padding: 0 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border: 1px solid #dedede;
        border-radius: 9px;
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
        text-align: left;
        font-size: 14px;
        cursor: pointer;
    }

    .program-dropdown-toggle:hover {
        border-color: #e87924;
    }

    .program-dropdown-toggle:focus {
        outline: none;
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.12);
    }

    .program-dropdown-toggle .program-placeholder {
        color: #9aa0a6;
    }

    .program-dropdown-toggle .program-toggle-icon {
        color: #888;
        flex-shrink: 0;
        transition: transform .18s ease;
    }

    .program-dropdown.open .program-toggle-icon {
        transform: rotate(180deg);
    }

    .program-dropdown-menu {
        display: none;
        position: absolute;
        z-index: 1050;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        padding: 9px;
        background: var(--bs-body-bg);
        border: 1px solid #e3e3e3;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,.12);
    }

    .program-dropdown.open .program-dropdown-menu {
        display: block;
    }

    .program-dropdown-search-wrap {
        position: relative;
        margin-bottom: 8px;
    }

    .program-dropdown-search-wrap i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #888;
        pointer-events: none;
    }

    .program-dropdown-search {
        width: 100%;
        height: 40px !important;
        min-height: 40px !important;
        padding: 0 12px 0 36px;
        border: 1px solid #dedede;
        border-radius: 8px;
        font-size: 13px;
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
    }

    .program-dropdown-options {
        max-height: 230px;
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .program-dropdown-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 40px;
        padding: 9px 11px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: var(--bs-body-color);
        font-size: 13px;
        text-align: left;
        cursor: pointer;
    }

    .program-dropdown-option:hover,
    .program-dropdown-option.active {
        background: rgba(232,121,36,.09);
        color: #c96316;
    }

    .program-dropdown-option.selected {
        background: rgba(232,121,36,.12);
        color: #c96316;
        font-weight: 700;
    }

    .program-dropdown-option i {
        color: #e87924;
        flex-shrink: 0;
    }

    .program-dropdown-empty {
        display: none;
        padding: 15px 10px;
        color: #888;
        font-size: 13px;
        text-align: center;
    }

    .program-dropdown-empty.show {
        display: block;
    }

    /* STUDENT ASSIGNMENT */

    .student-assignment-panel {
        border: 1px solid #e6e6e6;
        border-radius: 15px;
        overflow: hidden;
        background: var(--bs-body-bg);
    }

    .student-assignment-heading {
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        border-bottom: 1px solid #eeeeee;
    }

    .student-assignment-heading-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-assignment-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: rgba(232,121,36,.12);
        color: #e87924;
        font-size: 20px;
    }

    .student-assignment-title {
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 3px;
    }

    .student-assignment-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .student-selected-counter {
        background: rgba(232,121,36,.12);
        color: #d96b18;
        border: 1.5px solid #e87924;
        border-radius: 30px;
        padding: 7px 15px;
        font-size: 13px;
        font-weight: 750;
        white-space: nowrap;
    }

    .student-toolbar {
        padding: 16px 20px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .student-search-wrapper {
        position: relative;
        flex: 1;
        min-width: 260px;
    }

    .student-search-wrapper > i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 15px;
        z-index: 1;
    }

    .student-search {
        padding-left: 40px;
        padding-right: 40px;
        background: var(--bs-body-bg);
    }

    .student-search-clear {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #888;
        font-size: 16px;
        display: none;
        cursor: pointer;
    }

    .student-search-clear:hover {
        color: #e87924;
    }

    .student-toolbar-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .student-action-btn {
        min-height: 42px;
        padding: 0 15px;
        border: 1px solid #dedede;
        border-radius: 9px;
        background: var(--bs-body-bg);
        color: #444;
        font-size: 13px;
        font-weight: 650;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: all .16s ease;
    }

    .student-action-btn:hover {
        border-color: #e87924;
        color: #d96b18;
        background: #fffaf5;
    }

    .student-action-btn.clear:hover {
        border-color: #dc3545;
        color: #dc3545;
        background: #fff5f5;
    }

    .student-filter-summary {
        padding: 2px 20px 14px;
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .student-filter-summary > div {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .student-filter-label {
        color: #777;
        font-size: 13px;
    }

    .student-filter-summary strong {
        color: var(--bs-body-color);
        font-size: 14px;
        font-weight: 750;
    }

    .student-list-container {
        max-height: 480px;
        overflow-y: auto;
        padding: 0 20px 18px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .student-option {
        min-width: 0;
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        width: 100%;
        min-height: 112px;
        padding: 16px;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease, transform .2s ease;
        background: var(--bs-body-bg);
        overflow: hidden;
        margin: 0;
    }

    .student-option:hover {
        border-color: #e9a16d;
        background: #fffaf5;
        box-shadow: 0 5px 16px rgba(232,121,36,.08);
        transform: translateY(-2px);
    }

    .student-option.selected {
        border-color: #e87924;
        background: rgba(232,121,36,.055);
        box-shadow: 0 0 0 2px rgba(232,121,36,.09);
    }

    .student-option.hidden {
        display: none !important;
    }

    .student-option input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .student-option-check {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #dedede;
        background: #fff;
        color: transparent;
        font-size: 14px;
        transition: .2s ease;
        margin-left: auto;
        order: 3;
    }

    .student-option.selected .student-option-check {
        background: #e87924;
        border-color: #e87924;
        color: #fff;
    }

    .student-avatar {
        position: relative;
        width: 68px;
        height: 68px;
        min-width: 68px;
        border-radius: 15px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(232,121,36,.09);
        border: 1px solid rgba(232,121,36,.16);
        color: #d96b18;
        font-size: 21px;
        font-weight: 750;
        letter-spacing: -.5px;
        order: 1;
    }

    .student-avatar-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .student-avatar-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .student-option-details {
        min-width: 0;
        flex: 1;
        padding-right: 4px;
        order: 2;
    }

    .student-option-name {
        display: block;
        max-width: 100%;
        color: var(--bs-body-color);
        font-size: 15px;
        font-weight: 750;
        line-height: 1.35;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .student-option-program {
        display: block;
        max-width: 100%;
        color: #d9792d;
        font-size: 12px;
        line-height: 1.4;
        font-weight: 600;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .student-option-year,
    .student-option-id {
        display: block;
        color: #999;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
    }

    .student-option-id {
        margin-top: 4px;
    }

    .student-empty-state {
        grid-column: 1 / -1;
        min-height: 160px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        color: #888;
        text-align: center;
        padding: 25px;
    }

    .student-empty-state > i {
        font-size: 32px;
        color: #c4c4c4;
    }

    .student-empty-state strong {
        color: var(--bs-body-color);
        font-size: 14px;
    }

    .student-empty-state span {
        font-size: 13px;
    }

    .selected-students-section {
        border-top: 1px solid #eeeeee;
        padding: 16px 20px 18px;
        background: #fafafa;
    }

    .selected-students-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .selected-students-heading strong {
        font-size: 13px;
        color: var(--bs-body-color);
    }

    .selected-students-heading span {
        color: #777;
        font-size: 13px;
        font-weight: 600;
    }

    .selected-students-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .selected-student-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 100%;
        padding: 7px 12px;
        background: #e5f4e9;
        border: 1px solid #c5e5ce;
        border-radius: 30px;
        color: #39845a;
        font-size: 12px;
        font-weight: 600;
    }

    .selected-student-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .selected-empty {
        color: #888;
        font-size: 13px;
    }

    /* SCHOOL DAYS */

    .school-days-container {
        border: 1px solid #e6e6e6;
        border-radius: 13px;
        padding: 18px;
        background: var(--bs-body-bg);
    }

    .school-days-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .school-days-heading strong {
        font-size: 14px;
        font-weight: 750;
    }

    .school-days-clear {
        border: 0;
        background: transparent;
        color: #e87924;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
    }

    .school-days-clear:hover {
        color: #bd5c13;
    }

    .school-days-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .school-day-option {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 50px;
        padding: 12px 14px;
        border: 1.5px solid #e2e4e8;
        border-radius: 10px;
        background: var(--bs-body-bg);
        cursor: pointer;
        transition: .18s ease;
        margin: 0;
    }

    .school-day-option:hover {
        border-color: #e87924;
        background: rgba(232,121,36,.05);
    }

    .school-day-option input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .school-day-check {
        width: 20px;
        height: 20px;
        border: 2px solid #b8bec7;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff;
        color: #fff;
        font-size: 13px;
    }

    .school-day-check i {
        display: none;
    }

    .school-day-name {
        font-size: 13px;
        font-weight: 650;
        color: var(--bs-body-color);
    }

    .school-day-option:has(input:checked) {
        border-color: #e87924;
        background: rgba(232,121,36,.09);
        box-shadow: 0 0 0 2px rgba(232,121,36,.12);
    }

    .school-day-option input:checked + .school-day-check {
        background: #e87924;
        border-color: #e87924;
    }

    .school-day-option input:checked + .school-day-check i {
        display: block;
    }

    .school-day-option input:checked ~ .school-day-name {
        color: #c96316;
        font-weight: 750;
    }

    .school-days-summary {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 15px;
        padding: 12px 14px;
        border-radius: 9px;
        background: rgba(232,121,36,.08);
        border: 1px solid rgba(232,121,36,.24);
        color: #b75b18;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.5;
    }

    .school-days-summary i {
        margin-top: 2px;
        flex-shrink: 0;
    }

    /* STATUS AND ACTIONS */

    .schedule-status-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        margin: 0;
    }

    .schedule-status-option .form-check-input {
        width: 19px;
        height: 19px;
        margin-top: 3px;
        cursor: pointer;
    }

    .schedule-status-option .form-check-input:checked {
        background-color: #e87924;
        border-color: #e87924;
    }

    .schedule-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: var(--bs-body-bg);
    }

    .schedule-form-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        padding: 0 22px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        transition: all .2s ease;
    }

    .schedule-page .btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .schedule-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
    }

    .schedule-page .btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .schedule-page .btn-submit:hover {
        color: #fff;
        background: #d96b18;
        border-color: #d96b18;
    }

    @media (max-width: 767px) {
        .schedule-hero {
            padding: 21px;
        }

        .schedule-card-body {
            padding: 18px;
        }

        .schedule-card-header {
            padding: 16px 18px;
        }

        .student-option {
            min-height: 100px;
            padding: 13px;
            gap: 12px;
        }

        .student-avatar {
            width: 60px;
            height: 60px;
            min-width: 60px;
        }

        .student-list-container {
            grid-template-columns: 1fr;
            padding-left: 14px;
            padding-right: 14px;
        }

        .student-toolbar {
            padding-left: 14px;
            padding-right: 14px;
        }

        .student-toolbar-actions {
            width: 100%;
        }

        .student-action-btn {
            flex: 1;
            justify-content: center;
        }

        .school-days-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .schedule-form-actions {
            padding: 16px 18px;
        }

        .schedule-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }

    @media (max-width: 400px) {
        .student-avatar {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 12px;
        }

        .student-option-name {
            font-size: 14px;
        }

        .student-option-check {
            width: 25px;
            height: 25px;
        }

        .school-days-grid {
            grid-template-columns: 1fr;
        }

        .schedule-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .schedule-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="schedule-page">

    {{-- PAGE HERO --}}
    <div class="schedule-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="schedule-hero-icon">
                <i class="bi bi-calendar-week"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit Class Schedule' : 'Create Class Schedule' }}
                </h3>

                <p class="schedule-hero-description">
                    {{ $editing
                        ? 'Update class schedule details, assigned students, attendance windows, and active days.'
                        : 'Configure a new class schedule, assign students, and set attendance monitoring times.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="schedule-breadcrumb">
            <a href="{{ route('schedules.index') }}">Schedules</a>
            <i class="bi bi-chevron-right mx-2"></i>
            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit Schedule' : 'New Schedule' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2" style="font-size:12px;">
            <i class="bi bi-clock me-1" style="color:#e87924;"></i>
            Schedule Management
        </span>
    </div>

    {{-- VALIDATION --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle me-2"></i>
                Please review the following errors.
            </div>

            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CLASS INFORMATION --}}
    <div class="schedule-card">
        <div class="schedule-card-header">
            <div class="schedule-section-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <div>
                <h6 class="schedule-card-title">Class Information</h6>
                <p class="schedule-card-subtitle">
                    Set the degree program, subject, year level, classroom, semester, and assigned students.
                </p>
            </div>
        </div>

        <div class="schedule-card-body">
            <div class="row g-4">

                <input
                    type="hidden"
                    name="name"
                    id="schedule_name"
                    value="{{ $selectedCourse }}"
                >

                {{-- PROGRAM --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Program <span class="text-danger">*</span>
                    </label>

                    <div class="program-dropdown" id="programDropdown">
                        <input
                            type="hidden"
                            name="program"
                            id="schedule_program"
                            value="{{ $selectedProgram }}"
                            required
                        >

                        <button
                            type="button"
                            class="program-dropdown-toggle"
                            id="programDropdownToggle"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                        >
                            <span
                                id="programDropdownSelected"
                                class="{{ $selectedProgram === '' ? 'program-placeholder' : '' }}"
                            >
                                {{ $selectedProgram !== '' ? $selectedProgram : 'Select degree program' }}
                            </span>

                            <i class="bi bi-chevron-down program-toggle-icon"></i>
                        </button>

                        <div class="program-dropdown-menu" id="programDropdownMenu">
                            <div class="program-dropdown-search-wrap">
                                <i class="bi bi-search"></i>

                                <input
                                    type="text"
                                    id="programDropdownSearch"
                                    class="program-dropdown-search"
                                    placeholder="Type to search program..."
                                    autocomplete="off"
                                >
                            </div>

                            <div
                                class="program-dropdown-options"
                                id="programDropdownOptions"
                                role="listbox"
                            >
                                @foreach($programOptions as $program)
                                    <button
                                        type="button"
                                        class="program-dropdown-option {{ (string) $selectedProgram === (string) $program ? 'selected' : '' }}"
                                        data-program-value="{{ $program }}"
                                        role="option"
                                        aria-selected="{{ (string) $selectedProgram === (string) $program ? 'true' : 'false' }}"
                                    >
                                        <span>{{ $program }}</span>

                                        @if((string) $selectedProgram === (string) $program)
                                            <i class="bi bi-check-lg"></i>
                                        @endif
                                    </button>
                                @endforeach
                            </div>

                            <div class="program-dropdown-empty" id="programDropdownEmpty">
                                <i class="bi bi-search me-1"></i>
                                No matching program found.
                            </div>
                        </div>
                    </div>

                    <div class="schedule-hint">
                        Choose a program or type in the search box to find it quickly.
                    </div>

                    @error('program')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- YEAR LEVEL --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Year Level <span class="text-danger">*</span>
                    </label>

                    <select
                        name="year_level"
                        id="schedule_year_level"
                        class="form-select"
                        required
                        {{ $selectedProgram === '' || $yearLevelOptions->isEmpty() ? 'disabled' : '' }}
                    >
                        <option value="">Select year level</option>

                        @foreach($yearLevelOptions as $year)
                            <option
                                value="{{ $year }}"
                                @selected((string) $selectedYear === (string) $year)
                            >
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>

                    <div class="schedule-hint">
                        Year levels include configured options and year levels of registered active students.
                    </div>

                    @error('year_level')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- COURSE / SUBJECT --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Course / Subject <span class="text-danger">*</span>
                    </label>

                    <select
                        name="course"
                        id="schedule_course"
                        class="form-select"
                        required
                        {{ $selectedProgram === '' || $selectedYear === '' || $courseOptions->isEmpty() ? 'disabled' : '' }}
                    >
                        <option value="">Select subject</option>

                        @foreach($courseOptions as $course)
                            <option
                                value="{{ $course }}"
                                @selected((string) $selectedCourse === (string) $course)
                            >
                                {{ $course }}
                            </option>
                        @endforeach
                    </select>

                    <div class="schedule-hint">
                        The selected subject will automatically become the schedule name.
                    </div>

                    @error('course')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- CLASSROOM --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Classroom <span class="text-danger">*</span>
                    </label>

                    <select name="classroom" class="form-select" required>
                        <option value="">Select classroom</option>

                        @foreach($classroomOptions as $classroom)
                            <option
                                value="{{ $classroom }}"
                                @selected((string) $selectedClassroom === (string) $classroom)
                            >
                                {{ $classroom }}
                            </option>
                        @endforeach
                    </select>

                    @error('classroom')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- CLASS END MONTH --}}
                <div class="col-md-6">
                    <label class="form-label">
                        Class End Month <span class="text-danger">*</span>
                    </label>

                    <select name="class_end_month" class="form-select" required>
                        <option value="">Select ending month</option>

                        @foreach($classEndMonthOptions as $month)
                            <option
                                value="{{ $month }}"
                                @selected((string) $selectedClassEndMonth === (string) $month)
                            >
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>

                    <div class="schedule-hint">
                        Month when this class schedule is expected to end.
                    </div>

                    @error('class_end_month')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ACADEMIC YEAR --}}
                <div class="col-md-6">
                    <label class="form-label">Academic Year</label>

                    <select name="academic_year" class="form-select">
                        <option value="">Select academic year</option>

                        @foreach($academicYearOptions as $year)
                            <option
                                value="{{ $year }}"
                                @selected((string) $selectedAcademicYear === (string) $year)
                            >
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- SEMESTER --}}
                <div class="col-md-6">
                    <label class="form-label">Semester</label>

                    <select name="semester" class="form-select">
                        <option value="">Select semester</option>

                        @foreach($semesterOptions as $semester)
                            <option
                                value="{{ $semester }}"
                                @selected((string) $selectedSemester === (string) $semester)
                            >
                                {{ $semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- STUDENT ASSIGNMENT --}}
                <div class="col-12">
                    <div class="student-assignment-panel">

                        <div class="student-assignment-heading">
                            <div class="student-assignment-heading-left">
                                <div class="student-assignment-icon">
                                    <i class="bi bi-people-fill"></i>
                                </div>

                                <div>
                                    <h6 class="student-assignment-title">Student Assignment</h6>
                                    <p class="student-assignment-subtitle">
                                        Students are filtered by their registered program and year level, not by subject.
                                    </p>
                                </div>
                            </div>

                            <span class="student-selected-counter">
                                <i class="bi bi-check2-circle me-1"></i>
                                <span id="selectedStudentCount">{{ count($selectedStudentIds) }}</span>
                                Selected
                            </span>
                        </div>

                        <div class="student-toolbar">
                            <div class="student-search-wrapper">
                                <i class="bi bi-search"></i>

                                <input
                                    type="search"
                                    id="studentSearch"
                                    class="form-control student-search"
                                    placeholder="Search by student name or ID number..."
                                    autocomplete="off"
                                >

                                <button
                                    type="button"
                                    id="clearStudentSearch"
                                    class="student-search-clear"
                                    title="Clear search"
                                >
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </div>

                            <div class="student-toolbar-actions">
                                <button type="button" id="selectAllStudents" class="student-action-btn">
                                    <i class="bi bi-check2-all"></i>
                                    Select All Matching
                                </button>

                                <button type="button" id="clearAllStudents" class="student-action-btn clear">
                                    <i class="bi bi-x-circle"></i>
                                    Clear Selection
                                </button>
                            </div>
                        </div>

                        <div class="student-filter-summary">
                            <div>
                                <span class="student-filter-label">Eligible students:</span>
                                <strong id="eligibleStudentCount">0</strong>
                            </div>

                            <div>
                                <span class="student-filter-label">Matching search:</span>
                                <strong id="visibleStudentCount">0</strong>
                            </div>
                        </div>

                        <div class="student-list-container" id="studentListContainer">

                            @forelse($students as $student)
                                @php
                                    $studentName = trim((string) ($student->full_name ?? ''));

                                    if ($studentName === '') {
                                        $studentName = trim(
                                            ($student->first_name ?? '') . ' ' .
                                            ($student->middle_name ?? '') . ' ' .
                                            ($student->last_name ?? '')
                                        );
                                    }

                                    $studentNumber = trim((string) (
                                        $student->student_number
                                        ?? $student->student_id
                                        ?? ''
                                    ));

                                    $studentProgram = trim((string) ($student->program ?? ''));

                                    $studentYear = trim((string) ($student->year_level ?? ''));

                                    $studentInitials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                        ->implode('');

                                    $studentPhotoUrl = !empty($student->photo_path)
                                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo_path)
                                        : null;

                                    $isStudentSelected = in_array(
                                        (string) $student->id,
                                        $selectedStudentIds,
                                        true
                                    );
                                @endphp

                                <label
                                    class="student-option {{ $isStudentSelected ? 'selected' : '' }}"
                                    data-student-option
                                    data-student-name="{{ strtolower($studentName) }}"
                                    data-student-number="{{ strtolower($studentNumber) }}"
                                    data-program="{{ $normalizeProgram($studentProgram) }}"
                                    data-year="{{ strtolower($studentYear) }}"
                                >
                                    <input
                                        type="checkbox"
                                        class="student-checkbox"
                                        name="student_ids[]"
                                        value="{{ $student->id }}"
                                        @checked($isStudentSelected)
                                    >

                                    <span class="student-avatar">
                                        @if($studentPhotoUrl)
                                            <img
                                                src="{{ $studentPhotoUrl }}"
                                                alt="{{ $studentName ?: 'Student photo' }}"
                                                class="student-avatar-image"
                                                loading="lazy"
                                                onerror="this.hidden=true; this.nextElementSibling.hidden=false;"
                                            >

                                            <span class="student-avatar-fallback" hidden>
                                                {{ $studentInitials !== '' ? $studentInitials : 'ST' }}
                                            </span>
                                        @else
                                            <span class="student-avatar-fallback">
                                                {{ $studentInitials !== '' ? $studentInitials : 'ST' }}
                                            </span>
                                        @endif
                                    </span>

                                    <span class="student-option-details">
                                        <strong class="student-option-name">
                                            {{ $studentName ?: 'Unnamed Student' }}
                                        </strong>

                                        <span class="student-option-program">
                                            {{ $studentProgram !== '' ? $studentProgram : 'No program assigned' }}
                                        </span>

                                        <span class="student-option-year">
                                            <i class="bi bi-bookmark me-1"></i>
                                            {{ $studentYear !== '' ? $studentYear : 'No year level assigned' }}
                                        </span>

                                        <span class="student-option-id">
                                            <i class="bi bi-person-badge me-1"></i>
                                            ID: {{ $studentNumber !== '' ? $studentNumber : 'Not assigned' }}
                                        </span>
                                    </span>

                                    <span class="student-option-check" aria-hidden="true">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                </label>
                            @empty
                                <div class="student-empty-state">
                                    <i class="bi bi-people"></i>
                                    <strong>No students available</strong>
                                    <span>Register active students before assigning them to a schedule.</span>
                                </div>
                            @endforelse

                            <div class="student-empty-state d-none" id="noMatchingStudents">
                                <i class="bi bi-search"></i>
                                <strong>No matching students found</strong>
                                <span>Try changing the program, year level, or search keyword.</span>
                            </div>
                        </div>

                        <div class="selected-students-section">
                            <div class="selected-students-heading">
                                <strong>
                                    <i class="bi bi-person-check me-1" style="color:#4d9b69;"></i>
                                    Selected Students
                                </strong>

                                <span id="selectedStudentsLabel">No students selected</span>
                            </div>

                            <div class="selected-students-list" id="selectedStudentsList">
                                <span class="selected-empty">
                                    Selected students will appear here.
                                </span>
                            </div>
                        </div>

                        @error('student_ids')
                            <div class="text-danger small mt-2 px-3 pb-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- TIME CONFIGURATION --}}
    <div class="schedule-card">
        <div class="schedule-card-header">
            <div class="schedule-section-icon">
                <i class="bi bi-clock"></i>
            </div>

            <div>
                <h6 class="schedule-card-title">Attendance Time Configuration</h6>
                <p class="schedule-card-subtitle">
                    Configure the official school start, attendance scanning, late threshold, and dismissal times.
                </p>
            </div>
        </div>

        <div class="schedule-card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">
                        School Start <span class="text-danger">*</span>
                    </label>

                    <input
                        type="time"
                        name="school_start_time"
                        id="school_start_time"
                        class="form-control"
                        value="{{ old('school_start_time', $formatTime($schedule->school_start_time ?? null, '07:00')) }}"
                        required
                    >

                    <div class="schedule-hint">Official class starting time.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Attendance Start <span class="text-danger">*</span>
                    </label>

                    <input
                        type="time"
                        name="attendance_start_time"
                        id="attendance_start_time"
                        class="form-control"
                        value="{{ old('attendance_start_time', $formatTime($schedule->attendance_start_time ?? null, '07:00')) }}"
                        required
                    >

                    <div class="schedule-hint">
                        Automatically follows School Start when that value is changed. You can still adjust it manually.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Late Threshold <span class="text-danger">*</span>
                    </label>

                    <input
                        type="time"
                        name="late_threshold"
                        class="form-control"
                        value="{{ old('late_threshold', $formatTime($schedule->late_threshold ?? null, '07:30')) }}"
                        required
                    >

                    <div class="schedule-hint">Scans after this time are marked late.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Attendance Cutoff <span class="text-danger">*</span>
                    </label>

                    <input
                        type="time"
                        name="attendance_cutoff"
                        class="form-control"
                        value="{{ old('attendance_cutoff', $formatTime($schedule->attendance_cutoff ?? null, '08:00')) }}"
                        required
                    >

                    <div class="schedule-hint">Latest permitted time-in.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Time Out <span class="text-danger">*</span>
                    </label>

                    <input
                        type="time"
                        name="time_out_time"
                        class="form-control"
                        value="{{ old('time_out_time', $formatTime($schedule->time_out_time ?? null, '16:30')) }}"
                        required
                    >

                    <div class="schedule-hint">Scheduled end of the class day.</div>
                </div>

            </div>
        </div>
    </div>

    {{-- SCHOOL DAYS --}}
    <div class="schedule-card">
        <div class="schedule-card-header">
            <div class="schedule-section-icon">
                <i class="bi bi-calendar-week"></i>
            </div>

            <div>
                <h6 class="schedule-card-title">School Days</h6>
                <p class="schedule-card-subtitle">
                    Choose the days when this class schedule is active.
                </p>
            </div>
        </div>

        <div class="schedule-card-body">
            <div class="school-days-container">

                <div class="school-days-heading">
                    <strong>Select School Days</strong>

                    <button type="button" id="clearDays" class="school-days-clear">
                        <i class="bi bi-x-circle"></i>
                        Clear all
                    </button>
                </div>

                <div class="school-days-grid">
                    @foreach($days as $day)
                        <label class="school-day-option">
                            <input
                                type="checkbox"
                                name="school_days[]"
                                value="{{ $day }}"
                                class="school-day-checkbox"
                                @checked(in_array($day, $selectedDays))
                            >

                            <span class="school-day-check">
                                <i class="bi bi-check2"></i>
                            </span>

                            <span class="school-day-name">{{ $day }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="school-days-summary">
                    <i class="bi bi-calendar-check"></i>
                    <span id="selectedDaysLabel">
                        {{ count($selectedDays) ? implode(', ', $selectedDays) : 'No school days selected' }}
                    </span>
                </div>

                @error('school_days')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    {{-- STATUS AND FORM ACTIONS --}}
    <div class="schedule-card">
        <div class="schedule-card-header">
            <div class="schedule-section-icon">
                <i class="bi bi-toggle-on"></i>
            </div>

            <div>
                <h6 class="schedule-card-title">Schedule Status</h6>
                <p class="schedule-card-subtitle">
                    Control whether this schedule is available for monitoring.
                </p>
            </div>
        </div>

        <div class="schedule-card-body">
            <label class="schedule-status-option">
                <input type="hidden" name="is_active" value="0">

                <input
                    class="form-check-input"
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    @checked((bool) old('is_active', $schedule->is_active ?? true))
                >

                <span>
                    <strong class="d-block" style="font-size:14px;">Active Schedule</strong>

                    <span class="text-muted" style="font-size:13px;">
                        Only active schedules can be selected for attendance monitoring.
                    </span>
                </span>
            </label>
        </div>

        <div class="schedule-form-actions">
            <a href="{{ route('schedules.index') }}" class="btn btn-cancel">
                <i class="bi bi-x-circle"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-submit">
                <i class="bi bi-check-circle"></i>
                {{ $editing ? 'Save Changes' : 'Create Schedule' }}
            </button>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | SEARCHABLE PROGRAM DROPDOWN
    |--------------------------------------------------------------------------
    */

    const programCourseOptions = @json($programCourses);

    /*
     * Registered active student year levels grouped by program.
     * Keys are normalized to lowercase in PHP.
     */
    const studentYearLevelsByProgram = @json($studentYearLevelsByProgram);

    const programDropdown = document.getElementById('programDropdown');
    const programToggle = document.getElementById('programDropdownToggle');
    const programSearch = document.getElementById('programDropdownSearch');
    const programHiddenInput = document.getElementById('schedule_program');
    const programSelectedLabel = document.getElementById('programDropdownSelected');

    const programOptionButtons = Array.from(
        document.querySelectorAll('.program-dropdown-option')
    );

    function normalize(value) {
        return String(value ?? '').trim().toLowerCase();
    }

    function normalizeProgram(value) {
        return normalize(value)
            .replace(/^bachelor of science in\s+/, 'bs ')
            .replace(/^bachelor of arts in\s+/, 'ba ')
            .replace(/^(bs|ba) in\s+/, '$1 ')
            .replace(/\s+/g, ' ');
    }

    function openProgramDropdown() {
        if (!programDropdown) return;

        programDropdown.classList.add('open');
        programToggle?.setAttribute('aria-expanded', 'true');

        if (programSearch) {
            programSearch.value = '';
            filterProgramOptions('');
            setTimeout(() => programSearch.focus(), 0);
        }
    }

    function closeProgramDropdown() {
        if (!programDropdown) return;

        programDropdown.classList.remove('open');
        programToggle?.setAttribute('aria-expanded', 'false');
    }

    function filterProgramOptions(searchTerm) {
        const term = normalize(searchTerm);
        let visibleCount = 0;

        programOptionButtons.forEach(button => {
            const text = normalize(button.dataset.programValue);
            const matches = !term || text.includes(term);

            button.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        document.getElementById('programDropdownEmpty')
            ?.classList.toggle('show', visibleCount === 0);
    }

    function selectProgram(program, shouldReset = true) {
        if (!programHiddenInput) return;

        const previousProgram = programHiddenInput.value;

        programHiddenInput.value = program;

        if (programSelectedLabel) {
            programSelectedLabel.textContent = program || 'Select degree program';
            programSelectedLabel.classList.toggle('program-placeholder', !program);
        }

        programOptionButtons.forEach(button => {
            const isSelected = button.dataset.programValue === program;

            button.classList.toggle('selected', isSelected);
            button.setAttribute('aria-selected', isSelected ? 'true' : 'false');

            button.querySelector('i')?.remove();

            if (isSelected) {
                const icon = document.createElement('i');
                icon.className = 'bi bi-check-lg';
                button.appendChild(icon);
            }
        });

        closeProgramDropdown();

        if (previousProgram !== program && shouldReset) {
            populateYearLevels(program, '');
            populateCourses(program, '', '');

            clearStudentSelections();
            updateStudentSelection();
        }
    }

    programToggle?.addEventListener('click', function () {
        if (programDropdown?.classList.contains('open')) {
            closeProgramDropdown();
        } else {
            openProgramDropdown();
        }
    });

    programSearch?.addEventListener('input', function () {
        filterProgramOptions(this.value);
    });

    programOptionButtons.forEach(button => {
        button.addEventListener('click', function () {
            selectProgram(this.dataset.programValue);
        });
    });

    document.addEventListener('click', function (event) {
        if (programDropdown && !programDropdown.contains(event.target)) {
            closeProgramDropdown();
        }
    });

    programDropdown?.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProgramDropdown();
            programToggle?.focus();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | PROGRAM -> YEAR LEVEL -> SUBJECT
    |--------------------------------------------------------------------------
    */

    const yearSelect = document.getElementById('schedule_year_level');
    const courseSelect = document.getElementById('schedule_course');
    const scheduleNameInput = document.getElementById('schedule_name');

    const initialYear = @json($selectedYear);
    const initialCourse = @json($selectedCourse);

    /*
     * Get configured subjects for a program.
     */
    function getProgramSubjects(program) {
        const config = programCourseOptions[program] || {};

        return config.subjects || {};
    }

    /*
     * Get year levels from BOTH:
     * 1. Program configuration.
     * 2. Active registered students.
     */
    function getProgramYearLevels(program) {
        if (!program) {
            return [];
        }

        const subjects = getProgramSubjects(program);

        const configuredYears = Object.keys(subjects);

        const registeredYears =
            studentYearLevelsByProgram[normalizeProgram(program)] || [];

        const combinedYears = [
            ...configuredYears,
            ...registeredYears
        ];

        const uniqueYears = [];

        const seen = new Set();

        combinedYears.forEach(year => {
            const value = String(year ?? '').trim();
            const key = normalize(value);

            if (value !== '' && !seen.has(key)) {
                seen.add(key);
                uniqueYears.push(value);
            }
        });

        return uniqueYears;
    }

    function syncScheduleName() {
        if (scheduleNameInput && courseSelect) {
            scheduleNameInput.value = courseSelect.value || '';
        }
    }

    /*
     * Populate year levels using configured and registered years.
     */
    function populateYearLevels(program, selectedYear = '') {
        if (!yearSelect) return;

        const years = getProgramYearLevels(program);

        yearSelect.replaceChildren();

        const placeholder = document.createElement('option');

        placeholder.value = '';
        placeholder.textContent = program
            ? (years.length ? 'Select year level' : 'No year levels available')
            : 'Select a program first';

        yearSelect.appendChild(placeholder);

        years.forEach(year => {
            const option = document.createElement('option');

            option.value = year;
            option.textContent = year;
            option.selected = normalize(year) === normalize(selectedYear);

            yearSelect.appendChild(option);
        });

        yearSelect.disabled = !program || years.length === 0;

        if (
            selectedYear &&
            !years.some(year => normalize(year) === normalize(selectedYear))
        ) {
            yearSelect.value = '';
        }
    }

    /*
     * Subjects remain based on the selected program and year
     * in config/um_programs.php.
     *
     * Registered student year levels do not automatically create
     * subjects. They only make the year level selectable.
     */
    function populateCourses(program, year, selectedCourse = '') {
        if (!courseSelect) return;

        const subjects = getProgramSubjects(program);

        const courses = Array.isArray(subjects[year])
            ? subjects[year]
            : [];

        courseSelect.replaceChildren();

        const placeholder = document.createElement('option');

        placeholder.value = '';
        placeholder.textContent = !program
            ? 'Select a program first'
            : !year
                ? 'Select a year level first'
                : courses.length
                    ? 'Select subject'
                    : 'No subjects configured for this year';

        courseSelect.appendChild(placeholder);

        courses.forEach(course => {
            const option = document.createElement('option');

            option.value = course;
            option.textContent = course;
            option.selected = String(course) === String(selectedCourse);

            courseSelect.appendChild(option);
        });

        if (
            selectedCourse &&
            !courses.some(course => String(course) === String(selectedCourse))
        ) {
            const option = document.createElement('option');

            option.value = selectedCourse;
            option.textContent = selectedCourse;
            option.selected = true;

            courseSelect.appendChild(option);
        }

        courseSelect.disabled = !program || !year ||
            (courses.length === 0 && !selectedCourse);

        courseSelect.value = selectedCourse || '';

        syncScheduleName();
    }

    if (programHiddenInput && yearSelect && courseSelect) {

        /*
         * Initial form rendering.
         */
        populateYearLevels(programHiddenInput.value, initialYear);

        populateCourses(
            programHiddenInput.value,
            yearSelect.value,
            initialCourse
        );

        /*
         * When year level changes, update subjects and students.
         */
        yearSelect.addEventListener('change', function () {
            populateCourses(
                programHiddenInput.value,
                yearSelect.value,
                ''
            );

            clearStudentSelections();
            updateStudentSelection();
        });

        /*
         * Subject changes do not affect student eligibility.
         */
        courseSelect.addEventListener('change', function () {
            syncScheduleName();
            updateStudentSelection();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SCHOOL START -> ATTENDANCE START
    |--------------------------------------------------------------------------
    */

    const schoolStartInput = document.getElementById('school_start_time');

    const attendanceStartInput = document.getElementById(
        'attendance_start_time'
    );

    if (schoolStartInput && attendanceStartInput) {
        schoolStartInput.addEventListener('change', function () {
            attendanceStartInput.value = schoolStartInput.value;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENT ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    const studentSearch = document.getElementById('studentSearch');

    const studentOptions = Array.from(
        document.querySelectorAll('[data-student-option]')
    );

    const selectedCount = document.getElementById('selectedStudentCount');
    const eligibleCount = document.getElementById('eligibleStudentCount');
    const visibleCount = document.getElementById('visibleStudentCount');

    const selectedStudentsList = document.getElementById(
        'selectedStudentsList'
    );

    const selectedStudentsLabel = document.getElementById(
        'selectedStudentsLabel'
    );

    const noMatchingStudents = document.getElementById(
        'noMatchingStudents'
    );

    const clearSearchButton = document.getElementById(
        'clearStudentSearch'
    );

    const selectAllButton = document.getElementById(
        'selectAllStudents'
    );

    const clearAllButton = document.getElementById(
        'clearAllStudents'
    );

    function getStudentCheckbox(option) {
        return option.querySelector('.student-checkbox');
    }

    /*
     * Student eligibility depends ONLY on Program + Year Level.
     * Subject selection must never affect student eligibility.
     */
    function isEligible(option) {
        const selectedProgram = normalizeProgram(programHiddenInput?.value);
        const selectedYear = normalize(yearSelect?.value);

        if (!selectedProgram || !selectedYear) {
            return false;
        }

        return normalizeProgram(option.dataset.program) === selectedProgram &&
            normalize(option.dataset.year) === selectedYear;
    }

    function clearStudentSelections() {
        studentOptions.forEach(option => {
            const checkbox = getStudentCheckbox(option);

            if (checkbox) {
                checkbox.checked = false;
            }

            option.classList.remove('selected');
        });
    }

    function updateStudentSelection() {
        const selected = studentOptions.filter(option => {
            return getStudentCheckbox(option)?.checked;
        });

        const eligible = studentOptions.filter(isEligible);

        const searchTerm = normalize(studentSearch?.value);

        let visible = 0;

        studentOptions.forEach(option => {
            const matchesSearch =
                !searchTerm ||
                normalize(option.dataset.studentName).includes(searchTerm) ||
                normalize(option.dataset.studentNumber).includes(searchTerm);

            const shouldShow = isEligible(option) && matchesSearch;

            option.classList.toggle('hidden', !shouldShow);

            option.classList.toggle(
                'selected',
                Boolean(getStudentCheckbox(option)?.checked)
            );

            if (shouldShow) {
                visible++;
            }
        });

        if (selectedCount) {
            selectedCount.textContent = selected.length;
        }

        if (eligibleCount) {
            eligibleCount.textContent = eligible.length;
        }

        if (visibleCount) {
            visibleCount.textContent = visible;
        }

        if (selectedStudentsLabel) {
            selectedStudentsLabel.textContent = selected.length
                ? selected.length + ' student(s) assigned'
                : 'No students selected';
        }

        if (selectedStudentsList) {
            selectedStudentsList.replaceChildren();

            if (!selected.length) {
                const empty = document.createElement('span');

                empty.className = 'selected-empty';
                empty.textContent = 'Selected students will appear here.';

                selectedStudentsList.appendChild(empty);
            } else {
                selected.forEach(option => {
                    const name = option.querySelector(
                        '.student-option-name'
                    )?.textContent.trim() || 'Student';

                    const chip = document.createElement('span');
                    chip.className = 'selected-student-chip';

                    const nameSpan = document.createElement('span');
                    nameSpan.textContent = name;

                    const checkIcon = document.createElement('i');
                    checkIcon.className = 'bi bi-check-circle-fill';

                    chip.appendChild(nameSpan);
                    chip.appendChild(checkIcon);

                    selectedStudentsList.appendChild(chip);
                });
            }
        }

        if (noMatchingStudents) {
            const filtersReady =
                Boolean(programHiddenInput?.value) &&
                Boolean(yearSelect?.value);

            const anyVisible = studentOptions.some(option => {
                return !option.classList.contains('hidden');
            });

            noMatchingStudents.classList.toggle(
                'd-none',
                anyVisible || (!filtersReady && studentOptions.length === 0)
            );

            const emptyTitle = noMatchingStudents.querySelector('strong');
            const emptyDescription = noMatchingStudents.querySelector('span');

            if (!filtersReady && studentOptions.length > 0) {
                if (emptyTitle) {
                    emptyTitle.textContent = 'Select a program and year level';
                }

                if (emptyDescription) {
                    emptyDescription.textContent =
                        'Students will appear after you complete the required class filters.';
                }

                noMatchingStudents.classList.remove('d-none');
            } else {
                if (emptyTitle) {
                    emptyTitle.textContent = 'No matching students found';
                }

                if (emptyDescription) {
                    emptyDescription.textContent =
                        'Try changing the program, year level, or search keyword.';
                }
            }
        }

        if (clearSearchButton) {
            clearSearchButton.style.display =
                studentSearch?.value ? 'block' : 'none';
        }
    }

    studentSearch?.addEventListener('input', updateStudentSelection);

    studentOptions.forEach(option => {
        const checkbox = getStudentCheckbox(option);

        checkbox?.addEventListener('change', updateStudentSelection);
    });

    /*
    |--------------------------------------------------------------------------
    | SELECT ALL MATCHING STUDENTS
    |--------------------------------------------------------------------------
    */

    selectAllButton?.addEventListener('click', function () {
        if (!programHiddenInput?.value || !yearSelect?.value) {
            alert('Please select a program and year level first.');
            return;
        }

        const searchTerm = normalize(studentSearch?.value);

        studentOptions.forEach(option => {
            if (!isEligible(option)) {
                return;
            }

            const matchesSearch =
                !searchTerm ||
                normalize(option.dataset.studentName).includes(searchTerm) ||
                normalize(option.dataset.studentNumber).includes(searchTerm);

            if (matchesSearch) {
                const checkbox = getStudentCheckbox(option);

                if (checkbox) {
                    checkbox.checked = true;
                }
            }
        });

        updateStudentSelection();
    });

    /*
    |--------------------------------------------------------------------------
    | CLEAR ALL STUDENTS
    |--------------------------------------------------------------------------
    */

    clearAllButton?.addEventListener('click', function () {
        clearStudentSelections();
        updateStudentSelection();
    });

    /*
    |--------------------------------------------------------------------------
    | CLEAR SEARCH
    |--------------------------------------------------------------------------
    */

    clearSearchButton?.addEventListener('click', function () {
        if (studentSearch) {
            studentSearch.value = '';
            studentSearch.focus();
        }

        updateStudentSelection();
    });

    /*
    |--------------------------------------------------------------------------
    | SCHOOL DAYS
    |--------------------------------------------------------------------------
    */

    const dayCheckboxes = document.querySelectorAll(
        '.school-day-checkbox'
    );

    const selectedDaysLabel = document.getElementById(
        'selectedDaysLabel'
    );

    const clearDaysButton = document.getElementById('clearDays');

    function updateSelectedDays() {
        const selected = Array.from(dayCheckboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => checkbox.value);

        if (selectedDaysLabel) {
            selectedDaysLabel.textContent = selected.length
                ? selected.join(', ')
                : 'No school days selected';
        }
    }

    dayCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedDays);
    });

    clearDaysButton?.addEventListener('click', function () {
        dayCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });

        updateSelectedDays();
    });

    /*
    |--------------------------------------------------------------------------
    | FORM SUBMISSION VALIDATION
    |--------------------------------------------------------------------------
    */

    const studentAssignmentPanel = document.querySelector(
        '.student-assignment-panel'
    );

    const scheduleForm = studentAssignmentPanel?.closest('form');

    scheduleForm?.addEventListener('submit', function (event) {
        syncScheduleName();

        if (!programHiddenInput?.value) {
            event.preventDefault();

            alert('Please select a program.');

            programToggle?.focus();

            programToggle?.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        if (!yearSelect?.value) {
            event.preventDefault();

            alert('Please select a year level.');

            yearSelect.focus();

            yearSelect.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        if (!courseSelect?.value) {
            event.preventDefault();

            alert('Please select a course or subject.');

            courseSelect.focus();

            courseSelect.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        const selected = studentOptions.filter(option => {
            return getStudentCheckbox(option)?.checked;
        });

        if (selected.length === 0) {
            event.preventDefault();

            alert('Please select at least one eligible student for this schedule.');

            studentAssignmentPanel.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        const invalidSelection = selected.some(option => {
            return !isEligible(option);
        });

        if (invalidSelection) {
            event.preventDefault();

            alert('One or more selected students do not match the selected program and year level.');

            return;
        }

        const selectedDays = Array.from(dayCheckboxes)
            .filter(checkbox => checkbox.checked);

        if (selectedDays.length === 0) {
            event.preventDefault();

            alert('Please select at least one school day for this schedule.');

            document.querySelector('.school-days-container')?.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL RENDERING
    |--------------------------------------------------------------------------
    */

    syncScheduleName();
    updateStudentSelection();
    updateSelectedDays();

});
</script>
@endpush
