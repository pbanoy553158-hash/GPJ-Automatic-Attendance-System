
@extends('layouts.app')

@section('title', 'System Settings')
@section('page-heading', 'System Settings')

@section('content')

@php
    $schoolName = $settings['school_name'] ?? '';
    $academicYear = $settings['academic_year'] ?? '';
    $currentSemester = old('semester', $settings['semester'] ?? '');
    $smsEnabled = (string) old('sms_enabled', $settings['sms_enabled'] ?? '0') === '1';
@endphp

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* =========================================================
       PAGE HEADER
    ========================================================= */

    .management-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .management-hero::after {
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

    .hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #f4c99f;
        font-size: 30px;
        flex-shrink: 0;
    }

    .management-hero h3 {
        font-size: 23px;
        font-weight: 750;
        margin-bottom: 4px;
        letter-spacing: -.35px;
    }

    .hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
        line-height: 1.6;
    }

    /* =========================================================
       BREADCRUMB
    ========================================================= */

    .management-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .management-breadcrumb a {
        color: #e87924;
        text-decoration: none;
    }

    .management-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* =========================================================
       SUMMARY CARDS
    ========================================================= */

    .summary-card {
        background: var(--bs-body-bg, #fff);
        border: 1px solid #ececec;
        border-radius: 16px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        padding: 19px 20px;
        height: 100%;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20,30,50,.055);
    }

    .summary-label {
        color: #777;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #202b3c;
        font-size: 21px;
        font-weight: 750;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .summary-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* =========================================================
       MANAGEMENT CARDS
    ========================================================= */

    .management-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        margin-bottom: 22px;
    }

    .management-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 13px;
        flex-wrap: wrap;
    }

    .management-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--bs-body-color);
    }

    .management-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
        line-height: 1.5;
    }

    .section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #e9b98f;
        font-size: 25px;
        flex-shrink: 0;
    }

    .management-card-body {
        padding: 24px;
    }

    /* =========================================================
       FORM CONTROLS
    ========================================================= */

    .management-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #555;
    }

    .management-page .form-control,
    .management-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border: 1px solid #dedede;
        box-shadow: none;
    }

    .management-page textarea.form-control {
        height: auto;
        min-height: 85px;
        resize: vertical;
    }

    .management-page .form-control:focus,
    .management-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .management-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .management-page .form-check-input {
        cursor: pointer;
    }

    .management-page .form-check-input:checked {
        background-color: #e87924;
        border-color: #e87924;
    }

    .management-page .form-check-input:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.12);
    }

    .management-page .form-check-label {
        font-size: 13px;
        cursor: pointer;
    }

    /* =========================================================
       BUTTONS
    ========================================================= */

    .management-page .btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-save-settings {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 20px;
        background: #e87924;
        border: 1px solid #e87924;
        border-radius: 9px;
        color: #fff;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: all .2s ease;
        box-shadow: 0 3px 9px rgba(232,121,36,.18);
    }

    .btn-save-settings:hover,
    .btn-save-settings:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(232,121,36,.24);
    }

    /* =========================================================
       INFORMATION AND STATUS
    ========================================================= */

    .settings-note {
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.6;
    }

    .settings-note i {
        font-size: 15px;
    }

    .settings-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .settings-status-active {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .settings-status-inactive {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .settings-help {
        color: #888;
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .management-hero h3 {
            font-size: 20px;
        }

        .hero-icon {
            font-size: 27px;
        }

        .summary-card {
            padding: 16px;
        }

        .summary-value {
            font-size: 18px;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-card-body {
            padding: 18px;
        }
    }

    @media(max-width: 420px) {
        .management-hero {
            padding: 18px;
        }

        .management-card-body {
            padding: 16px;
        }

        .summary-card {
            padding: 13px;
        }

        .summary-icon {
            width: 35px;
            height: 35px;
            font-size: 15px;
        }
    }
</style>

<div class="management-page">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="management-hero">

        <div class="d-flex align-items-center gap-3 position-relative"
             style="z-index:1;">

            <div class="hero-icon">
                <i class="bi bi-gear"></i>
            </div>

            <div>
                <h3>System Settings</h3>

                <p class="hero-description">
                    Configure school identity, academic defaults, and SMS notification settings.
                </p>
            </div>

        </div>

    </div>

    {{-- =====================================================
         BREADCRUMB
    ====================================================== --}}

    <div class="management-breadcrumb mb-4">

        <i class="bi bi-house-door me-1"></i>

        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <i class="bi bi-chevron-right mx-2"></i>

        <span class="fw-semibold text-body">
            System Settings
        </span>

    </div>

    {{-- =====================================================
         SUCCESS MESSAGE
    ====================================================== --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>

        </div>
    @endif

    {{-- =====================================================
         ERROR MESSAGE
    ====================================================== --}}

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3"
             role="alert">

            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>

        </div>
    @endif

    {{-- =====================================================
         SUMMARY CARDS
    ====================================================== --}}

    <div class="row g-3 mb-4">

        {{-- SCHOOL NAME --}}
        <div class="col-12 col-md-4">

            <div class="summary-card">

                <div class="d-flex align-items-center justify-content-between gap-2">

                    <div class="min-w-0">
                        <div class="summary-label">
                            School Profile
                        </div>

                        <div class="summary-value">
                            {{ $schoolName !== '' ? $schoolName : 'Not configured' }}
                        </div>
                    </div>

                    <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-building"></i>
                    </div>

                </div>

            </div>

        </div>

        {{-- ACADEMIC YEAR --}}
        <div class="col-12 col-md-4">

            <div class="summary-card">

                <div class="d-flex align-items-center justify-content-between gap-2">

                    <div>
                        <div class="summary-label">
                            Academic Year
                        </div>

                        <div class="summary-value">
                            {{ $academicYear !== '' ? $academicYear : 'Not set' }}
                        </div>
                    </div>

                    <div class="summary-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-calendar-range"></i>
                    </div>

                </div>

            </div>

        </div>

        {{-- SMS STATUS --}}
        <div class="col-12 col-md-4">

            <div class="summary-card">

                <div class="d-flex align-items-center justify-content-between gap-2">

                    <div>
                        <div class="summary-label">
                            SMS Notifications
                        </div>

                        <div class="summary-value {{ $smsEnabled ? 'text-success' : 'text-secondary' }}">
                            {{ $smsEnabled ? 'Enabled' : 'Disabled' }}
                        </div>
                    </div>

                    <div class="summary-icon {{ $smsEnabled ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                        <i class="bi bi-chat-dots"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- =====================================================
         SETTINGS FORM
    ====================================================== --}}

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        {{-- =================================================
             SCHOOL INFORMATION
        ================================================== --}}

        <div class="management-card">

            <div class="management-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="section-icon">
                        <i class="bi bi-building"></i>
                    </div>

                    <div>
                        <h6 class="management-card-title">
                            School Information
                        </h6>

                        <p class="management-card-subtitle">
                            Manage the school's identity and contact information.
                        </p>
                    </div>

                </div>

            </div>

            <div class="management-card-body">

                <div class="row g-3">

                    {{-- SCHOOL NAME --}}
                    <div class="col-12">

                        <label for="school_name" class="form-label">
                            School Name <span class="text-danger">*</span>
                        </label>

                        <input id="school_name"
                               name="school_name"
                               value="{{ old('school_name', $settings['school_name'] ?? '') }}"
                               class="form-control @error('school_name') is-invalid @enderror"
                               required
                               maxlength="255"
                               placeholder="Enter school name">

                        @error('school_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- SCHOOL ADDRESS --}}
                    <div class="col-12">

                        <label for="school_address" class="form-label">
                            School Address
                        </label>

                        <textarea id="school_address"
                                  name="school_address"
                                  rows="3"
                                  class="form-control @error('school_address') is-invalid @enderror"
                                  maxlength="1000"
                                  placeholder="Enter school address">{{ old('school_address', $settings['school_address'] ?? '') }}</textarea>

                        @error('school_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- CONTACT PHONE --}}
                    <div class="col-12 col-md-6">

                        <label for="school_phone" class="form-label">
                            Contact Phone
                        </label>

                        <input id="school_phone"
                               name="school_phone"
                               value="{{ old('school_phone', $settings['school_phone'] ?? '') }}"
                               class="form-control @error('school_phone') is-invalid @enderror"
                               maxlength="50"
                               placeholder="Enter contact number">

                        @error('school_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- CONTACT EMAIL --}}
                    <div class="col-12 col-md-6">

                        <label for="school_email" class="form-label">
                            Contact Email
                        </label>

                        <input id="school_email"
                               name="school_email"
                               type="email"
                               value="{{ old('school_email', $settings['school_email'] ?? '') }}"
                               class="form-control @error('school_email') is-invalid @enderror"
                               maxlength="255"
                               placeholder="Enter contact email">

                        @error('school_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

        {{-- =================================================
             ACADEMIC DEFAULTS
        ================================================== --}}

        <div class="management-card">

            <div class="management-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="section-icon">
                        <i class="bi bi-calendar-range"></i>
                    </div>

                    <div>
                        <h6 class="management-card-title">
                            Academic Defaults
                        </h6>

                        <p class="management-card-subtitle">
                            Set the default academic year and semester for new schedules.
                        </p>
                    </div>

                </div>

            </div>

            <div class="management-card-body">

                <div class="row g-3">

                    {{-- ACADEMIC YEAR --}}
                    <div class="col-12 col-md-6">

                        <label for="academic_year" class="form-label">
                            Academic Year <span class="text-danger">*</span>
                        </label>

                        <input id="academic_year"
                               name="academic_year"
                               value="{{ old('academic_year', $settings['academic_year'] ?? '') }}"
                               class="form-control @error('academic_year') is-invalid @enderror"
                               required
                               maxlength="50"
                               placeholder="2026-2027">

                        @error('academic_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- SEMESTER --}}
                    <div class="col-12 col-md-6">

                        <label for="semester" class="form-label">
                            Semester <span class="text-danger">*</span>
                        </label>

                        <select id="semester"
                                name="semester"
                                class="form-select @error('semester') is-invalid @enderror"
                                required>

                            <option value="">
                                Select semester
                            </option>

                            @foreach(collect(['1st Semester', '2nd Semester', 'Summer'])->merge($currentSemester !== '' ? [$currentSemester] : [])->unique()->values() as $semesterOption)

                                <option value="{{ $semesterOption }}"
                                    @selected($currentSemester === $semesterOption)>

                                    {{ $semesterOption }}

                                </option>

                            @endforeach

                        </select>

                        @error('semester')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="settings-help mt-3">
                    <i class="bi bi-info-circle me-1"></i>
                    These values prefill new schedules. Each schedule can still use its own dates and attendance window.
                </div>

            </div>

        </div>

        {{-- =================================================
             SMS NOTIFICATIONS
        ================================================== --}}

        <div class="management-card">

            <div class="management-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="section-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>

                    <div>
                        <h6 class="management-card-title">
                            SMS Notifications
                        </h6>

                        <p class="management-card-subtitle">
                            Control whether the system is allowed to send SMS notifications.
                        </p>
                    </div>

                </div>

                @if($smsEnabled)
                    <span class="settings-status settings-status-active">
                        <i class="bi bi-check-circle-fill"></i>
                        Enabled
                    </span>
                @else
                    <span class="settings-status settings-status-inactive">
                        <i class="bi bi-pause-circle-fill"></i>
                        Disabled
                    </span>
                @endif

            </div>

            <div class="management-card-body">

                <input type="hidden" name="sms_enabled" value="0">

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                    <div>
                        <label class="fw-semibold mb-1"
                               for="sms_enabled"
                               style="font-size:14px;">

                            Enable SMS Notifications

                        </label>

                        <p class="settings-help mb-0">
                            Allow the attendance system to send SMS notifications when attendance events occur.
                        </p>
                    </div>

                    <div class="form-check form-switch mb-0">

                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               id="sms_enabled"
                               name="sms_enabled"
                               value="1"
                               style="width:42px;height:22px;"
                               @checked($smsEnabled)>

                    </div>

                </div>

                @error('sms_enabled')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

                @if(!$smsEnvironmentEnabled || !$smsGatewayConfigured)

                    <div class="alert alert-info settings-note mt-4 mb-0">

                        <i class="bi bi-info-circle me-2"></i>

                        SMS will not be sent until the server administrator enables SMS in the environment and configures the gateway credentials.

                    </div>

                @else

                    <div class="alert alert-success settings-note mt-4 mb-0">

                        <i class="bi bi-check-circle me-2"></i>

                        Server-side SMS gateway configuration is present.

                    </div>

                @endif

            </div>

        </div>

        {{-- =================================================
             SAVE SETTINGS
        ================================================== --}}

        <div class="d-flex justify-content-end mb-4">

            <button type="submit" class="btn-save-settings">

                <i class="bi bi-save"></i>
                Save Settings

            </button>

        </div>

    </form>

</div>

@endsection
