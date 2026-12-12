
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit Student' : 'Add Student')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit Student' : 'Add Student')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    /*
    |--------------------------------------------------------------------------
    | University of Mindanao Degree Program Options
    |--------------------------------------------------------------------------
    |
    | Degree programs are loaded from config/um_programs.php.
    | The selected degree program is stored in students.program.
    | The legacy students.course column is no longer used.
    |
    */

    $programCourses = $programCourses ?? config('um_programs', []);
    $programOptions = $programOptions ?? array_keys($programCourses);

    $selectedProgram = old('program', $student->program ?? '');

    $genderOptions = [
        'Male',
        'Female',
        'Other',
    ];

    $yearOptions = [
        '1st Year',
        '2nd Year',
        '3rd Year',
        '4th Year',
        '5th Year',
        'Graduate',
        'Other',
    ];

    $statusOptions = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'graduated' => 'Graduated',
        'transferred' => 'Transferred',
    ];

    $storedPhone = old('contact_number', $student->contact_number ?? '');
    $phoneDigits = preg_replace('/\D/', '', (string) $storedPhone);

    if (str_starts_with($phoneDigits, '63')) {
        $phoneDigits = substr($phoneDigits, 2);
    } elseif (str_starts_with($phoneDigits, '0')) {
        $phoneDigits = substr($phoneDigits, 1);
    }

    $phoneDigits = substr($phoneDigits, 0, 10);

    $dateOfBirth = old(
        'date_of_birth',
        !empty($student->date_of_birth)
            ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('Y-m-d')
            : ''
    );

    $registrationDate = old(
        'registration_date',
        !empty($student->registration_date)
            ? \Illuminate\Support\Carbon::parse($student->registration_date)->format('Y-m-d')
            : ''
    );
@endphp

<style>
    .student-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    /* PAGE HERO */
    .student-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .student-hero::after {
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

    .student-hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #f4a259;
        font-size: 30px;
        flex-shrink: 0;
    }

    .student-hero h3 {
        font-size: 23px;
        font-weight: 750;
    }

    .student-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
    }

    /* BREADCRUMB */
    .student-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .student-breadcrumb a {
        color: #e87924;
    }

    /* SECTION CARDS */
    .student-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: visible;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .student-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
        border-radius: 16px 16px 0 0;
    }

    .student-section-icon {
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

    .student-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .student-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .student-card-body {
        padding: 24px;
    }

    /* FORM FIELDS */
    .student-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: var(--bs-body-color);
    }

    .student-page .form-control,
    .student-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .student-page textarea.form-control {
        height: auto;
        min-height: 100px;
    }

    .student-page .input-group-text {
        min-height: 42px;
        border-radius: 9px 0 0 9px;
        background: #fafafa;
        font-size: 13px;
        border-color: #dedede;
    }

    .student-page .input-group > .form-control {
        border-radius: 0 9px 9px 0;
    }

    .student-page .form-control:focus,
    .student-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .student-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .student-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    /* SEARCHABLE DEGREE PROGRAM DROPDOWN */
    .program-search-wrapper {
        position: relative;
        width: 100%;
    }

    .program-search-control {
        position: relative;
    }

    .program-search-wrapper .program-search-input {
        padding-right: 42px;
        cursor: text;
    }

    .program-dropdown-toggle {
        position: absolute;
        top: 0;
        right: 0;
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        background: transparent;
        color: #777;
        cursor: pointer;
        z-index: 3;
        border-radius: 0 9px 9px 0;
    }

    .program-dropdown-toggle:hover {
        color: #e87924;
    }

    .program-suggestions {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 1050;
        display: none;
        max-height: 260px;
        overflow-y: auto;
        background: var(--bs-body-bg);
        border: 1px solid #e5e5e5;
        border-radius: 11px;
        box-shadow: 0 8px 25px rgba(0,0,0,.12);
        padding: 5px;
    }

    .program-suggestions.show {
        display: block;
    }

    .program-suggestion {
        display: block;
        width: 100%;
        padding: 11px 13px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: var(--bs-body-color);
        text-align: left;
        font-size: 13px;
        cursor: pointer;
        transition: background .15s ease;
    }

    .program-suggestion:hover,
    .program-suggestion.active {
        background: rgba(232,121,36,.10);
        color: #d96b18;
    }

    .program-no-results {
        padding: 13px;
        color: #888;
        font-size: 12px;
        text-align: center;
    }

    .program-selection-status {
        display: none;
        align-items: center;
        gap: 6px;
        margin-top: 7px;
        font-size: 12px;
        color: #198754;
    }

    .program-selection-status.show {
        display: flex;
    }

    .program-search-input.is-invalid {
        border-color: #dc3545;
    }

    .program-search-input.is-valid {
        border-color: #198754;
    }

    /* PHOTO UPLOAD */
    .student-photo-area {
        border: 1px dashed #dedede;
        border-radius: 12px;
        padding: 16px;
        background: #fafafa;
    }

    .student-photo-preview,
    .student-photo-placeholder {
        width: 105px;
        height: 105px;
        border-radius: 13px;
    }

    .student-photo-preview {
        object-fit: cover;
        border: 1px solid #dedede;
        background: #fff;
    }

    .student-photo-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eeeeee;
        color: #999;
        font-size: 35px;
    }

    .student-photo-area .form-control {
        background: #fff;
    }

    /* INFORMATION NOTICE */
    .student-page .alert {
        font-size: 13px;
    }

    .student-page .alert ul {
        line-height: 1.7;
    }

    /* FORM ACTIONS */
    .student-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: var(--bs-body-bg);
        border-radius: 0 0 16px 16px;
    }

    .student-form-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s ease;
    }

    .student-page .btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .student-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
    }

    .student-page .btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .student-page .btn-submit:hover {
        color: #fff;
        background: #d96b18;
        border-color: #d96b18;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .student-hero {
            padding: 21px;
        }

        .student-card-body {
            padding: 18px;
        }

        .student-card-header {
            padding: 16px 18px;
        }

        .student-form-actions {
            padding: 16px 18px;
        }

        .student-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }

    @media (max-width: 400px) {
        .student-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .student-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="student-page">

    {{-- PAGE HEADER --}}
    <div class="student-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="student-hero-icon">
                <i class="bi bi-mortarboard"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit Student' : 'Register Student' }}
                </h3>

                <p class="student-hero-description">
                    {{ $editing
                        ? 'Update student personal and academic information.'
                        : 'Add a student to the attendance monitoring system.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="student-breadcrumb">
            <a href="{{ route('students.index') }}" class="text-decoration-none">
                Students
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit' : 'New Registration' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-shield-check me-1" style="color:#e87924;"></i>
            Student Records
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
            ? route('students.update', $student)
            : route('students.store') }}"
        enctype="multipart/form-data"
        id="studentForm"
    >

        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- SECTION 1: PERSONAL INFORMATION --}}
        <div class="student-card">

            <div class="student-card-header">
                <div class="student-section-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h6 class="student-card-title">
                        Personal Information
                    </h6>

                    <p class="student-card-subtitle">
                        Enter the student's personal and contact details
                    </p>
                </div>
            </div>

            <div class="student-card-body">

                <div class="row g-4">

                    {{-- STUDENT ID --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            Student ID <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="student_id"
                            class="form-control"
                            placeholder="Enter student ID"
                            value="{{ old('student_id', $student->student_id ?? '') }}"
                            maxlength="50"
                            required
                        >
                    </div>

                    {{-- FIRST NAME --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            First Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="first_name"
                            class="form-control"
                            placeholder="Enter first name"
                            value="{{ old('first_name', $student->first_name ?? '') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    {{-- MIDDLE NAME --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            Middle Name
                        </label>

                        <input
                            type="text"
                            name="middle_name"
                            class="form-control"
                            placeholder="Enter middle name"
                            value="{{ old('middle_name', $student->middle_name ?? '') }}"
                            maxlength="100"
                        >
                    </div>

                    {{-- LAST NAME --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            Last Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="last_name"
                            class="form-control"
                            placeholder="Enter last name"
                            value="{{ old('last_name', $student->last_name ?? '') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    {{-- GENDER --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            Gender
                        </label>

                        <select name="gender" class="form-select">
                            <option value="">Select gender</option>

                            @foreach($genderOptions as $gender)
                                <option
                                    value="{{ $gender }}"
                                    @selected(old('gender', $student->gender ?? '') === $gender)
                                >
                                    {{ $gender }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- DATE OF BIRTH --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            name="date_of_birth"
                            class="form-control"
                            max="{{ now()->format('Y-m-d') }}"
                            value="{{ $dateOfBirth }}"
                        >
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="example@email.com"
                            value="{{ old('email', $student->email ?? '') }}"
                            maxlength="255"
                        >
                    </div>

                    {{-- CONTACT NUMBER --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Contact Number
                        </label>

                        <div class="input-group">
                            <span class="input-group-text fw-bold">
                                +63
                            </span>

                            <input
                                type="tel"
                                id="contact_number"
                                name="contact_number"
                                class="form-control"
                                placeholder="9XXXXXXXXX"
                                value="{{ $phoneDigits }}"
                                inputmode="numeric"
                                pattern="9[0-9]{9}"
                                minlength="10"
                                maxlength="10"
                                title="Enter a valid Philippine mobile number beginning with 9, followed by 9 digits."
                            >
                        </div>

                        <div class="student-hint">
                            <i class="bi bi-info-circle me-1"></i>
                            Enter 10 digits after +63. Example: +63 9171234567.
                        </div>
                    </div>

                    {{-- STUDENT PHOTO --}}
                    <div class="col-12">
                        <label class="form-label">
                            Student Photo
                        </label>

                        <div class="student-photo-area">
                            <div class="row align-items-center g-3">

                                <div class="col-auto">
                                    @if(!empty($student->photo_path))
                                        <img
                                            id="photo_preview"
                                            src="{{ asset('storage/' . $student->photo_path) }}"
                                            alt="Current student photo"
                                            class="student-photo-preview"
                                        >
                                    @else
                                        <div
                                            id="photo_placeholder"
                                            class="student-photo-placeholder"
                                        >
                                            <i class="bi bi-person"></i>
                                        </div>

                                        <img
                                            id="photo_preview"
                                            src=""
                                            alt="Student photo preview"
                                            class="student-photo-preview d-none"
                                        >
                                    @endif
                                </div>

                                <div class="col">
                                    <input
                                        type="file"
                                        name="photo"
                                        id="student_photo"
                                        class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp"
                                    >

                                    <div class="student-hint">
                                        Accepted formats: JPG, JPEG, PNG, WEBP.
                                        Maximum file size: 2 MB.
                                    </div>

                                    <div class="student-hint mt-2">
                                        <i class="bi bi-camera me-1"></i>
                                        Upload a clear student identification photo.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 2: ENROLLMENT INFORMATION --}}
        <div class="student-card">

            <div class="student-card-header">
                <div class="student-section-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <div>
                    <h6 class="student-card-title">
                        Enrollment Information
                    </h6>

                    <p class="student-card-subtitle">
                        Degree program and current enrollment details
                    </p>
                </div>
            </div>

            <div class="student-card-body">

                <div class="row g-4">

                    {{-- SEARCHABLE DEGREE PROGRAM DROPDOWN --}}
                    <div class="col-md-6">

                        <label for="student_program_search" class="form-label">
                            Degree Program <span class="text-danger">*</span>
                        </label>

                        <div class="program-search-wrapper">

                            <div class="program-search-control">

                                <input
                                    type="text"
                                    id="student_program_search"
                                    class="form-control program-search-input"
                                    placeholder="Select or type to search..."
                                    value="{{ $selectedProgram }}"
                                    autocomplete="off"
                                    aria-autocomplete="list"
                                    aria-controls="student_program_suggestions"
                                    aria-expanded="false"
                                    aria-haspopup="listbox"
                                    required
                                >

                                <button
                                    type="button"
                                    class="program-dropdown-toggle"
                                    id="program_dropdown_toggle"
                                    aria-label="Show degree program options"
                                    tabindex="-1"
                                >
                                    <i class="bi bi-chevron-down"></i>
                                </button>

                            </div>

                            {{-- ACTUAL DATABASE FIELD --}}
                            <input
                                type="hidden"
                                name="program"
                                id="student_program"
                                value="{{ $selectedProgram }}"
                            >

                            <div
                                class="program-suggestions"
                                id="student_program_suggestions"
                                role="listbox"
                            ></div>

                        </div>

                        <div class="program-selection-status" id="program_selection_status">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Degree Program selected</span>
                        </div>

                        <div class="student-hint">
                            <i class="bi bi-search me-1"></i>
                            Select the student's degree program from the available University of Mindanao programs.
                        </div>

                        @error('program')
                            <div class="text-danger mt-1" style="font-size:12px;">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- YEAR LEVEL --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Year Level
                        </label>

                        <select name="year_level" class="form-select">
                            <option value="">Select year</option>

                            @foreach($yearOptions as $year)
                                <option
                                    value="{{ $year }}"
                                    @selected(old('year_level', $student->year_level ?? '') === $year)
                                >
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ENROLLMENT STATUS --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Enrollment Status <span class="text-danger">*</span>
                        </label>

                        <select
                            name="enrollment_status"
                            class="form-select"
                            required
                        >
                            @foreach($statusOptions as $value => $label)
                                <option
                                    value="{{ $value }}"
                                    @selected(old('enrollment_status', $student->enrollment_status ?: 'active') === $value)
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <div class="student-hint">
                            <i class="bi bi-info-circle me-1"></i>
                            Only active students should normally be eligible for attendance scanning.
                        </div>
                    </div>

                    {{-- REGISTRATION DATE --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Registration Date
                        </label>

                        <input
                            type="date"
                            name="registration_date"
                            class="form-control"
                            max="{{ now()->format('Y-m-d') }}"
                            value="{{ $registrationDate }}"
                        >
                    </div>

                </div>

                {{-- CLASSROOM ASSIGNMENT INFORMATION --}}
                <div class="alert alert-info border-0 rounded-3 mt-4 mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>

                    <strong>Classroom Assignment:</strong>

                    The student's degree program and year level are recorded here.
                    Classroom, subject, and section assignments are managed through Schedule Management.
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="student-form-actions">

                <a
                    href="{{ route('students.index') }}"
                    class="btn btn-cancel"
                >
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle"></i>
                    {{ $editing ? 'Save Changes' : 'Register Student' }}
                </button>

            </div>

        </div>

    </form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Searchable Dropdown - Degree Program
    |--------------------------------------------------------------------------
    */

    const programOptions = @json(array_values($programOptions));

    const programSearch = document.getElementById('student_program_search');
    const programHidden = document.getElementById('student_program');
    const programSuggestions = document.getElementById('student_program_suggestions');
    const programStatus = document.getElementById('program_selection_status');
    const dropdownToggle = document.getElementById('program_dropdown_toggle');
    const studentForm = document.getElementById('studentForm');

    let activeSuggestionIndex = -1;
    let filteredPrograms = [];
    let selectedProgram = programHidden ? programHidden.value : '';

    function normalizeText(value) {
        return String(value || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function closeSuggestions() {
        if (!programSuggestions) {
            return;
        }

        programSuggestions.classList.remove('show');

        if (programSearch) {
            programSearch.setAttribute('aria-expanded', 'false');
        }

        activeSuggestionIndex = -1;
    }

    function showSuggestions() {
        if (programSuggestions) {
            programSuggestions.classList.add('show');
            programSearch.setAttribute('aria-expanded', 'true');
        }
    }

    function clearProgramSelection() {
        programHidden.value = '';
        selectedProgram = '';

        programSearch.classList.remove('is-valid');
        programSearch.classList.remove('is-invalid');

        programStatus.classList.remove('show');
    }

    function setProgramSelected(program) {
        programSearch.value = program;
        programHidden.value = program;
        selectedProgram = program;

        programSearch.classList.remove('is-invalid');
        programSearch.classList.add('is-valid');

        programStatus.classList.add('show');

        closeSuggestions();
    }

    function getMatchScore(program, query) {
        const normalizedProgram = normalizeText(program);
        const normalizedQuery = normalizeText(query);

        if (!normalizedQuery) {
            return 1;
        }

        if (normalizedProgram === normalizedQuery) {
            return 1000;
        }

        if (normalizedProgram.startsWith(normalizedQuery)) {
            return 800;
        }

        if (normalizedProgram.includes(normalizedQuery)) {
            return 600;
        }

        const queryWords = normalizedQuery.split(' ').filter(Boolean);
        const programWords = normalizedProgram.split(' ');

        const allWordsMatch = queryWords.every(queryWord =>
            programWords.some(programWord =>
                programWord.startsWith(queryWord)
            )
        );

        return allWordsMatch ? 400 : 0;
    }

    function highlightSuggestion(index) {
        const items = programSuggestions.querySelectorAll('.program-suggestion');

        items.forEach((item, itemIndex) => {
            item.classList.toggle('active', itemIndex === index);

            item.setAttribute(
                'aria-selected',
                itemIndex === index ? 'true' : 'false'
            );
        });

        activeSuggestionIndex = index;

        if (items[index]) {
            items[index].scrollIntoView({
                block: 'nearest'
            });
        }
    }

    function selectSuggestion(program) {
        setProgramSelected(program);
    }

    function renderSuggestions(query) {
        if (!programSuggestions) {
            return;
        }

        const normalizedQuery = normalizeText(query);

        const ranked = programOptions
            .map(program => ({
                program: program,
                score: getMatchScore(program, normalizedQuery)
            }))
            .filter(item => item.score > 0)
            .sort((a, b) => {
                if (b.score !== a.score) {
                    return b.score - a.score;
                }

                return a.program.localeCompare(b.program);
            });

        filteredPrograms = ranked.map(item => item.program);

        programSuggestions.innerHTML = '';
        activeSuggestionIndex = -1;

        if (filteredPrograms.length === 0) {
            const emptyMessage = document.createElement('div');

            emptyMessage.className = 'program-no-results';

            emptyMessage.textContent = normalizedQuery
                ? 'No matching degree program found.'
                : 'No available degree programs.';

            programSuggestions.appendChild(emptyMessage);

            showSuggestions();
            return;
        }

        filteredPrograms.forEach((program, index) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'program-suggestion';
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', 'false');
            button.textContent = program;

            /*
             * Use mousedown so selection occurs before
             * the input loses focus.
             */
            button.addEventListener('mousedown', function (event) {
                event.preventDefault();
                selectSuggestion(program);
            });

            button.addEventListener('mouseenter', function () {
                highlightSuggestion(index);
            });

            programSuggestions.appendChild(button);
        });

        showSuggestions();
    }

    if (programSearch && programHidden && programSuggestions) {

        /*
         * Restore the existing program when editing or
         * when validation redirects back to the form.
         */
        if (programOptions.includes(programHidden.value)) {
            setProgramSelected(programHidden.value);
        } else {
            clearProgramSelection();
        }

        /*
         * Open all options when the input is focused.
         */
        programSearch.addEventListener('focus', function () {
            renderSuggestions(this.value);
        });

        /*
         * Filter the dropdown while typing.
         */
        programSearch.addEventListener('input', function () {
            const typedValue = this.value.trim();

            if (
                normalizeText(typedValue) !==
                normalizeText(selectedProgram)
            ) {
                clearProgramSelection();
            }

            renderSuggestions(typedValue);
        });

        /*
         * Dropdown arrow opens all available options.
         */
        if (dropdownToggle) {
            dropdownToggle.addEventListener('click', function () {
                if (programSuggestions.classList.contains('show')) {
                    closeSuggestions();
                    return;
                }

                programSearch.focus();
                renderSuggestions(programSearch.value);
            });
        }

        /*
         * Keyboard navigation.
         */
        programSearch.addEventListener('keydown', function (event) {
            const items = programSuggestions.querySelectorAll('.program-suggestion');

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (!programSuggestions.classList.contains('show')) {
                    renderSuggestions(this.value);
                    return;
                }

                if (items.length > 0) {
                    const nextIndex = Math.min(
                        activeSuggestionIndex + 1,
                        items.length - 1
                    );

                    highlightSuggestion(nextIndex);
                }
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (items.length > 0) {
                    const previousIndex = Math.max(
                        activeSuggestionIndex - 1,
                        0
                    );

                    highlightSuggestion(previousIndex);
                }
            }

            if (event.key === 'Enter') {
                if (
                    programSuggestions.classList.contains('show') &&
                    activeSuggestionIndex >= 0 &&
                    filteredPrograms[activeSuggestionIndex]
                ) {
                    event.preventDefault();

                    selectSuggestion(
                        filteredPrograms[activeSuggestionIndex]
                    );
                }
            }

            if (event.key === 'Escape') {
                closeSuggestions();
            }
        });

        /*
         * Close dropdown when clicking outside.
         */
        document.addEventListener('click', function (event) {
            if (!event.target.closest('.program-search-wrapper')) {
                closeSuggestions();
            }
        });

        /*
         * Do not allow an unselected or invalid typed value.
         */
        if (studentForm) {
            studentForm.addEventListener('submit', function (event) {
                const selectedValue = programHidden.value;

                const validSelection =
                    selectedValue !== '' &&
                    programOptions.includes(selectedValue) &&
                    programSearch.value === selectedValue;

                if (!validSelection) {
                    event.preventDefault();

                    programHidden.value = '';

                    programSearch.classList.remove('is-valid');
                    programSearch.classList.add('is-invalid');

                    programStatus.classList.remove('show');

                    programSearch.focus();
                    renderSuggestions(programSearch.value);

                    return;
                }
            });
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Student Photo Preview
    |--------------------------------------------------------------------------
    */

    const photoInput = document.getElementById('student_photo');
    const photoPreview = document.getElementById('photo_preview');
    const photoPlaceholder = document.getElementById('photo_placeholder');

    if (photoInput && photoPreview) {

        photoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG, or WEBP image.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('The student photo must not exceed 2 MB.');
                this.value = '';
                return;
            }

            if (photoPreview.dataset.objectUrl) {
                URL.revokeObjectURL(photoPreview.dataset.objectUrl);
            }

            const previewUrl = URL.createObjectURL(file);

            photoPreview.src = previewUrl;
            photoPreview.dataset.objectUrl = previewUrl;

            photoPreview.classList.remove('d-none');

            if (photoPlaceholder) {
                photoPlaceholder.classList.add('d-none');
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Philippine Mobile Number Input
    |--------------------------------------------------------------------------
    */

    const phoneInput = document.getElementById('contact_number');

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    }

});
</script>
@endpush

@endsection
