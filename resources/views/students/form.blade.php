
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit Student' : 'Add Student')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit Student' : 'Add Student')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    $genderOptions = [
        'Male',
        'Female',
        'Other',
    ];

    $courseOptions = [
        'BS Information Technology',
        'BS Computer Science',
        'BS Information Systems',
        'BS Computer Engineering',
        'BS Electrical Engineering',
        'BS Civil Engineering',
        'BS Mechanical Engineering',
        'BS Accountancy',
        'BS Accounting Information System',
        'BS Business Administration',
        'BS Entrepreneurship',
        'BS Hospitality Management',
        'BS Tourism Management',
        'BS Criminology',
        'Bachelor of Elementary Education',
        'Bachelor of Secondary Education',
        'BS Psychology',
        'BS Agriculture',
        'BS Nursing',
        'BS Biology',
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

    $sectionOptions = [
        'A',
        'B',
        'C',
        'D',
        'E',
        'F',
        'Other',
    ];

    $statusOptions = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'graduated' => 'Graduated',
        'transferred' => 'Transferred',
    ];

    $storedPhone = old('contact_number', $student->contact_number);
    $phoneDigits = preg_replace('/\D/', '', (string) $storedPhone);

    if (str_starts_with($phoneDigits, '63')) {
        $phoneDigits = substr($phoneDigits, 2);
    } elseif (str_starts_with($phoneDigits, '0')) {
        $phoneDigits = substr($phoneDigits, 1);
    }

    $phoneDigits = substr($phoneDigits, 0, 10);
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

    .student-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        margin: 0;
    }

    /* BREADCRUMB */
    .student-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    /* FORM CARDS */
    .student-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .student-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .student-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .student-section-icon.orange {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .student-section-icon.green {
        background: rgba(25,135,84,.10);
        color: #198754;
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

    /* FORM CONTROLS */
    .student-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #555;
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

    /* PHOTO */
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

    /* VALIDATION */
    .student-page .alert {
        font-size: 13px;
    }

    .student-page .alert ul {
        line-height: 1.7;
    }

    /* FORM ACTIONS - INSIDE FORM */
    .student-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: #fff;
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
        background: #e87924;
        border: 1px solid #e87924;
        color: #fff;
    }

    .student-page .btn-submit:hover {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
    }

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
            <i class="bi bi-shield-check me-1"></i>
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
    >

        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- PERSONAL INFORMATION --}}
        <div class="student-card">

            <div class="student-card-header">

                <div class="student-section-icon orange">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h6 class="student-card-title">
                        Personal Information
                    </h6>

                    <p class="student-card-subtitle">
                        Student identity and personal contact details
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
                            value="{{ old('student_id', $student->student_id) }}"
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
                            value="{{ old('first_name', $student->first_name) }}"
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
                            value="{{ old('middle_name', $student->middle_name) }}"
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
                            value="{{ old('last_name', $student->last_name) }}"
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
                                    @selected(old('gender', $student->gender) === $gender)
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
                            value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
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
                            value="{{ old('email', $student->email) }}"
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

                                    @if($student->photo_path)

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

        {{-- ENROLLMENT INFORMATION --}}
        <div class="student-card">

            <div class="student-card-header">

                <div class="student-section-icon green">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <div>
                    <h6 class="student-card-title">
                        Enrollment Information
                    </h6>

                    <p class="student-card-subtitle">
                        Academic program and current enrollment details
                    </p>
                </div>

            </div>

            <div class="student-card-body">

                <div class="row g-4">

                    {{-- COURSE --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Course / Program
                        </label>

                        <select name="course" class="form-select">

                            <option value="">
                                Select course or program
                            </option>

                            @foreach($courseOptions as $course)
                                <option
                                    value="{{ $course }}"
                                    @selected(old('course', $student->course) === $course)
                                >
                                    {{ $course }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- YEAR LEVEL --}}
                    <div class="col-md-3">

                        <label class="form-label">
                            Year Level
                        </label>

                        <select name="year_level" class="form-select">

                            <option value="">
                                Select year
                            </option>

                            @foreach($yearOptions as $year)
                                <option
                                    value="{{ $year }}"
                                    @selected(old('year_level', $student->year_level) === $year)
                                >
                                    {{ $year }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- SECTION --}}
                    <div class="col-md-3">

                        <label class="form-label">
                            Section
                        </label>

                        <select name="section" class="form-select">

                            <option value="">
                                Select section
                            </option>

                            @foreach($sectionOptions as $section)
                                <option
                                    value="{{ $section }}"
                                    @selected(old('section', $student->section) === $section)
                                >
                                    {{ $section === 'Other' ? 'Other' : 'Section ' . $section }}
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
                            value="{{ old('registration_date', $student->registration_date?->format('Y-m-d')) }}"
                        >

                    </div>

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

    // Student photo preview.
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

    // Philippine mobile number input.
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
