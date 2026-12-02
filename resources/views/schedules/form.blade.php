
@extends('layouts.app')

@section('title', $isEdit ? 'Edit Schedule' : 'Add Schedule')
@section('page-heading', $isEdit ? 'Edit Schedule' : 'Add Schedule')

@section('content')

@php
    $editing = $isEdit;

    $selectedDays = old(
        'school_days',
        $schedule->school_days ?? []
    );

    $selectedDays = array_map('strval', $selectedDays);

    $currentAcademicYear = old(
        'academic_year',
        $schedule->academic_year
    );

    $currentSemester = old(
        'semester',
        $schedule->semester
    );

    $currentCourse = old('course', $schedule->course);
    $currentYear = old('year_level', $schedule->year_level);
    $currentSection = old('section', $schedule->section);

    $currentStatus = (string) old(
        'is_active',
        $schedule->exists ? (int) $schedule->is_active : 1
    );

    $scheduleNames = [
        'Morning',
        'Afternoon',
        'Whole Day',
        'Custom Class Time',
    ];

    $formatTime = function ($value) {
        return $value
            ? \Carbon\Carbon::parse($value)->format('H:i')
            : '';
    };
@endphp

<style>
    .schedule-form-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .schedule-form-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .schedule-form-hero::after {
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

    .schedule-form-hero-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.13);
        font-size: 27px;
        flex-shrink: 0;
    }

    .schedule-form-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        margin: 0;
    }

    .schedule-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .schedule-form-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .schedule-form-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .schedule-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .schedule-section-icon.orange {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .schedule-section-icon.green {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .schedule-section-icon.gray {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .schedule-form-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .schedule-form-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .schedule-form-card-body {
        padding: 24px;
    }

    .schedule-form-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #555;
    }

    .schedule-form-page .form-control,
    .schedule-form-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .schedule-form-page .form-select:focus,
    .schedule-form-page .form-control:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .schedule-hint {
        color: #888;
        font-size: 12px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .schedule-day-option {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px;
        border: 1px solid #dedede;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        height: 100%;
        transition: .2s ease;
    }

    .schedule-day-option:has(input:checked) {
        border-color: #e87924;
        background: rgba(232,121,36,.06);
    }

    .schedule-day-option input {
        accent-color: #e87924;
    }

    .schedule-form-page .form-check-input:checked {
        background-color: #e87924;
        border-color: #e87924;
    }

    .schedule-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eee;
        background: #fff;
    }

    .schedule-form-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .schedule-btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .schedule-btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .schedule-btn-submit:hover {
        color: #fff;
        background: #d96b18;
    }

    @media(max-width:767px) {
        .schedule-form-hero {
            padding: 21px;
        }

        .schedule-form-card-body {
            padding: 18px;
        }

        .schedule-form-card-header {
            padding: 16px 18px;
        }

        .schedule-form-actions {
            padding: 16px 18px;
        }

        .schedule-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }

    @media(max-width:400px) {
        .schedule-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .schedule-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="schedule-form-page">

    {{-- HEADER --}}
    <div class="schedule-form-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">

            <div class="schedule-form-hero-icon">
                <i class="bi bi-calendar-week"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit Schedule' : 'Create Class Schedule' }}
                </h3>

                <p class="schedule-form-hero-description">
                    Configure class hours, attendance rules, and school days.
                </p>
            </div>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">

        <div class="schedule-breadcrumb">
            <a href="{{ route('schedules.index') }}" class="text-decoration-none">
                Schedules
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit Schedule' : 'New Schedule' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-shield-check me-1"></i>
            Administrator
        </span>

    </div>

    {{-- VALIDATION ERRORS --}}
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

    <form
        method="POST"
        action="{{ $editing
            ? route('schedules.update', $schedule)
            : route('schedules.store') }}"
    >

        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- SECTION 1: SCHEDULE INFORMATION --}}
        <div class="schedule-form-card">

            <div class="schedule-form-card-header">

                <div class="schedule-section-icon orange">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <h6 class="schedule-form-card-title">Schedule Information</h6>
                    <p class="schedule-form-card-subtitle">
                        Select the class schedule and student group.
                    </p>
                </div>

            </div>

            <div class="schedule-form-card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Schedule Type <span class="text-danger">*</span>
                        </label>

                        <select name="name" class="form-select" required>
                            <option value="">Select schedule type</option>

                            @foreach($scheduleNames as $name)
                                <option value="{{ $name }}"
                                    @selected(old('name', $schedule->name) === $name)>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Course</label>

                        <select name="course" class="form-select">
                            <option value="">All Courses</option>

                            @foreach($courses as $course)
                                <option value="{{ $course }}"
                                    @selected($currentCourse === $course)>
                                    {{ $course }}
                                </option>
                            @endforeach
                        </select>

                        <div class="schedule-hint">
                            Leave as All Courses if this schedule applies to every course.
                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Year Level</label>

                        <select name="year_level" class="form-select">
                            <option value="">All Year Levels</option>

                            @foreach($yearLevels as $yearLevel)
                                <option value="{{ $yearLevel }}"
                                    @selected($currentYear === $yearLevel)>
                                    {{ $yearLevel }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Section</label>

                        <select name="section" class="form-select">
                            <option value="">All Sections</option>

                            @foreach($sections as $section)
                                <option value="{{ $section }}"
                                    @selected($currentSection === $section)>
                                    {{ $section }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Academic Year</label>

                        <select name="academic_year" class="form-select">
                            <option value="">Select academic year</option>

                            @foreach($academicYears as $year)
                                <option value="{{ $year }}"
                                    @selected($currentAcademicYear === $year)>
                                    {{ $year }}
                                </option>
                            @endforeach

                            @if($currentAcademicYear && !in_array($currentAcademicYear, $academicYears))
                                <option value="{{ $currentAcademicYear }}" selected>
                                    {{ $currentAcademicYear }}
                                </option>
                            @endif
                        </select>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Semester</label>

                        <select name="semester" class="form-select">

                            <option value="">Select semester</option>

                            <option value="1st Semester"
                                @selected($currentSemester === '1st Semester')>
                                1st Semester
                            </option>

                            <option value="2nd Semester"
                                @selected($currentSemester === '2nd Semester')>
                                2nd Semester
                            </option>

                            <option value="Summer"
                                @selected($currentSemester === 'Summer')>
                                Summer
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>

        {{-- SECTION 2: CLASS TIME --}}
        <div class="schedule-form-card">

            <div class="schedule-form-card-header">

                <div class="schedule-section-icon green">
                    <i class="bi bi-clock"></i>
                </div>

                <div>
                    <h6 class="schedule-form-card-title">Class Time Configuration</h6>
                    <p class="schedule-form-card-subtitle">
                        Set the school start, attendance window, and dismissal time.
                    </p>
                </div>

            </div>

            <div class="schedule-form-card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            School Start Time <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            id="school_start_time"
                            name="school_start_time"
                            class="form-control"
                            value="{{ old('school_start_time', $formatTime($schedule->school_start_time)) }}"
                            required
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Attendance Start Time <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            id="attendance_start_time"
                            name="attendance_start_time"
                            class="form-control"
                            value="{{ old('attendance_start_time', $formatTime($schedule->attendance_start_time)) }}"
                            required
                        >

                        <div class="schedule-hint">
                            Automatically copies the School Start Time. You can still edit it manually.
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
                            value="{{ old('late_threshold', $formatTime($schedule->late_threshold)) }}"
                            required
                        >

                        <div class="schedule-hint">
                            Attendance after this time can be marked late.
                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Attendance Cutoff <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            name="attendance_cutoff"
                            class="form-control"
                            value="{{ old('attendance_cutoff', $formatTime($schedule->attendance_cutoff)) }}"
                            required
                        >

                        <div class="schedule-hint">
                            Last accepted time for attendance time-in.
                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Time Out / Dismissal Time <span class="text-danger">*</span>
                        </label>

                        <input
                            type="time"
                            name="time_out_time"
                            class="form-control"
                            value="{{ old('time_out_time', $formatTime($schedule->time_out_time)) }}"
                            required
                        >

                    </div>

                </div>

                <div class="alert alert-info border-0 rounded-3 mt-4 mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Make sure the attendance start, late threshold, cutoff, and dismissal
                    times follow your school's attendance policy.
                </div>

            </div>

        </div>

        {{-- SECTION 3: SCHOOL DAYS --}}
        <div class="schedule-form-card">

            <div class="schedule-form-card-header">

                <div class="schedule-section-icon orange">
                    <i class="bi bi-calendar3"></i>
                </div>

                <div>
                    <h6 class="schedule-form-card-title">School Days</h6>
                    <p class="schedule-form-card-subtitle">
                        Select the days when this schedule applies.
                    </p>
                </div>

            </div>

            <div class="schedule-form-card-body">

                <label class="form-label mb-3">
                    Select School Days <span class="text-danger">*</span>
                </label>

                <div class="row g-3">

                    @foreach($days as $day)

                        <div class="col-6 col-md-3">

                            <label class="schedule-day-option">

                                <input
                                    type="checkbox"
                                    name="school_days[]"
                                    value="{{ $day }}"
                                    @checked(in_array($day, $selectedDays, true))
                                >

                                <span>{{ $day }}</span>

                            </label>

                        </div>

                    @endforeach

                </div>

                <div class="schedule-hint">
                    Select at least one school day.
                </div>

            </div>

        </div>

        {{-- SECTION 4: STATUS --}}
        <div class="schedule-form-card">

            <div class="schedule-form-card-header">

                <div class="schedule-section-icon gray">
                    <i class="bi bi-toggle-on"></i>
                </div>

                <div>
                    <h6 class="schedule-form-card-title">Schedule Status</h6>
                    <p class="schedule-form-card-subtitle">
                        Choose whether this schedule should be active.
                    </p>
                </div>

            </div>

            <div class="schedule-form-card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select name="is_active" class="form-select" required>

                            <option value="1" @selected($currentStatus === '1')>
                                Active
                            </option>

                            <option value="0" @selected($currentStatus === '0')>
                                Inactive
                            </option>

                        </select>

                        <div class="schedule-hint">
                            Activating this schedule will automatically deactivate
                            the previously active schedule.
                        </div>

                    </div>

                </div>

            </div>

            <div class="schedule-form-actions">

                <a href="{{ route('schedules.index') }}"
                   class="btn schedule-btn-cancel">
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn schedule-btn-submit">

                    <i class="bi bi-check-circle"></i>

                    {{ $editing ? 'Save Changes' : 'Create Schedule' }}

                </button>

            </div>

        </div>

    </form>

</div>

@endsection

{{-- AUTOMATIC SCHOOL START TIME TO ATTENDANCE START TIME --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const schoolStart = document.getElementById('school_start_time');
    const attendanceStart = document.getElementById('attendance_start_time');

    if (!schoolStart || !attendanceStart) {
        return;
    }

    function copySchoolStartTime() {
        if (schoolStart.value !== '') {
            attendanceStart.value = schoolStart.value;

            attendanceStart.dispatchEvent(
                new Event('change', { bubbles: true })
            );
        }
    }

    schoolStart.addEventListener('change', copySchoolStartTime);
    schoolStart.addEventListener('input', copySchoolStartTime);

});
</script>
@endpush
