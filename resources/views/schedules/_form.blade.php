
@php
    /*
    |--------------------------------------------------------------------------
    | Selected Values
    |--------------------------------------------------------------------------
    */

    $selectedDays = old(
        'school_days',
        isset($schedule) ? ($schedule->school_days ?? []) : []
    );

    if (is_string($selectedDays)) {
        $selectedDays = json_decode($selectedDays, true) ?? [];
    }

    $selectedDays = is_array($selectedDays) ? $selectedDays : [];

    $days = [
        'Monday', 'Tuesday', 'Wednesday', 'Thursday',
        'Friday', 'Saturday', 'Sunday',
    ];

    $selectedCourse = old('course', $schedule->course ?? '');
    $selectedYear = old('year_level', $schedule->year_level ?? '');
    $selectedClassroom = old('classroom', $schedule->classroom ?? '');
    $selectedClassEndMonth = old('class_end_month', $schedule->class_end_month ?? '');
    $selectedAcademicYear = old('academic_year', $schedule->academic_year ?? '');
    $selectedSemester = old('semester', $schedule->semester ?? '');

    $selectedStudentIds = collect(old(
        'student_ids',
        isset($schedule) && $schedule->exists
            ? $schedule->students()->pluck('students.id')->all()
            : []
    ))->map(fn ($id) => (string) $id)->all();

    /*
    |--------------------------------------------------------------------------
    | Dropdown Collections
    |--------------------------------------------------------------------------
    */

    $courseOptions = collect($courseOptions ?? []);
    $yearLevelOptions = collect($yearLevelOptions ?? []);
    $classroomOptions = collect(['201', '202', '203', '204', '205']);

    $classEndMonthOptions = collect([
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
    ]);

    $students = collect($students ?? []);
    $academicYearOptions = collect($academicYearOptions ?? []);

    $semesterOptions = collect($semesterOptions ?? [
        '1st Semester',
        '2nd Semester',
        'Summer',
    ]);

    if ($selectedCourse !== '' && !$courseOptions->contains($selectedCourse)) {
        $courseOptions->push($selectedCourse);
    }

    if ($selectedYear !== '' && !$yearLevelOptions->contains($selectedYear)) {
        $yearLevelOptions->push($selectedYear);
    }

    if ($selectedAcademicYear !== '' && !$academicYearOptions->contains($selectedAcademicYear)) {
        $academicYearOptions->push($selectedAcademicYear);
    }

    if ($selectedSemester !== '' && !$semesterOptions->contains($selectedSemester)) {
        $semesterOptions->push($selectedSemester);
    }

    $courseOptions = $courseOptions->sort()->values();
    $yearLevelOptions = $yearLevelOptions->sort()->values();
    $academicYearOptions = $academicYearOptions->sort()->values();
    $semesterOptions = $semesterOptions->values();

    $editing = isset($schedule) && $schedule->exists;

    /*
    |--------------------------------------------------------------------------
    | Time Formatter
    |--------------------------------------------------------------------------
    */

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

    /* PAGE HEADER */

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

    .schedule-hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: transparent;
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

    /* GENERAL CARDS */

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

    .schedule-section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: transparent;
        color: #e87924;
        font-size: 25px;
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

    /* STUDENT CARD */

    .student-option {
        min-width: 0;
        min-height: 104px;
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        border: 1.5px solid #e4e6ea;
        border-radius: 12px;
        cursor: pointer;
        transition: border-color .16s ease, background .16s ease, box-shadow .16s ease;
        background: var(--bs-body-bg);
        margin: 0;
    }

    .student-option:hover {
        border-color: #e87924;
        background: #fffaf5;
        box-shadow: 0 3px 10px rgba(232,121,36,.08);
    }

    .student-option.selected {
        border-color: #e87924;
        background: rgba(232,121,36,.08);
        box-shadow: 0 0 0 2px rgba(232,121,36,.16);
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
        width: 22px;
        height: 22px;
        border: 2px solid #b8bec7;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #fff;
        font-size: 14px;
        background: #fff;
        transition: .15s ease;
    }

    .student-option.selected .student-option-check {
        border-color: #e87924;
        background: #e87924;
    }

    .student-avatar {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        background: rgba(232,121,36,.12);
        color: #d96b18;
        font-size: 15px;
        font-weight: 800;
        border: 1px solid rgba(232,121,36,.2);
        transition: border-color .16s ease;
    }

    .student-option.selected .student-avatar {
        border-color: #e87924;
    }

    .student-avatar-image {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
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
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
        flex: 1;
    }

    .student-option-name {
        max-width: 100%;
        color: var(--bs-body-color);
        font-size: 14px;
        line-height: 1.4;
        font-weight: 750;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .student-option-program {
        max-width: 100%;
        color: #609878;
        font-size: 11px;
        line-height: 1.35;
        font-weight: 500;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .student-option-selected {
        display: none;
        color: #39845a;
        background: #e5f4e9;
        border: 1px solid #c5e5ce;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .student-option.selected .student-option-selected {
        display: inline-flex;
        align-items: center;
        gap: 5px;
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

    /* SELECTED STUDENTS */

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

    /* SCHEDULE STATUS & FORM ACTIONS */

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

    /* RESPONSIVE */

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

    @media (max-width: 480px) {
        .student-option {
            gap: 10px;
            padding: 11px;
        }

        .student-avatar {
            width: 54px;
            height: 54px;
            border-radius: 12px;
        }

        .student-option-name {
            font-size: 13px;
        }

        .student-option-program {
            font-size: 11px;
        }

        .student-option-selected {
            padding: 4px 7px;
            font-size: 10px;
        }
    }

    @media (max-width: 400px) {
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
                    Set the course, year level, classroom, semester, and students for this schedule.
                </p>
            </div>
        </div>

        <div class="schedule-card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Schedule Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $schedule->name ?? '') }}"
                        placeholder="e.g. BSIT 2A Morning"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Course <span class="text-danger">*</span></label>
                    <select name="course" id="schedule_course" class="form-select" required>
                        <option value="">Select course</option>
                        @forelse($courseOptions as $course)
                            <option value="{{ $course }}" @selected((string) $selectedCourse === (string) $course)>
                                {{ $course }}
                            </option>
                        @empty
                            <option value="" disabled>No courses found. Register a student first.</option>
                        @endforelse
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Year Level <span class="text-danger">*</span></label>
                    <select name="year_level" id="schedule_year_level" class="form-select" required>
                        <option value="">Select year level</option>
                        @forelse($yearLevelOptions as $year)
                            <option value="{{ $year }}" @selected((string) $selectedYear === (string) $year)>
                                {{ $year }}
                            </option>
                        @empty
                            <option value="" disabled>No year levels found. Register a student first.</option>
                        @endforelse
                    </select>

                    @if($yearLevelOptions->isEmpty())
                        <div class="schedule-hint text-danger">
                            No year levels are available in the registered student records.
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">Classroom <span class="text-danger">*</span></label>
                    <select name="classroom" class="form-select" required>
                        <option value="">Select classroom</option>
                        @foreach($classroomOptions as $classroom)
                            <option value="{{ $classroom }}" @selected((string) $selectedClassroom === (string) $classroom)>
                                {{ $classroom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Class End Month <span class="text-danger">*</span></label>
                    <select name="class_end_month" class="form-select" required>
                        <option value="">Select ending month</option>
                        @foreach($classEndMonthOptions as $month)
                            <option value="{{ $month }}" @selected((string) $selectedClassEndMonth === (string) $month)>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                    <div class="schedule-hint">
                        Month when this class schedule is expected to end.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year" class="form-select">
                        <option value="">Select academic year</option>
                        @foreach($academicYearOptions as $year)
                            <option value="{{ $year }}" @selected((string) $selectedAcademicYear === (string) $year)>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select">
                        <option value="">Select semester</option>
                        @foreach($semesterOptions as $semester)
                            <option value="{{ $semester }}" @selected((string) $selectedSemester === (string) $semester)>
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
                                        Assign multiple students to this class schedule.
                                    </p>
                                </div>
                            </div>

                            <span class="student-selected-counter">
                                <i class="bi bi-check2-circle me-1"></i>
                                <span id="selectedStudentCount">{{ count($selectedStudentIds) }}</span>
                                Selected
                            </span>
                        </div>

                        {{-- REMOVED: Student assignment explanatory information box --}}

                        <div class="student-toolbar">
                            <div class="student-search-wrapper">
                                <i class="bi bi-search"></i>
                                <input
                                    type="search"
                                    id="studentSearch"
                                    class="form-control student-search"
                                    placeholder="Search by student name or student number..."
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
                                <span class="student-filter-label">Showing eligible students:</span>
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

                                    $studentCourse = trim((string) ($student->course ?? ''));
                                    $studentYear = trim((string) ($student->year_level ?? ''));

                                    $courseYearLabel = collect([$studentCourse, $studentYear])
                                        ->filter(fn ($part) => $part !== '')
                                        ->implode(' · ');

                                    $studentInitials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                        ->implode('');

                                    $studentPhotoUrl = !empty($student->photo_path)
                                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo_path)
                                        : null;
                                @endphp

                                <label
                                    class="student-option"
                                    data-student-option
                                    data-student-name="{{ strtolower($studentName) }}"
                                    data-student-number="{{ strtolower($studentNumber) }}"
                                    data-course="{{ strtolower($studentCourse) }}"
                                    data-year="{{ strtolower($studentYear) }}"
                                    data-student-id="{{ $student->id }}"
                                >
                                    <input
                                        type="checkbox"
                                        class="student-checkbox"
                                        name="student_ids[]"
                                        value="{{ $student->id }}"
                                        @checked(in_array((string) $student->id, $selectedStudentIds, true))
                                    >

                                    <span class="student-option-check">
                                        <i class="bi bi-check2"></i>
                                    </span>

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
                                            {{ $courseYearLabel !== '' ? $courseYearLabel : 'No course or year level assigned' }}
                                        </span>
                                    </span>

                                    <span class="student-option-selected">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Selected
                                    </span>
                                </label>
                            @empty
                                <div class="student-empty-state">
                                    <i class="bi bi-people"></i>
                                    <strong>No students available</strong>
                                    <span>Register students before assigning them to a schedule.</span>
                                </div>
                            @endforelse

                            <div class="student-empty-state d-none" id="noMatchingStudents">
                                <i class="bi bi-search"></i>
                                <strong>No matching students found</strong>
                                <span>Try changing the course, year level, or search keyword.</span>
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

                        {{-- REMOVED: Attendance roster explanatory hint --}}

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
                    <label class="form-label">School Start <span class="text-danger">*</span></label>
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
                    <label class="form-label">Attendance Start <span class="text-danger">*</span></label>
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
                    <label class="form-label">Late Threshold <span class="text-danger">*</span></label>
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
                    <label class="form-label">Attendance Cutoff <span class="text-danger">*</span></label>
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
                    <label class="form-label">Time Out <span class="text-danger">*</span></label>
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

    {{-- STATUS & FORM ACTIONS --}}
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
    | SCHOOL START -> ATTENDANCE START
    |--------------------------------------------------------------------------
    */

    const schoolStartInput = document.getElementById('school_start_time');
    const attendanceStartInput = document.getElementById('attendance_start_time');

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

    const courseSelect = document.getElementById('schedule_course');
    const yearSelect = document.getElementById('schedule_year_level');
    const studentSearch = document.getElementById('studentSearch');

    const studentOptions = Array.from(
        document.querySelectorAll('[data-student-option]')
    );

    const selectedCount = document.getElementById('selectedStudentCount');
    const eligibleCount = document.getElementById('eligibleStudentCount');
    const visibleCount = document.getElementById('visibleStudentCount');

    const selectedStudentsList = document.getElementById('selectedStudentsList');
    const selectedStudentsLabel = document.getElementById('selectedStudentsLabel');

    const noMatchingStudents = document.getElementById('noMatchingStudents');
    const clearSearchButton = document.getElementById('clearStudentSearch');

    const selectAllButton = document.getElementById('selectAllStudents');
    const clearAllButton = document.getElementById('clearAllStudents');

    const normalize = value => String(value ?? '').trim().toLowerCase();

    function isCourseMatch(option) {
        const selectedCourse = normalize(courseSelect?.value);

        return !selectedCourse ||
            normalize(option.dataset.course) === selectedCourse;
    }

    function isYearMatch(option) {
        const selectedYear = normalize(yearSelect?.value);

        return !selectedYear ||
            normalize(option.dataset.year) === selectedYear;
    }

    function isEligible(option) {
        return isCourseMatch(option) && isYearMatch(option);
    }

    function updateStudentSelection() {
        const selected = studentOptions.filter(option => {
            return option.querySelector('.student-checkbox').checked;
        });

        const eligible = studentOptions.filter(isEligible);
        const searchTerm = normalize(studentSearch?.value);

        let visible = 0;

        studentOptions.forEach(option => {
            const checkbox = option.querySelector('.student-checkbox');

            const matchesSearch =
                !searchTerm ||
                normalize(option.dataset.studentName).includes(searchTerm) ||
                normalize(option.dataset.studentNumber).includes(searchTerm);

            const matchesFilters = isEligible(option);

            /*
             * Keep selected students visible even if the schedule filters
             * are changed, so an existing selection is not silently lost.
             */
            const shouldShow = checkbox.checked ||
                (matchesFilters && matchesSearch);

            option.classList.toggle('hidden', !shouldShow);
            option.classList.toggle('selected', checkbox.checked);

            if (!option.classList.contains('hidden') && matchesFilters && matchesSearch) {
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
                    const name = option.querySelector('.student-option-name')?.textContent.trim()
                        || 'Student';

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
            const anyVisible = studentOptions.some(option => !option.classList.contains('hidden'));
            noMatchingStudents.classList.toggle('d-none', anyVisible || studentOptions.length === 0);
        }

        if (clearSearchButton) {
            clearSearchButton.style.display = studentSearch?.value ? 'block' : 'none';
        }
    }

    courseSelect?.addEventListener('change', updateStudentSelection);
    yearSelect?.addEventListener('change', updateStudentSelection);
    studentSearch?.addEventListener('input', updateStudentSelection);

    studentOptions.forEach(option => {
        const checkbox = option.querySelector('.student-checkbox');
        checkbox?.addEventListener('change', updateStudentSelection);
    });

    selectAllButton?.addEventListener('click', function () {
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
                const checkbox = option.querySelector('.student-checkbox');
                if (checkbox) {
                    checkbox.checked = true;
                }
            }
        });

        updateStudentSelection();
    });

    clearAllButton?.addEventListener('click', function () {
        studentOptions.forEach(option => {
            const checkbox = option.querySelector('.student-checkbox');
            if (checkbox) {
                checkbox.checked = false;
            }
        });

        updateStudentSelection();
    });

    clearSearchButton?.addEventListener('click', function () {
        if (studentSearch) {
            studentSearch.value = '';
            studentSearch.focus();
        }

        updateStudentSelection();
    });

    updateStudentSelection();

    /*
    |--------------------------------------------------------------------------
    | SCHOOL DAYS SELECTION
    |--------------------------------------------------------------------------
    */

    const dayCheckboxes = document.querySelectorAll('.school-day-checkbox');
    const selectedDaysLabel = document.getElementById('selectedDaysLabel');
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

    updateSelectedDays();

    /*
    |--------------------------------------------------------------------------
    | VALIDATE BEFORE SUBMITTING
    |--------------------------------------------------------------------------
    */

    const studentAssignmentPanel = document.querySelector('.student-assignment-panel');
    const scheduleForm = studentAssignmentPanel?.closest('form');

    scheduleForm?.addEventListener('submit', function (event) {
        const selected = studentOptions.filter(option => {
            return option.querySelector('.student-checkbox').checked;
        });

        if (selected.length === 0) {
            event.preventDefault();

            alert('Please select at least one student for this schedule.');

            studentSearch?.focus();

            studentAssignmentPanel?.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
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

});
</script>
@endpush
