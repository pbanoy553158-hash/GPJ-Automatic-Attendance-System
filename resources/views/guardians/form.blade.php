
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit Guardian' : 'Add Guardian')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit Guardian' : 'Add Guardian')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    $relationships = [
        'Mother', 'Father', 'Grandmother', 'Grandfather',
        'Aunt', 'Uncle', 'Sibling', 'Legal Guardian', 'Other'
    ];

    $normalizePhone = function ($phone) {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if (str_starts_with($digits, '63')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return substr($digits, 0, 10);
    };

    $guardianExists = isset($guardian) && $guardian->exists;

    $selectedStudents = old(
        'student_ids',
        $guardianExists ? $guardian->students->pluck('id')->all() : []
    );

    $selectedStudents = array_map('strval', (array) $selectedStudents);

    $relationshipValue = old(
        'relationship',
        $guardianExists
            ? data_get($guardian->students->first(), 'pivot.relationship', '')
            : ''
    );

    $guardianFullName = old('full_name', $guardian->full_name ?? '');
    $guardianEmail = old('email', $guardian->email ?? '');
    $guardianContact = old('contact_number', $guardian->contact_number ?? '');
    $guardianSecondaryContact = old('secondary_contact_number', $guardian->secondary_contact_number ?? '');
@endphp

<style>
    .guardian-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    .guardian-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .guardian-hero::after {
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

    .guardian-hero-icon {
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

    .guardian-hero h3 {
        font-size: 23px;
        font-weight: 750;
    }

    .guardian-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
    }

    .guardian-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .guardian-breadcrumb a {
        color: #e87924;
    }

    .guardian-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .guardian-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .guardian-section-icon {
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

    .guardian-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .guardian-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .guardian-card-body {
        padding: 24px;
    }

    .guardian-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: var(--bs-body-color);
    }

    .guardian-page .form-control,
    .guardian-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .guardian-page .input-group-text {
        min-height: 42px;
        border-radius: 9px 0 0 9px;
        background: #fafafa;
        font-size: 13px;
        border-color: #dedede;
    }

    .guardian-page .input-group > .form-control {
        border-radius: 0 9px 9px 0;
    }

    .guardian-page .form-control:focus,
    .guardian-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .guardian-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .guardian-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .guardian-option {
        height: 100%;
        border: 1px solid #dedede;
        border-radius: 12px;
        padding: 15px;
        transition: .2s ease;
        background: var(--bs-body-bg);
    }

    .guardian-option:hover {
        border-color: #e9a16d;
        background: #fffaf5;
    }

    .guardian-option:has(input:checked) {
        border-color: #e87924;
        background: rgba(232,121,36,.06);
    }

    .guardian-option .form-check-input {
        width: 17px;
        height: 17px;
        margin-top: 2px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .guardian-option .form-check-input:checked {
        background-color: #e87924;
        border-color: #e87924;
    }

    /* STUDENT ASSIGNMENT */

    .student-assignment-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .student-assignment-heading {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--bs-body-color);
    }

    .student-assignment-description {
        color: #888;
        font-size: 12px;
        margin: 0;
        line-height: 1.5;
    }

    .student-selected-total {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 30px;
        background: rgba(232,121,36,.09);
        color: #d96b18;
        border: 1px solid rgba(232,121,36,.20);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .student-search-wrap {
        margin-bottom: 18px;
    }

    .student-search-wrap .input-group-text {
        background: #fff;
        color: #929292;
        border-right: 0;
    }

    .student-search-wrap .form-control {
        border-left: 0;
    }

    .student-search-wrap .form-control:focus {
        border-left: 0;
    }

    .student-item {
        display: flex;
    }

    .student-assignment-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        width: 100%;
        min-height: 112px;
        padding: 16px;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        background: var(--bs-body-bg);
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease, transform .2s ease;
        overflow: hidden;
    }

    .student-assignment-card:hover {
        border-color: #e9a16d;
        background: #fffaf5;
        box-shadow: 0 5px 16px rgba(232,121,36,.08);
        transform: translateY(-2px);
    }

    .student-assignment-card:has(.student-checkbox:checked) {
        border-color: #e87924;
        background: rgba(232,121,36,.055);
        box-shadow: 0 0 0 2px rgba(232,121,36,.09);
    }

    .student-profile {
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
    }

    .student-profile img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .student-profile-fallback {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    .student-card-content {
        flex: 1;
        min-width: 0;
        padding-right: 4px;
    }

    .student-card-name {
        display: block;
        color: var(--bs-body-color);
        font-size: 15px;
        font-weight: 750;
        line-height: 1.35;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .student-card-program {
        display: block;
        color: #d9792d;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        margin-bottom: 4px;
    }

    .student-card-year {
        display: block;
        color: #999;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
    }

    .student-card-selection {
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
    }

    .student-assignment-card:has(.student-checkbox:checked) .student-card-selection {
        background: #e87924;
        border-color: #e87924;
        color: #fff;
    }

    .student-checkbox {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .student-selection-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px;
        background: #fffaf5;
        border: 1px solid #f3e2d3;
        border-radius: 13px;
    }

    .student-summary-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(232,121,36,.11);
        color: #e87924;
        font-size: 18px;
        flex-shrink: 0;
    }

    .student-summary-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--bs-body-color);
    }

    .student-summary-description {
        color: #888;
        font-size: 12px;
        margin-top: 3px;
    }

    .student-summary-count {
        color: #d96b18;
        font-size: 20px;
        font-weight: 750;
        white-space: nowrap;
    }

    .student-empty-state {
        text-align: center;
        padding: 42px 20px;
        border: 1px dashed #dedede;
        border-radius: 13px;
        background: #fcfcfc;
    }

    .student-empty-state-icon {
        font-size: 34px;
        color: #e87924;
        margin-bottom: 12px;
    }

    .guardian-page .form-check-input:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .guardian-page .alert {
        font-size: 13px;
    }

    .guardian-page .alert ul {
        line-height: 1.7;
    }

    .guardian-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: #fff;
    }

    .guardian-form-actions .btn {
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

    .guardian-page .btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .guardian-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
    }

    .guardian-page .btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .guardian-page .btn-submit:hover {
        color: #fff;
        background: #d96b18;
        border-color: #d96b18;
    }

    @media (max-width: 767px) {
        .guardian-hero {
            padding: 21px;
        }

        .guardian-card-body {
            padding: 18px;
        }

        .guardian-card-header {
            padding: 16px 18px;
        }

        .guardian-form-actions {
            padding: 16px 18px;
        }

        .guardian-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }

        .student-assignment-card {
            min-height: 100px;
            padding: 13px;
            gap: 12px;
        }

        .student-profile {
            width: 60px;
            height: 60px;
            min-width: 60px;
        }
    }

    @media (max-width: 400px) {
        .guardian-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .guardian-form-actions .btn {
            width: 100%;
        }

        .student-profile {
            width: 54px;
            height: 54px;
            min-width: 54px;
            border-radius: 12px;
        }

        .student-card-name {
            font-size: 14px;
        }

        .student-card-selection {
            width: 25px;
            height: 25px;
        }
    }
</style>

<div class="guardian-page">

    {{-- PAGE HEADER --}}
    <div class="guardian-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="guardian-hero-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit Guardian' : 'Register Guardian' }}
                </h3>

                <p class="guardian-hero-description">
                    {{ $editing
                        ? 'Update guardian information and student connections.'
                        : 'Add a parent or guardian to receive student attendance updates.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="guardian-breadcrumb">
            <a href="{{ route('guardians.index') }}" class="text-decoration-none">
                Guardians
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit' : 'New Registration' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-shield-check me-1" style="color:#e87924;"></i>
            Guardian Records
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
            ? route('guardians.update', $guardian)
            : route('guardians.store') }}"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- SECTION 1: GUARDIAN INFORMATION --}}
        <div class="guardian-card">
            <div class="guardian-card-header">
                <div class="guardian-section-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h6 class="guardian-card-title">Guardian Information</h6>
                    <p class="guardian-card-subtitle">
                        Enter the guardian's personal and contact details
                    </p>
                </div>
            </div>

            <div class="guardian-card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">
                            Full Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            placeholder="Enter complete name"
                            value="{{ $guardianFullName }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="example@email.com"
                            value="{{ $guardianEmail }}"
                            maxlength="255"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Primary Contact Number <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text fw-bold">+63</span>

                            <input
                                type="tel"
                                name="contact_number"
                                id="primaryContact"
                                class="form-control"
                                placeholder="9XXXXXXXXX"
                                value="{{ $normalizePhone($guardianContact) }}"
                                inputmode="numeric"
                                pattern="9[0-9]{9}"
                                minlength="10"
                                maxlength="10"
                                title="Enter a valid Philippine mobile number beginning with 9, followed by 9 digits."
                                required
                            >
                        </div>

                        <div class="guardian-hint">
                            <i class="bi bi-info-circle me-1"></i>
                            Used for attendance SMS notifications.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Secondary Contact Number</label>

                        <div class="input-group">
                            <span class="input-group-text fw-bold">+63</span>

                            <input
                                type="tel"
                                name="secondary_contact_number"
                                id="secondaryContact"
                                class="form-control"
                                placeholder="9XXXXXXXXX"
                                value="{{ $normalizePhone($guardianSecondaryContact) }}"
                                inputmode="numeric"
                                pattern="9[0-9]{9}"
                                minlength="10"
                                maxlength="10"
                            >
                        </div>

                        <div class="guardian-hint">
                            Optional alternative contact number.
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- SECTION 2: NOTIFICATION SETTINGS --}}
        <div class="guardian-card">
            <div class="guardian-card-header">
                <div class="guardian-section-icon">
                    <i class="bi bi-bell"></i>
                </div>

                <div>
                    <h6 class="guardian-card-title">Notification Preferences</h6>
                    <p class="guardian-card-subtitle">
                        Manage SMS permission and guardian account status
                    </p>
                </div>
            </div>

            <div class="guardian-card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="guardian-option d-flex gap-3">
                            <input
                                type="checkbox"
                                name="sms_consent"
                                value="1"
                                class="form-check-input mt-1"
                                @checked((bool) old('sms_consent', $guardian->sms_consent ?? false))
                            >

                            <span>
                                <strong class="d-block mb-1">SMS Consent</strong>
                                <span class="small text-muted">
                                    Guardian agrees to receive attendance notifications.
                                </span>
                            </span>
                        </label>
                    </div>

                    <div class="col-md-4">
                        <label class="guardian-option d-flex gap-3">
                            <input
                                type="checkbox"
                                name="phone_verified"
                                value="1"
                                class="form-check-input mt-1"
                                @checked((bool) old('phone_verified', $guardian->phone_verified ?? false))
                            >

                            <span>
                                <strong class="d-block mb-1">Phone Verified</strong>
                                <span class="small text-muted">
                                    The contact number has actually been verified.
                                </span>
                            </span>
                        </label>
                    </div>

                    <div class="col-md-4">
                        <label class="guardian-option d-flex gap-3">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                class="form-check-input mt-1"
                                @checked((bool) old('is_active', $guardianExists ? $guardian->is_active : true))
                            >

                            <span>
                                <strong class="d-block mb-1">Active Account</strong>
                                <span class="small text-muted">
                                    Enable this guardian record.
                                </span>
                            </span>
                        </label>
                    </div>

                </div>

                <div class="alert alert-info border-0 rounded-3 mt-4 mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    SMS should only be sent to active guardians who have consented
                    to receive notifications.
                </div>
            </div>
        </div>

        {{-- SECTION 3: STUDENT ASSIGNMENT --}}
        <div class="guardian-card">

            <div class="guardian-card-header">
                <div class="guardian-section-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h6 class="guardian-card-title">Student Assignment</h6>
                    <p class="guardian-card-subtitle">
                        Select all students connected to this guardian
                    </p>
                </div>
            </div>

            <div class="guardian-card-body">

                @if(isset($students) && $students->isNotEmpty())

                    {{-- ASSIGNMENT HEADING --}}
                    <div class="student-assignment-toolbar">
                        <div>
                            <div class="student-assignment-heading">
                                Available Students
                            </div>

                            <p class="student-assignment-description">
                                Choose one or more students to connect with this guardian.
                                Select a student card to add or remove the assignment.
                            </p>
                        </div>

                        <div class="student-selected-total">
                            <i class="bi bi-check-circle-fill"></i>
                            <span id="selectedCount">{{ count($selectedStudents) }}</span>
                            Selected
                        </div>
                    </div>

                    {{-- SEARCH --}}
                    <div class="student-search-wrap">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>

                            <input
                                type="text"
                                id="studentSearch"
                                class="form-control"
                                placeholder="Search by student name, ID, or program..."
                                autocomplete="off"
                            >
                        </div>
                    </div>

                    {{-- STUDENT CARDS --}}
                    <div class="row g-3" id="studentList">

                        @foreach($students as $student)

                            @php
                                $studentName = trim($student->full_name ?? '');

                                $nameParts = preg_split('/\s+/', $studentName, -1, PREG_SPLIT_NO_EMPTY);

                                $studentInitials = collect($nameParts)
                                    ->take(2)
                                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('');

                                $studentPhoto = $student->photo_path
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo_path)
                                    : null;

                                $studentProgram = trim((string) ($student->program ?? ''));
                                $studentProgram = $studentProgram !== ''
                                    ? $studentProgram
                                    : 'Program not assigned';
                                $studentYear = $student->year_level ?? '';
                            @endphp

                            <div
                                class="col-md-6 student-item"
                                data-search="{{ strtolower($studentName . ' ' . ($student->student_id ?? '') . ' ' . $studentProgram . ' ' . $studentYear) }}"
                            >

                                <label
                                    class="student-assignment-card"
                                    for="student{{ $student->id }}"
                                >

                                    {{-- PROFILE PHOTO --}}
                                    <div class="student-profile">
                                        <span class="student-profile-fallback">
                                            {{ $studentInitials ?: 'ST' }}
                                        </span>

                                        @if($studentPhoto)
                                            <img
                                                src="{{ $studentPhoto }}"
                                                alt="{{ $studentName }}"
                                                loading="lazy"
                                                onerror="this.style.display='none';"
                                            >
                                        @endif
                                    </div>

                                    {{-- STUDENT INFORMATION --}}
                                    <div class="student-card-content">

                                        <span class="student-card-name">
                                            {{ $studentName }}
                                        </span>

                                        <span class="student-card-program">
                                            <i class="bi bi-mortarboard me-1"></i>
                                            {{ $studentProgram }}
                                        </span>

                                        @if($studentYear)
                                            <span class="student-card-year">
                                                <i class="bi bi-bookmark me-1"></i>
                                                {{ $studentYear }}
                                            </span>
                                        @endif

                                    </div>

                                    {{-- SELECTION INDICATOR --}}
                                    <div class="student-card-selection">
                                        <i class="bi bi-check-lg"></i>
                                    </div>

                                    <input
                                        type="checkbox"
                                        class="form-check-input student-checkbox"
                                        name="student_ids[]"
                                        value="{{ $student->id }}"
                                        id="student{{ $student->id }}"
                                        @checked(in_array(
                                            (string) $student->id,
                                            $selectedStudents,
                                            true
                                        ))
                                    >

                                </label>

                            </div>

                        @endforeach

                    </div>

                    {{-- NO SEARCH RESULTS --}}
                    <div id="noResults" class="student-empty-state mt-3 d-none">
                        <div class="student-empty-state-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h6 class="fw-bold mb-1">No Matching Students</h6>

                        <p class="text-muted mb-0" style="font-size:13px;">
                            Try another name, student ID, or program.
                        </p>
                    </div>

                    {{-- SELECTION SUMMARY --}}
                    <div class="student-selection-summary mt-4">

                        <div class="d-flex align-items-center gap-3">

                            <div class="student-summary-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>

                            <div>
                                <div class="student-summary-title">
                                    Student Selection
                                </div>

                                <div class="student-summary-description">
                                    <span id="selectionSummary">{{ count($selectedStudents) }}</span>
                                    student(s) linked to this guardian.
                                </div>
                            </div>

                        </div>

                        <div class="student-summary-count">
                            <span id="summaryCount">{{ count($selectedStudents) }}</span>
                        </div>

                    </div>

                @else

                    <div class="student-empty-state">
                        <div class="student-empty-state-icon">
                            <i class="bi bi-person-exclamation"></i>
                        </div>

                        <h6 class="fw-bold">No Students Available</h6>

                        <p class="text-muted mb-0" style="font-size:13px;">
                            Register active students before linking them to a guardian.
                        </p>
                    </div>

                @endif

                <hr class="my-4">

                {{-- RELATIONSHIP --}}
                <div class="row g-4">
                    <div class="col-md-6">

                        <label class="form-label">
                            Relationship to Student
                        </label>

                        <select name="relationship" class="form-select">
                            <option value="">Select relationship</option>

                            @foreach($relationships as $relationship)
                                <option
                                    value="{{ $relationship }}"
                                    @selected($relationshipValue === $relationship)
                                >
                                    {{ $relationship }}
                                </option>
                            @endforeach
                        </select>

                        <div class="guardian-hint">
                            This relationship will apply to all students selected above.
                        </div>

                    </div>
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="guardian-form-actions">

                <a href="{{ route('guardians.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle"></i>
                    {{ $editing ? 'Save Changes' : 'Register Guardian' }}
                </button>

            </div>

        </div>

    </form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Philippine mobile number inputs.
    ['primaryContact', 'secondaryContact'].forEach(function (id) {

        const input = document.getElementById(id);

        if (input) {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });
        }

    });

    // Student search.
    const searchInput = document.getElementById('studentSearch');
    const studentItems = document.querySelectorAll('.student-item');
    const noResults = document.getElementById('noResults');

    if (searchInput) {

        searchInput.addEventListener('input', function () {

            const query = this.value.toLowerCase().trim();
            let visible = 0;

            studentItems.forEach(function (item) {

                const matches = (item.dataset.search || '').includes(query);

                item.classList.toggle('d-none', !matches);

                if (matches) {
                    visible++;
                }

            });

            if (noResults) {
                noResults.classList.toggle('d-none', visible > 0);
            }

        });

    }

    // Student selection counters.
    const checkboxes = document.querySelectorAll('.student-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    const selectionSummary = document.getElementById('selectionSummary');
    const summaryCount = document.getElementById('summaryCount');

    function updateSelection() {

        const total = Array.from(checkboxes).filter(function (checkbox) {
            return checkbox.checked;
        }).length;

        if (selectedCount) {
            selectedCount.textContent = total;
        }

        if (selectionSummary) {
            selectionSummary.textContent = total;
        }

        if (summaryCount) {
            summaryCount.textContent = total;
        }

    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelection);
    });

    updateSelection();

});
</script>
@endpush

@endsection
