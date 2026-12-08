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

    /*
     * IMPORTANT:
     * The controller uses student_ids, so the form must use
     * student_ids consistently.
     */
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

    $formatTime = function ($value, $default) {
        return empty($value) ? $default : substr((string) $value, 0, 5);
    };
@endphp

<div class="schedule-page">

    {{-- VALIDATION --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4">
            <strong>
                <i class="bi bi-exclamation-circle me-2"></i>
                Please correct the following:
            </strong>

            <ul class="mb-0 mt-2 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CLASS INFORMATION --}}
    <div class="schedule-card">

        <div class="schedule-card-header">
            <div class="schedule-icon orange">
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

                {{-- SCHEDULE NAME --}}
                <div class="col-md-6">
                    <label class="form-label">Schedule Name *</label>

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

                {{-- COURSE --}}
                <div class="col-md-6">
                    <label class="form-label">Course *</label>

                    <select name="course" id="schedule_course" class="form-select" required>
                        <option value="">Select course</option>

                        @forelse($courseOptions as $course)
                            <option
                                value="{{ $course }}"
                                @selected((string) $selectedCourse === (string) $course)
                            >
                                {{ $course }}
                            </option>
                        @empty
                            <option value="" disabled>
                                No courses found. Register a student first.
                            </option>
                        @endforelse
                    </select>
                </div>

                {{-- YEAR LEVEL --}}
                <div class="col-md-6">
                    <label class="form-label">Year Level *</label>

                    <select name="year_level" id="schedule_year_level" class="form-select" required>
                        <option value="">Select year level</option>

                        @forelse($yearLevelOptions as $year)
                            <option
                                value="{{ $year }}"
                                @selected((string) $selectedYear === (string) $year)
                            >
                                {{ $year }}
                            </option>
                        @empty
                            <option value="" disabled>
                                No year levels found. Register a student first.
                            </option>
                        @endforelse
                    </select>

                    @if($yearLevelOptions->isEmpty())
                        <div class="schedule-hint text-danger">
                            No year levels are available in the registered student records.
                        </div>
                    @endif
                </div>

                {{-- CLASSROOM --}}
                <div class="col-md-6">
                    <label class="form-label">Classroom *</label>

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
                </div>

                {{-- CLASS END MONTH --}}
                <div class="col-md-6">
                    <label class="form-label">Class End Month *</label>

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
                                        Assign multiple students to this class schedule.
                                    </p>
                                </div>
                            </div>

                            <span class="student-selected-counter">
                                <span id="selectedStudentCount">{{ count($selectedStudentIds) }}</span>
                                selected
                            </span>
                        </div>

                        <div class="student-assignment-info">
                            <i class="bi bi-info-circle-fill"></i>

                            <span>
                                Students are filtered according to the selected course and year level.
                                You can assign multiple students to the same classroom and schedule.
                            </span>
                        </div>

                        {{-- SEARCH AND ACTIONS --}}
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

                        {{-- FILTER INFORMATION --}}
                        <div class="student-filter-summary">
                            <div>
                                <span class="student-filter-label">Showing eligible students</span>
                                <strong id="eligibleStudentCount">0</strong>
                            </div>

                            <div>
                                <span class="student-filter-label">Matching search</span>
                                <strong id="visibleStudentCount">0</strong>
                            </div>
                        </div>

                        {{-- STUDENT LIST --}}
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

                                    $studentNumber = $student->student_number
                                        ?? $student->student_id
                                        ?? '';

                                    $studentCourse = trim((string) ($student->course ?? ''));
                                    $studentYear = trim((string) ($student->year_level ?? ''));

                                    $studentInitials = collect(explode(' ', $studentName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                        ->implode('');
                                @endphp

                                <label
                                    class="student-option"
                                    data-student-option
                                    data-student-name="{{ strtolower($studentName) }}"
                                    data-student-number="{{ strtolower((string) $studentNumber) }}"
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
                                        <i class="bi bi-check"></i>
                                    </span>

                                    <span class="student-avatar">
                                        {{ $studentInitials !== '' ? $studentInitials : 'ST' }}
                                    </span>

                                    <span class="student-option-details">
                                        <strong class="student-option-name">
                                            {{ $studentName ?: 'Unnamed Student' }}
                                        </strong>

                                        <span class="student-option-meta">
                                            {{ $studentNumber ?: 'No student number' }}
                                        </span>

                                        <span class="student-option-course">
                                            {{ $studentCourse ?: 'No course assigned' }}
                                            <span class="mx-1">•</span>
                                            {{ $studentYear ?: 'No year level' }}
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

                        {{-- SELECTED STUDENTS --}}
                        <div class="selected-students-section">
                            <div class="selected-students-heading">
                                <strong>
                                    <i class="bi bi-person-check me-1"></i>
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

                        <div class="schedule-hint mt-3">
                            <i class="bi bi-shield-check me-1"></i>
                            Only the students checked above will be assigned to this schedule and included in its attendance roster.
                        </div>

                        @error('student_ids')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        @error('student_ids.*')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- TIME CONFIGURATION --}}
    <div class="schedule-card">

        <div class="schedule-card-header">
            <div class="schedule-icon green">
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
                    <label class="form-label">School Start *</label>

                    <input
                        type="time"
                        name="school_start_time"
                        id="school_start_time"
                        class="form-control"
                        value="{{ old('school_start_time', $formatTime($schedule->school_start_time ?? null, '07:00')) }}"
                        required
                    >

                    <div class="schedule-hint">
                        Official class starting time.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Attendance Start *</label>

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
                    <label class="form-label">Late Threshold *</label>

                    <input
                        type="time"
                        name="late_threshold"
                        class="form-control"
                        value="{{ old('late_threshold', $formatTime($schedule->late_threshold ?? null, '07:30')) }}"
                        required
                    >

                    <div class="schedule-hint">
                        Scans after this time are marked late.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Attendance Cutoff *</label>

                    <input
                        type="time"
                        name="attendance_cutoff"
                        class="form-control"
                        value="{{ old('attendance_cutoff', $formatTime($schedule->attendance_cutoff ?? null, '08:00')) }}"
                        required
                    >

                    <div class="schedule-hint">
                        Latest permitted time-in.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Time Out *</label>

                    <input
                        type="time"
                        name="time_out_time"
                        class="form-control"
                        value="{{ old('time_out_time', $formatTime($schedule->time_out_time ?? null, '16:30')) }}"
                        required
                    >

                    <div class="schedule-hint">
                        Scheduled end of the class day.
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- SCHOOL DAYS --}}
    <div class="schedule-card">

        <div class="schedule-card-header">
            <div class="schedule-icon orange">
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

                    <button
                        type="button"
                        id="clearDays"
                        class="school-days-clear"
                    >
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

                            <span class="school-day-name">
                                {{ $day }}
                            </span>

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

    {{-- STATUS --}}
    <div class="schedule-card">

        <div class="schedule-card-header">
            <div class="schedule-icon gray">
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
                    <strong class="d-block">Active Schedule</strong>
                    <small class="text-muted">
                        Only active schedules can be selected for attendance monitoring.
                    </small>
                </span>

            </label>

        </div>
    </div>

</div>

<style>
    .schedule-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    .schedule-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: visible;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .schedule-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .schedule-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .schedule-icon.orange {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .schedule-icon.green {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .schedule-icon.gray {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .schedule-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .schedule-card-subtitle {
        font-size: 13px;
        color: var(--bs-secondary-color);
        margin: 0;
    }

    .schedule-card-body {
        padding: 24px;
    }

    .schedule-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: var(--bs-secondary-color);
    }

    .schedule-page .form-control,
    .schedule-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .schedule-page .form-control:focus,
    .schedule-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .schedule-hint {
        color: var(--bs-secondary-color);
        font-size: 12px;
        margin-top: 6px;
        line-height: 1.5;
    }

    /* STUDENT ASSIGNMENT */

    .student-assignment-panel {
        border: 1px solid #e9e9e9;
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
        border-bottom: 1px solid #eee;
    }

    .student-assignment-heading-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-assignment-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff1e5;
        color: #e87924;
        font-size: 19px;
    }

    .student-assignment-title {
        font-size: 14px;
        font-weight: 750;
        margin: 0 0 3px;
    }

    .student-assignment-subtitle {
        font-size: 12px;
        color: #888;
        margin: 0;
    }

    .student-selected-counter {
        background: #fff1e5;
        color: #d96b18;
        border: 1px solid #f4ddca;
        border-radius: 30px;
        padding: 7px 13px;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .student-assignment-info {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 16px 18px 0;
        padding: 12px 14px;
        background: #f7f9fc;
        border: 1px solid #e9edf3;
        border-radius: 10px;
        color: #596579;
        font-size: 12px;
        line-height: 1.5;
    }

    .student-assignment-info i {
        color: #e87924;
        font-size: 15px;
        margin-top: 1px;
    }

    .student-toolbar {
        padding: 16px 18px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .student-search-wrapper {
        position: relative;
        flex: 1;
        min-width: 240px;
    }

    .student-search-wrapper > i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        z-index: 1;
    }

    .student-search {
        padding-left: 38px;
        padding-right: 38px;
        background: var(--bs-body-bg);
    }

    .student-search-clear {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #999;
        font-size: 15px;
        display: none;
    }

    .student-toolbar-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .student-action-btn {
        height: 38px;
        padding: 0 12px;
        border: 1px solid #e6e6e6;
        border-radius: 8px;
        background: var(--bs-body-bg);
        color: #4d596b;
        font-size: 12px;
        font-weight: 650;
        transition: .15s;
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
        padding: 0 19px 12px;
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .student-filter-summary > div {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .student-filter-label {
        color: #999;
        font-size: 11px;
    }

    .student-filter-summary strong {
        color: #344054;
        font-size: 12px;
    }

    .student-list-container {
        max-height: 420px;
        overflow-y: auto;
        padding: 0 18px 15px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .student-option {
        min-width: 0;
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px;
        border: 1px solid #e9e9e9;
        border-radius: 11px;
        cursor: pointer;
        transition: .15s ease;
        background: var(--bs-body-bg);
    }

    .student-option:hover {
        border-color: #efbd98;
        background: #fffaf6;
    }

    .student-option.selected {
        border-color: #e87924;
        background: #fff8f1;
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
        width: 19px;
        height: 19px;
        border: 1.5px solid #c9cdd3;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #fff;
        font-size: 12px;
        background: #fff;
    }

    .student-option.selected .student-option-check {
        border-color: #e87924;
        background: #e87924;
    }

    .student-avatar {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff0e3;
        color: #d96b18;
        font-size: 12px;
        font-weight: 800;
    }

    .student-option-details {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 3px;
        flex: 1;
    }

    .student-option-name {
        font-size: 12px;
        font-weight: 750;
        color: #303b4c;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .student-option-meta {
        color: #777;
        font-size: 11px;
    }

    .student-option-course {
        color: #999;
        font-size: 10px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .student-option-selected {
        display: none;
        color: #198754;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .student-option.selected .student-option-selected {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .student-empty-state {
        grid-column: 1 / -1;
        min-height: 160px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        color: #999;
        text-align: center;
        padding: 25px;
    }

    .student-empty-state > i {
        font-size: 30px;
        color: #c4c4c4;
    }

    .student-empty-state strong {
        color: #4c5666;
        font-size: 13px;
    }

    .student-empty-state span {
        font-size: 12px;
    }

    .selected-students-section {
        border-top: 1px solid #eee;
        padding: 15px 18px 18px;
        background: #fcfcfc;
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
        font-size: 12px;
        color: #344054;
    }

    .selected-students-heading span {
        color: #999;
        font-size: 11px;
    }

    .selected-students-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .selected-student-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 100%;
        padding: 6px 10px;
        background: #fff1e5;
        border: 1px solid #f2dcc9;
        border-radius: 30px;
        color: #a95413;
        font-size: 11px;
        font-weight: 650;
    }

    .selected-student-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .selected-empty {
        color: #aaa;
        font-size: 12px;
    }

    /* SCHOOL DAYS */

    .school-days-container {
        border: 1px solid #e9e9e9;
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
        font-size: 13px;
        font-weight: 750;
    }

    .school-days-clear {
        border: 0;
        background: transparent;
        color: #e87924;
        font-size: 12px;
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
        min-height: 48px;
        padding: 11px 13px;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        background: var(--bs-body-bg);
        cursor: pointer;
        transition: .18s ease;
    }

    .school-day-option:hover {
        border-color: #e87924;
        background: rgba(232,121,36,.04);
    }

    .school-day-option input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .school-day-check {
        width: 19px;
        height: 19px;
        border: 1.5px solid #c9cdd3;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff;
        color: #fff;
        font-size: 12px;
    }

    .school-day-check i {
        display: none;
    }

    .school-day-name {
        font-size: 12px;
        font-weight: 650;
        color: var(--bs-body-color);
    }

    .school-day-option:has(input:checked) {
        border-color: #e87924;
        background: rgba(232,121,36,.08);
    }

    .school-day-option input:checked + .school-day-check {
        background: #e87924;
        border-color: #e87924;
    }

    .school-day-option input:checked + .school-day-check i {
        display: block;
    }

    .school-day-option input:checked ~ .school-day-name {
        color: #d96b18;
    }

    .school-day-option:focus-within {
        outline: 3px solid rgba(232,121,36,.15);
    }

    .school-days-summary {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 15px;
        padding: 11px 13px;
        border-radius: 9px;
        background: #fff7ef;
        color: #b75b18;
        font-size: 12px;
        line-height: 1.5;
    }

    .school-days-summary i {
        margin-top: 1px;
    }

    /* SCHEDULE STATUS */

    .schedule-status-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
    }

    .schedule-status-option input[type="checkbox"] {
        margin-top: 4px;
        accent-color: #e87924;
    }

    /* RESPONSIVE */

    @media(max-width: 767px) {
        .schedule-card-body {
            padding: 18px;
        }

        .schedule-card-header {
            padding: 16px 18px;
        }

        .student-list-container {
            grid-template-columns: 1fr;
            padding-left: 12px;
            padding-right: 12px;
        }

        .student-toolbar {
            padding-left: 12px;
            padding-right: 12px;
        }

        .student-assignment-info {
            margin-left: 12px;
            margin-right: 12px;
        }

        .student-toolbar-actions {
            width: 100%;
        }

        .student-action-btn {
            flex: 1;
            padding: 0 8px;
        }

        .school-days-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 400px) {
        .school-days-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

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
             * Keep selected students visible even when filters change.
             * Their checkboxes remain selected and will still be submitted.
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

            noMatchingStudents.classList.toggle(
                'd-none',
                anyVisible || studentOptions.length === 0
            );
        }

        if (clearSearchButton) {
            clearSearchButton.style.display = studentSearch?.value ? 'block' : 'none';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER STUDENTS
    |--------------------------------------------------------------------------
    */

    courseSelect?.addEventListener('change', updateStudentSelection);
    yearSelect?.addEventListener('change', updateStudentSelection);
    studentSearch?.addEventListener('input', updateStudentSelection);

    studentOptions.forEach(option => {
        const checkbox = option.querySelector('.student-checkbox');

        checkbox?.addEventListener('change', updateStudentSelection);
    });

    /*
    |--------------------------------------------------------------------------
    | SELECT ALL MATCHING STUDENTS
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | CLEAR ALL SELECTED STUDENTS
    |--------------------------------------------------------------------------
    */

    clearAllButton?.addEventListener('click', function () {
        studentOptions.forEach(option => {
            const checkbox = option.querySelector('.student-checkbox');

            if (checkbox) {
                checkbox.checked = false;
            }
        });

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
