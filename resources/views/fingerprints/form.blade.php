@extends('layouts.app')

@php
    $editing = (bool) ($isEdit ?? false);
    $fingerprint = $fingerprint ?? new \App\Models\FingerprintTemplate();

    $selectedStudent = old(
        'student_id',
        $editing ? $fingerprint->student_id : request('student_id')
    );

    $selectedDevice = old(
        'device_id',
        $editing ? $fingerprint->device_id : ($registrationDeviceId ?? '')
    );

    $templateId = old(
        'template_id',
        $editing ? $fingerprint->template_id : ''
    );

    $isAuthorized = $editing && (bool) ($isAuthorized ?? false);

    $pageTitle = $editing ? 'Edit Fingerprint' : 'Register Fingerprint';

    /*
    |--------------------------------------------------------------------------
    | Only generate the authorization URL in edit mode.
    |--------------------------------------------------------------------------
    */
    $authorizationUrl = $editing
        ? route('fingerprints.authorize-edit', $fingerprint)
        : null;
@endphp

@section('title', $pageTitle)
@section('page-heading', $pageTitle)

@section('content')

<style>
.fingerprint-page {
    max-width: 1100px;
    margin: 0 auto;
}

/* HERO */

.fingerprint-hero {
    position: relative;
    overflow: hidden;
    padding: 28px;
    margin-bottom: 22px;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(120deg, #172033, #263b59);
}

.fingerprint-hero::after {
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

.fingerprint-hero-icon {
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

.fingerprint-hero h3 {
    margin-bottom: 5px;
    font-size: 23px;
    font-weight: 750;
}

.fingerprint-hero-description {
    margin: 0;
    color: rgba(255,255,255,.72);
    font-size: 13px;
}

.fingerprint-breadcrumb {
    font-size: 12px;
    color: var(--bs-secondary-color);
}

.fingerprint-breadcrumb a {
    color: #e87924;
    text-decoration: none;
}

.fingerprint-breadcrumb a:hover {
    text-decoration: underline;
}

/* CARDS */

.fingerprint-card {
    overflow: hidden;
    margin-bottom: 22px;
    border: 1px solid #ececec;
    border-radius: 16px;
    background: var(--bs-body-bg, #fff);
    box-shadow: 0 3px 14px rgba(0,0,0,.035);
}

.fingerprint-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px 22px;
    border-bottom: 1px solid #eeeeee;
}

.fingerprint-section-icon {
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

.fingerprint-card-title {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 700;
}

.fingerprint-card-subtitle {
    margin: 0;
    color: #888;
    font-size: 13px;
}

.fingerprint-card-body {
    padding: 24px;
}

/* FORM FIELDS */

.fingerprint-page .form-label {
    display: block;
    margin-bottom: 7px;
    color: var(--bs-body-color);
    font-size: 13px;
    font-weight: 650;
}

.fingerprint-page .form-control,
.fingerprint-page .form-select {
    min-height: 42px;
    border: 1px solid #dedede;
    border-radius: 9px;
    font-size: 13px;
    box-shadow: none;
}

.fingerprint-page .form-control:focus,
.fingerprint-page .form-select:focus {
    border-color: #e87924;
    box-shadow: 0 0 0 3px rgba(232,121,36,.10);
}

.fingerprint-hint {
    margin-top: 7px;
    color: #888;
    font-size: 12px;
    line-height: 1.5;
}

/* SCANNER */

.fingerprint-scanner-panel {
    padding: 20px;
    border: 1px solid #eee;
    border-radius: 13px;
}

.fingerprint-scanner-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.fingerprint-scanner-status.disconnected {
    color: #6c757d;
    background: rgba(108,117,125,.10);
}

.fingerprint-scanner-status.connected {
    color: #198754;
    background: rgba(25,135,84,.10);
}

.fingerprint-scanner-status.scanning {
    color: #e87924;
    background: rgba(232,121,36,.10);
}

.fingerprint-scanner-status.error {
    color: #dc3545;
    background: rgba(220,53,69,.10);
}

.fingerprint-scanner-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.fingerprint-scanner-display {
    min-height: 155px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 20px;
    margin-top: 17px;
    border: 1px dashed #dedede;
    border-radius: 12px;
    background: #fafafa;
    text-align: center;
}

.fingerprint-scanner-display > i {
    margin-bottom: 8px;
    color: #e87924;
    font-size: 48px;
}

.scan-display-text {
    color: #555;
    font-size: 15px;
    font-weight: 700;
}

.scan-display-subtext {
    margin-top: 5px;
    color: #888;
    font-size: 12px;
}

.fingerprint-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.fingerprint-controls button {
    min-height: 42px;
    padding: 0 17px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.fingerprint-primary {
    color: #fff;
    background: #e87924;
    border-color: #e87924 !important;
}

.fingerprint-primary:hover {
    color: #fff;
    background: #d96b18;
}

.fingerprint-secondary {
    color: #fff;
    background: #6c757d;
    border-color: #6c757d !important;
}

.fingerprint-controls button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.fingerprint-template {
    color: #198754;
    font-size: 17px;
    font-weight: 750;
    letter-spacing: 1px;
    word-break: break-all;
}

/* INFORMATION PANEL */

.fingerprint-info {
    padding: 20px;
    border: 1px solid rgba(232,121,36,.20);
    border-radius: 12px;
    background: rgba(232,121,36,.055);
}

.fingerprint-info-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 11px;
    color: #e87924;
    background: rgba(232,121,36,.12);
    font-size: 19px;
}

.fingerprint-instructions {
    color: #777;
    font-size: 13px;
    line-height: 1.8;
}

/* ACTIONS */

.fingerprint-form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 22px;
    border-top: 1px solid #eee;
}

.fingerprint-form-actions .btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 20px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.fingerprint-btn-cancel {
    color: #555;
    background: var(--bs-body-bg, #fff);
    border: 1px solid #dedede;
}

.fingerprint-btn-submit {
    color: #fff;
    background: #e87924;
    border: 1px solid #e87924;
}

.fingerprint-btn-submit:hover {
    color: #fff;
    background: #d96b18;
    border-color: #d96b18;
}

.fingerprint-btn-submit:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* AUTHORIZATION LOCK */

.fingerprint-fieldset {
    min-width: 0;
    margin: 0;
    padding: 0;
    border: 0;
}

.fingerprint-fieldset:disabled {
    opacity: .65;
}

.fingerprint-fieldset:disabled button,
.fingerprint-fieldset:disabled input,
.fingerprint-fieldset:disabled select {
    cursor: not-allowed;
}

.authorization-locked,
.authorization-success {
    display: none;
    padding: 12px 15px;
    margin-bottom: 18px;
    border-radius: 10px;
    font-size: 12px;
}

.authorization-locked {
    border: 1px solid rgba(232,121,36,.2);
    background: rgba(232,121,36,.07);
    color: var(--bs-body-color);
}

.authorization-success {
    border: 1px solid rgba(25,135,84,.2);
    background: rgba(25,135,84,.07);
    color: #198754;
}

.authorization-locked.show,
.authorization-success.show {
    display: block;
}

.authorization-locked i {
    margin-right: 7px;
    color: #e87924;
}

/* AUTHORIZATION MODAL */

.admin-authorization-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15,18,22,.72);
    backdrop-filter: blur(5px);
}

.admin-authorization-modal {
    width: 100%;
    max-width: 440px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 18px;
    background: var(--bs-body-bg, #fff);
    box-shadow: 0 24px 80px rgba(0,0,0,.30);
    animation: authorizationModalIn .2s ease;
}

@keyframes authorizationModalIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.authorization-header {
    padding: 24px 25px 18px;
    text-align: center;
}

.authorization-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    margin: 0 auto 15px;
    border-radius: 17px;
    color: #e87924;
    background: rgba(232,121,36,.12);
    font-size: 25px;
}

.authorization-title {
    margin: 0 0 8px;
    color: var(--bs-body-color);
    font-size: 19px;
    font-weight: 750;
}

.authorization-description {
    margin: 0;
    color: var(--bs-secondary-color, #777);
    font-size: 13px;
    line-height: 1.6;
}

.authorization-body {
    padding: 5px 25px 22px;
}

.authorization-body label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 650;
}

.authorization-password-wrapper {
    position: relative;
}

.authorization-password-wrapper input {
    width: 100%;
    min-height: 45px;
    padding: 10px 45px 10px 13px;
    border: 1px solid #dedede;
    border-radius: 9px;
    outline: none;
    background: var(--bs-body-bg, #fff);
    color: var(--bs-body-color, #333);
    font-size: 14px;
}

.authorization-password-wrapper input:focus {
    border-color: #e87924;
    box-shadow: 0 0 0 3px rgba(232,121,36,.12);
}

.authorization-password-toggle {
    position: absolute;
    top: 0;
    right: 0;
    width: 43px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    background: transparent;
    color: #777;
    cursor: pointer;
}

.authorization-error {
    display: none;
    margin-top: 10px;
    color: #dc3545;
    font-size: 12px;
    line-height: 1.5;
}

.authorization-error.show {
    display: block;
}

.authorization-modal-actions {
    display: flex;
    gap: 10px;
    padding: 0 25px 24px;
}

.authorization-modal-actions button {
    flex: 1;
    min-height: 43px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 650;
    cursor: pointer;
}

.authorization-cancel {
    border: 1px solid #dedede;
    background: transparent;
    color: var(--bs-body-color, #555);
}

.authorization-submit {
    border: 1px solid #e87924;
    background: #e87924;
    color: #fff;
}

.authorization-submit:hover {
    background: #d96b18;
}

.authorization-submit:disabled {
    opacity: .65;
    cursor: not-allowed;
}

/* RESPONSIVE */

@media (max-width: 767px) {
    .fingerprint-hero {
        padding: 21px;
    }

    .fingerprint-card-header {
        padding: 16px 18px;
    }

    .fingerprint-card-body {
        padding: 18px;
    }

    .fingerprint-form-actions {
        padding: 16px 18px;
    }

    .fingerprint-form-actions .btn {
        flex: 1;
        padding: 10px 12px;
    }
}

@media (max-width: 600px) {
    .fingerprint-controls button {
        flex: 1;
    }
}

@media (max-width: 400px) {
    .fingerprint-form-actions,
    .authorization-modal-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .fingerprint-form-actions .btn {
        width: 100%;
    }
}
</style>

<div class="fingerprint-page">

    {{-- PAGE HERO --}}
    <div class="fingerprint-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="fingerprint-hero-icon">
                <i class="bi bi-fingerprint"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit Fingerprint Mapping' : 'Register Fingerprint' }}
                </h3>

                <p class="fingerprint-hero-description">
                    {{ $editing
                        ? 'Update the student assignment or review the existing biometric mapping.'
                        : 'Register a student’s fingerprint using the ESP32 and AS608 biometric sensor.' }}
                </p>
            </div>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="fingerprint-breadcrumb">
            <a href="{{ route('fingerprints.index') }}" class="text-decoration-none">
                Fingerprints
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit Mapping' : 'New Registration' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-fingerprint me-1" style="color:#e87924;"></i>
            AS608 Fingerprint Sensor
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

    {{-- EDIT AUTHORIZATION STATUS --}}
    @if($editing)
        <div id="authorizationLocked"
             class="authorization-locked {{ !$isAuthorized ? 'show' : '' }}">
            <i class="bi bi-lock-fill"></i>
            This fingerprint record is locked. Verify your administrator password to edit it.
        </div>

        <div id="authorizationSuccess"
             class="authorization-success {{ $isAuthorized ? 'show' : '' }}">
            <i class="bi bi-shield-check me-2"></i>
            Administrator authorization verified. You may now edit this fingerprint mapping.
        </div>
    @endif

    {{-- MAIN FORM --}}
    <form
        method="POST"
        action="{{ $editing ? route('fingerprints.update', $fingerprint) : route('fingerprints.store') }}"
        id="fingerprint-registration-form"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <fieldset
            id="fingerprintFormFields"
            class="fingerprint-fieldset"
            @disabled($editing && !$isAuthorized)
        >

            {{-- CARD 1: FINGERPRINT DETAILS --}}
            <div class="fingerprint-card">

                <div class="fingerprint-card-header">
                    <div class="fingerprint-section-icon">
                        <i class="bi bi-fingerprint"></i>
                    </div>

                    <div>
                        <h6 class="fingerprint-card-title">
                            Fingerprint Registration Details
                        </h6>

                        <p class="fingerprint-card-subtitle">
                            {{ $editing
                                ? 'Review and update the existing fingerprint registration details.'
                                : 'Select a student and register their fingerprint.' }}
                        </p>
                    </div>
                </div>

                <div class="fingerprint-card-body">

                    <div class="row g-4">

                        {{-- STUDENT --}}
                        <div class="col-12">
                            <label for="fingerprint-student" class="form-label">
                                Student <span class="text-danger">*</span>
                            </label>

                            <select
                                name="student_id"
                                id="fingerprint-student"
                                class="form-select"
                                required
                            >
                                <option value="">Select student</option>

                                @foreach($students as $student)
                                    <option
                                        value="{{ $student->id }}"
                                        @selected((string)$selectedStudent === (string)$student->id)
                                    >
                                        {{ $student->full_name }} — {{ $student->student_id }}
                                    </option>
                                @endforeach
                            </select>

                            @error('student_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="fingerprint-hint">
                                Select the student assigned to this fingerprint template.
                            </div>
                        </div>

                        {{-- DEVICE --}}
                        <div class="col-md-6">
                            <label for="fingerprint-device" class="form-label">
                                ESP32 Device <span class="text-danger">*</span>
                            </label>

                            @if($editing)
                                <input
                                    type="text"
                                    id="fingerprint-device"
                                    class="form-control"
                                    value="{{ $fingerprint->device_id }}"
                                    readonly
                                >
                            @else
                                <select
                                    name="device_id"
                                    id="fingerprint-device"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Select ESP32 device</option>

                                    @foreach($devices as $device)
                                        <option
                                            value="{{ $device->device_id }}"
                                            @selected((string)$selectedDevice === (string)$device->device_id)
                                        >
                                            {{ $device->name }} ({{ $device->device_id }})
                                        </option>
                                    @endforeach
                                </select>
                            @endif

                            @error('device_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="fingerprint-hint">
                                {{ $editing
                                    ? 'The original ESP32 device is preserved and cannot be changed here.'
                                    : 'Select the ESP32 controller connected to the AS608 sensor.' }}
                            </div>
                        </div>

                        {{-- TEMPLATE ID --}}
                        <div class="col-md-6">
                            <label for="fingerprint-template-id" class="form-label">
                                AS608 Template Slot ID <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="{{ $editing ? '' : 'template_id' }}"
                                id="fingerprint-template-id"
                                class="form-control"
                                min="1"
                                max="200"
                                step="1"
                                placeholder="{{ $editing ? 'Existing template slot' : 'Automatically assigned after enrollment' }}"
                                value="{{ $templateId }}"
                                readonly
                                required
                            >

                            @if($editing)
                                <input type="hidden" name="template_id" value="{{ $fingerprint->template_id }}">
                            @endif

                            @error('template_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="fingerprint-hint">
                                {{ $editing
                                    ? 'The original physical sensor slot is preserved and cannot be changed here.'
                                    : 'The ESP32 automatically assigns an available template slot after successful enrollment.' }}
                            </div>
                        </div>

                        {{-- ADD MODE: SCANNER --}}
                        @if(!$editing)
                            <div class="col-12">

                                <label class="form-label">
                                    Fingerprint Scanner
                                </label>

                                <div class="fingerprint-scanner-panel">

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <strong style="font-size:13px;">
                                                AS608 Scanner Connection
                                            </strong>

                                            <div class="fingerprint-hint">
                                                Connect the ESP32 through USB.
                                            </div>
                                        </div>

                                        <span class="fingerprint-scanner-status disconnected"
                                              id="scanner-status">
                                            <span class="fingerprint-scanner-dot"></span>
                                            Disconnected
                                        </span>
                                    </div>

                                    <div class="fingerprint-scanner-display">
                                        <i class="bi bi-fingerprint" id="scanner-icon"></i>

                                        <div class="scan-display-text" id="scanner-message">
                                            Scanner not connected
                                        </div>

                                        <div class="scan-display-subtext" id="scanner-description">
                                            Connect the ESP32 to begin fingerprint registration.
                                        </div>

                                        <div class="mt-3">
                                            <span class="badge rounded-pill text-bg-secondary px-3 py-2"
                                                  id="scanner-badge">
                                                Waiting for Connection
                                            </span>
                                        </div>
                                    </div>

                                    <div class="fingerprint-controls">
                                        <button type="button"
                                                class="fingerprint-primary"
                                                id="connect-esp32">
                                            <i class="bi bi-usb"></i>
                                            Connect ESP32
                                        </button>

                                        <button type="button"
                                                class="fingerprint-primary"
                                                id="start-enrollment"
                                                disabled>
                                            <i class="bi bi-fingerprint"></i>
                                            Start Enrollment
                                        </button>

                                        <button type="button"
                                                class="fingerprint-secondary"
                                                id="disconnect-esp32"
                                                disabled>
                                            <i class="bi bi-plug"></i>
                                            Disconnect
                                        </button>
                                    </div>

                                    <div class="mt-4">
                                        <label class="form-label">
                                            Captured Template ID
                                        </label>

                                        <div class="border rounded-3 p-3 bg-light">
                                            <div class="fingerprint-template text-muted"
                                                 id="captured-template"
                                                 style="font-size:16px;">
                                                Awaiting enrollment
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="fingerprint-hint">
                                    The same finger must be scanned twice to complete enrollment.
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- CARD 2: INSTRUCTIONS / MAPPING NOTES --}}
            <div class="fingerprint-card">

                <div class="fingerprint-card-header">
                    <div class="fingerprint-section-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <div>
                        <h6 class="fingerprint-card-title">
                            {{ $editing ? 'Fingerprint Mapping Notes' : 'Fingerprint Enrollment Instructions' }}
                        </h6>

                        <p class="fingerprint-card-subtitle">
                            {{ $editing
                                ? 'Important details before saving changes to this biometric record.'
                                : 'Follow these steps to register a fingerprint.' }}
                        </p>
                    </div>
                </div>

                <div class="fingerprint-card-body">

                    @if($editing)

                        <div class="fingerprint-info">
                            <div class="d-flex align-items-center gap-3">
                                <div class="fingerprint-info-icon">
                                    <i class="bi bi-fingerprint"></i>
                                </div>

                                <div>
                                    <div class="fw-bold mb-1"
                                         style="font-size:13px;color:#e87924;">
                                        Database Mapping vs. Sensor Memory
                                    </div>

                                    <div class="text-muted" style="font-size:13px;line-height:1.7;">
                                        The student assignment can be changed here, but the original device and template slot are preserved.
                                        The fingerprint itself remains stored inside the AS608 sensor.
                                    </div>
                                </div>
                            </div>
                        </div>

                    @else

                        <div class="fingerprint-info">

                            <div class="d-flex align-items-center gap-3">

                                <div class="fingerprint-info-icon">
                                    <i class="bi bi-fingerprint"></i>
                                </div>

                                <div>
                                    <div class="fw-bold mb-1" style="font-size:13px;color:#e87924;">
                                        Automatic Fingerprint Enrollment
                                    </div>

                                    <div class="text-muted" style="font-size:13px;">
                                        The template slot ID will automatically appear after two matching scans.
                                    </div>
                                </div>

                            </div>

                            <hr class="my-3" style="border-color:rgba(232,121,36,.25);">

                            <div class="fingerprint-instructions">

                                <div class="fw-semibold text-body mb-3">
                                    Enrollment Steps
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-1-circle-fill text-success me-2"></i>
                                    Select the student who owns the fingerprint.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-2-circle-fill text-success me-2"></i>
                                    Select the ESP32 device connected to the AS608 sensor.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-3-circle-fill text-success me-2"></i>
                                    Connect the ESP32 to the computer using USB.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-4-circle-fill text-success me-2"></i>
                                    Click <strong>Connect ESP32</strong> and select the correct COM port.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-5-circle-fill text-success me-2"></i>
                                    Click <strong>Start Enrollment</strong>.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-6-circle-fill text-success me-2"></i>
                                    Place the student's finger on the AS608 sensor when prompted.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-7-circle-fill text-success me-2"></i>
                                    Remove the finger, then place the same finger again when prompted.
                                </div>

                                <div class="mb-2">
                                    <i class="bi bi-8-circle-fill text-success me-2"></i>
                                    Wait for the successful enrollment message and automatically assigned template ID.
                                </div>

                                <div>
                                    <i class="bi bi-9-circle-fill text-success me-2"></i>
                                    Click <strong>Register Fingerprint</strong> to save the record.
                                </div>

                            </div>

                        </div>

                    @endif

                </div>

                {{-- ACTIONS --}}
                <div class="fingerprint-form-actions">

                    <a href="{{ route('fingerprints.index') }}"
                       class="btn fingerprint-btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn fingerprint-btn-submit"
                        id="save-fingerprint"
                        @disabled(!$editing)
                    >
                        <i class="bi bi-check-circle"></i>
                        {{ $editing ? 'Save Changes' : 'Register Fingerprint' }}
                    </button>

                </div>
            </div>

        </fieldset>
    </form>

</div>

{{-- EDIT MODE AUTHORIZATION MODAL --}}
@if($editing && !$isAuthorized)
    <div class="admin-authorization-overlay"
         id="adminAuthorizationOverlay"
         role="dialog"
         aria-modal="true"
         aria-labelledby="authorizationTitle">

        <div class="admin-authorization-modal">

            <div class="authorization-header">
                <div class="authorization-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <h4 class="authorization-title" id="authorizationTitle">
                    Admin Authorization Required
                </h4>

                <p class="authorization-description">
                    Enter your administrator password to continue editing this registered fingerprint credential.
                </p>
            </div>

            <div class="authorization-body">
                <label for="administratorPassword">
                    Administrator Password
                </label>

                <div class="authorization-password-wrapper">
                    <input
                        type="password"
                        id="administratorPassword"
                        placeholder="Enter your administrator password"
                        autocomplete="current-password"
                        required
                    >

                    <button type="button"
                            class="authorization-password-toggle"
                            id="toggleAuthorizationPassword"
                            aria-label="Show password">
                        <i class="bi bi-eye" id="authorizationPasswordIcon"></i>
                    </button>
                </div>

                <div class="authorization-error"
                     id="authorizationError"
                     role="alert"></div>
            </div>

            <div class="authorization-modal-actions">
                <button type="button"
                        class="authorization-cancel"
                        id="cancelAuthorization">
                    Cancel
                </button>

                <button type="button"
                        class="authorization-submit"
                        id="authorizeFingerprintButton">
                    <span id="authorizeButtonText">
                        <i class="bi bi-unlock me-1"></i>
                        Authorize
                    </span>
                </button>
            </div>

        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const isEditing = @json($editing);
    const isAuthorized = @json($isAuthorized);

    /*
    |--------------------------------------------------------------------------
    | ADD MODE: ESP32 / AS608 ENROLLMENT
    |--------------------------------------------------------------------------
    */

    if (!isEditing) {

        const connectButton = document.getElementById('connect-esp32');
        const startButton = document.getElementById('start-enrollment');
        const disconnectButton = document.getElementById('disconnect-esp32');

        const studentSelect = document.getElementById('fingerprint-student');
        const deviceSelect = document.getElementById('fingerprint-device');

        const templateInput = document.getElementById('fingerprint-template-id');
        const capturedTemplate = document.getElementById('captured-template');

        const scannerStatus = document.getElementById('scanner-status');
        const scannerMessage = document.getElementById('scanner-message');
        const scannerDescription = document.getElementById('scanner-description');
        const scannerBadge = document.getElementById('scanner-badge');
        const scannerIcon = document.getElementById('scanner-icon');

        const saveButton = document.getElementById('save-fingerprint');
        const registrationForm = document.getElementById('fingerprint-registration-form');

        let serialPort = null;
        let serialReader = null;
        let readerTask = null;

        let keepReading = false;
        let enrolling = false;
        let enrollmentComplete = false;
        let serialBuffer = '';

        function setScannerState(type, title, description, badgeText) {

            scannerStatus.className = 'fingerprint-scanner-status ' + type;

            const statusText = {
                connected: 'Connected',
                scanning: 'Enrolling',
                error: 'Error',
                disconnected: 'Disconnected'
            };

            scannerStatus.innerHTML =
                '<span class="fingerprint-scanner-dot"></span>' +
                (statusText[type] || 'Disconnected');

            scannerMessage.textContent = title;
            scannerDescription.textContent = description;
            scannerBadge.textContent = badgeText;

            scannerBadge.className =
                'badge rounded-pill px-3 py-2 ' +
                (
                    type === 'connected' ? 'text-bg-success' :
                    type === 'scanning' ? 'text-bg-warning' :
                    type === 'error' ? 'text-bg-danger' :
                    'text-bg-secondary'
                );

            scannerIcon.style.color =
                type === 'connected' ? '#198754' :
                type === 'scanning' ? '#e87924' :
                type === 'error' ? '#dc3545' : '#aaa';
        }

        function updateButtons() {

            const connected = serialPort !== null;

            connectButton.disabled = connected;

            startButton.disabled =
                !connected ||
                enrolling ||
                enrollmentComplete;

            disconnectButton.disabled =
                !connected ||
                enrolling;
        }

        function updateSaveButton() {

            const id = Number(templateInput.value);

            const validTemplate =
                Number.isInteger(id) &&
                id >= 1 &&
                id <= 200;

            saveButton.disabled =
                !studentSelect.value ||
                !deviceSelect.value ||
                !validTemplate ||
                !enrollmentComplete;
        }

        studentSelect.addEventListener('change', updateSaveButton);
        deviceSelect.addEventListener('change', updateSaveButton);

        async function sendCommand(command) {

            if (!serialPort || !serialPort.writable) {
                throw new Error('ESP32 is not connected.');
            }

            const writer = serialPort.writable.getWriter();

            try {
                await writer.write(
                    new TextEncoder().encode(command + '\n')
                );
            } finally {
                writer.releaseLock();
            }
        }

        function processSerialLine(line) {

            line = line.trim();

            if (!line) return;

            console.log('ESP32:', line);

            if (!enrolling) return;

            if (
                line.includes('Place your finger') ||
                line.includes('Place finger')
            ) {
                setScannerState(
                    'scanning',
                    'Place Your Finger on the Scanner',
                    'Keep your finger on the AS608 sensor until the first scan is complete.',
                    'First Scan'
                );
                return;
            }

            if (line.includes('Remove your finger')) {
                setScannerState(
                    'scanning',
                    'Remove Your Finger',
                    'Remove your finger from the sensor and wait for the next instruction.',
                    'Remove Finger'
                );
                return;
            }

            if (
                line.includes('Place the same finger') ||
                line.includes('same finger again')
            ) {
                setScannerState(
                    'scanning',
                    'Scan the Same Finger Again',
                    'Place the same finger on the AS608 sensor for the second scan.',
                    'Second Scan'
                );
                return;
            }

            if (line.startsWith('TEMPLATE_ID:')) {

                const id = parseInt(
                    line.substring('TEMPLATE_ID:'.length).trim(),
                    10
                );

                if (Number.isInteger(id) && id >= 1 && id <= 200) {
                    capturedTemplate.textContent = 'Slot #' + id;
                    capturedTemplate.classList.remove('text-muted');
                    capturedTemplate.classList.add('text-success');
                }

                return;
            }

            if (line.startsWith('ENROLL_OK:')) {

                const id = parseInt(
                    line.substring('ENROLL_OK:'.length).trim(),
                    10
                );

                if (!Number.isInteger(id) || id < 1 || id > 200) {
                    return;
                }

                enrolling = false;
                enrollmentComplete = true;

                templateInput.value = id;

                capturedTemplate.textContent = 'Slot #' + id;
                capturedTemplate.classList.remove('text-muted');
                capturedTemplate.classList.add('text-success');

                setScannerState(
                    'connected',
                    'Fingerprint Registered Successfully!',
                    'The fingerprint has been stored inside the AS608 sensor.',
                    'Enrollment Successful'
                );

                updateButtons();
                updateSaveButton();

                return;
            }

            if (line.startsWith('ENROLL_ERROR:')) {

                const reason = line.substring('ENROLL_ERROR:'.length).trim();

                enrolling = false;
                enrollmentComplete = false;

                templateInput.value = '';

                capturedTemplate.textContent = 'Enrollment Failed';
                capturedTemplate.classList.remove('text-success');
                capturedTemplate.classList.add('text-muted');

                setScannerState(
                    'error',
                    'Fingerprint Enrollment Failed',
                    'Reason: ' + reason + '. Please try again.',
                    'Scan Failed'
                );

                updateButtons();
                updateSaveButton();
            }
        }

        async function readSerial() {

            if (!serialPort || !serialPort.readable) {
                return;
            }

            keepReading = true;

            const decoder = new TextDecoder();

            try {

                serialReader = serialPort.readable.getReader();

                while (keepReading) {

                    const { value, done } = await serialReader.read();

                    if (done) break;

                    if (value) {

                        serialBuffer += decoder.decode(value, {
                            stream: true
                        });

                        const lines = serialBuffer.split(/\r?\n/);

                        serialBuffer = lines.pop() || '';

                        lines.forEach(processSerialLine);
                    }
                }

            } catch (error) {

                if (keepReading) {

                    console.error('Serial reading error:', error);

                    setScannerState(
                        'error',
                        'Serial Connection Error',
                        error.message,
                        'Connection Error'
                    );
                }

            } finally {

                if (serialReader) {

                    try {
                        serialReader.releaseLock();
                    } catch (error) {
                        console.warn(error);
                    }

                    serialReader = null;
                }
            }
        }

        connectButton.addEventListener('click', async function () {

            if (!('serial' in navigator)) {
                alert(
                    'Web Serial is not supported in this browser. ' +
                    'Please use Google Chrome or Microsoft Edge on your computer.'
                );
                return;
            }

            if (!studentSelect.value) {
                alert('Please select a student first.');
                studentSelect.focus();
                return;
            }

            if (!deviceSelect.value) {
                alert('Please select an ESP32 device first.');
                deviceSelect.focus();
                return;
            }

            try {

                connectButton.disabled = true;

                setScannerState(
                    'scanning',
                    'Select Your ESP32 Port',
                    'Choose the COM port connected to your ESP32.',
                    'Connecting'
                );

                serialPort = await navigator.serial.requestPort();

                await serialPort.open({
                    baudRate: 115200
                });

                readerTask = readSerial();

                await new Promise(resolve => setTimeout(resolve, 2500));

                setScannerState(
                    'connected',
                    'ESP32 Connected Successfully',
                    'Your ESP32 is connected. You can now start fingerprint enrollment.',
                    'Ready to Enroll'
                );

                updateButtons();

            } catch (error) {

                console.error('ESP32 connection error:', error);

                serialPort = null;

                setScannerState(
                    'error',
                    'Connection Failed',
                    error.message || 'Unable to connect to the ESP32.',
                    'Connection Failed'
                );

                updateButtons();
            }
        });

        startButton.addEventListener('click', async function () {

            if (!serialPort) {
                alert('Please connect the ESP32 first.');
                return;
            }

            if (!studentSelect.value || !deviceSelect.value) {
                alert('Please select a student and ESP32 device first.');
                return;
            }

            if (enrolling) return;

            const confirmed = confirm(
                'Start fingerprint enrollment?\n\n' +
                'The student must scan the same finger twice.'
            );

            if (!confirmed) return;

            try {

                enrolling = true;
                enrollmentComplete = false;

                templateInput.value = '';

                capturedTemplate.textContent = 'Enrollment in progress...';
                capturedTemplate.classList.remove('text-success');
                capturedTemplate.classList.add('text-muted');

                setScannerState(
                    'scanning',
                    'Preparing Fingerprint Scanner',
                    'Wait for the ESP32 to prepare the AS608 sensor.',
                    'Starting Enrollment'
                );

                updateButtons();
                updateSaveButton();

                await sendCommand('ENROLL');

                setScannerState(
                    'scanning',
                    'Place Your Finger on the Scanner',
                    'Place the student’s finger on the AS608 sensor.',
                    'Waiting for First Scan'
                );

            } catch (error) {

                console.error(error);

                enrolling = false;

                setScannerState(
                    'error',
                    'Unable to Start Enrollment',
                    error.message,
                    'Enrollment Error'
                );

                updateButtons();
                updateSaveButton();
            }
        });

        disconnectButton.addEventListener('click', async function () {

            if (enrolling) {
                alert(
                    'Fingerprint enrollment is still running. ' +
                    'Wait until it finishes before disconnecting.'
                );
                return;
            }

            await disconnectESP32();
        });

        async function disconnectESP32() {

            keepReading = false;

            try {

                if (serialReader) {
                    await serialReader.cancel();
                }

                if (readerTask) {
                    await readerTask;
                }

                if (serialPort) {
                    await serialPort.close();
                }

            } catch (error) {
                console.warn('Disconnect error:', error);
            }

            serialPort = null;
            serialReader = null;
            readerTask = null;

            setScannerState(
                'disconnected',
                'Scanner Disconnected',
                'Connect the ESP32 again to perform fingerprint enrollment.',
                'Disconnected'
            );

            updateButtons();
        }

        if ('serial' in navigator) {

            navigator.serial.addEventListener('disconnect', function (event) {

                if (serialPort && event.target === serialPort) {

                    keepReading = false;
                    serialPort = null;
                    serialReader = null;
                    readerTask = null;

                    enrolling = false;
                    enrollmentComplete = false;
                    templateInput.value = '';

                    setScannerState(
                        'error',
                        'ESP32 Disconnected',
                        'The USB connection was interrupted. Reconnect the ESP32.',
                        'Disconnected'
                    );

                    updateButtons();
                    updateSaveButton();
                }
            });
        }

        registrationForm.addEventListener('submit', function (event) {

            const id = Number(templateInput.value);

            const validTemplate =
                Number.isInteger(id) &&
                id >= 1 &&
                id <= 200;

            if (
                !studentSelect.value ||
                !deviceSelect.value ||
                !validTemplate ||
                !enrollmentComplete
            ) {
                event.preventDefault();

                alert(
                    'Please select a student and device, then successfully enroll a fingerprint before saving.'
                );
            }
        });

        if (!('serial' in navigator)) {

            setScannerState(
                'error',
                'Web Serial Not Supported',
                'Use Google Chrome or Microsoft Edge on your computer.',
                'Unsupported Browser'
            );

        } else {

            setScannerState(
                'disconnected',
                'Scanner Not Connected',
                'Connect the ESP32 to begin fingerprint registration.',
                'Waiting for Connection'
            );
        }

        updateButtons();
        updateSaveButton();
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT MODE: ADMIN AUTHORIZATION
    |--------------------------------------------------------------------------
    */

    if (isEditing && !isAuthorized) {

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        const overlay = document.getElementById('adminAuthorizationOverlay');

        if (!overlay) return;

        const passwordInput = document.getElementById('administratorPassword');
        const togglePasswordButton = document.getElementById('toggleAuthorizationPassword');
        const passwordIcon = document.getElementById('authorizationPasswordIcon');
        const authorizeButton = document.getElementById('authorizeFingerprintButton');
        const authorizeButtonText = document.getElementById('authorizeButtonText');
        const authorizationError = document.getElementById('authorizationError');
        const cancelButton = document.getElementById('cancelAuthorization');

        const fingerprintFields = document.getElementById('fingerprintFormFields');
        const authorizationSuccess = document.getElementById('authorizationSuccess');
        const authorizationLocked = document.getElementById('authorizationLocked');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        // This URL is only generated for edit mode.
        const authorizationUrl = @json($authorizationUrl);

        const fingerprintIndexUrl = @json(route('fingerprints.index'));

        let authorizationInProgress = false;

        function showError(message) {
            authorizationError.textContent = message;
            authorizationError.classList.add('show');
        }

        function clearError() {
            authorizationError.textContent = '';
            authorizationError.classList.remove('show');
        }

        setTimeout(function () {
            passwordInput.focus();
        }, 100);

        passwordInput.addEventListener('input', clearError);

        togglePasswordButton.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            passwordIcon.className = isPassword
                ? 'bi bi-eye-slash'
                : 'bi bi-eye';

            togglePasswordButton.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );
        });

        cancelButton.addEventListener('click', function () {
            window.location.href = fingerprintIndexUrl;
        });

        async function authorizeFingerprintEditing() {

            if (authorizationInProgress) return;

            clearError();

            const password = passwordInput.value;

            if (!password.trim()) {
                showError('Please enter your administrator password.');
                passwordInput.focus();
                return;
            }

            if (!csrfToken) {
                showError('Security token is missing. Please refresh the page and try again.');
                return;
            }

            if (!authorizationUrl) {
                showError('The authorization URL is unavailable. Please reload the edit page.');
                return;
            }

            authorizationInProgress = true;
            authorizeButton.disabled = true;

            authorizeButtonText.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';

            try {

                const response = await fetch(authorizationUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        password: password
                    })
                });

                const result = await response.json().catch(() => ({}));

                if (!response.ok || !result.authorized) {
                    throw new Error(
                        result.message || 'Administrator authorization failed.'
                    );
                }

                fingerprintFields.disabled = false;

                overlay.remove();

                authorizationLocked.classList.remove('show');
                authorizationSuccess.classList.add('show');

                passwordInput.value = '';

            } catch (error) {

                showError(
                    error.message || 'Unable to verify administrator password.'
                );

                passwordInput.value = '';
                passwordInput.focus();

            } finally {

                authorizationInProgress = false;

                if (document.body.contains(authorizeButton)) {
                    authorizeButton.disabled = false;
                    authorizeButtonText.innerHTML =
                        '<i class="bi bi-unlock me-1"></i>Authorize';
                }
            }
        }

        authorizeButton.addEventListener(
            'click',
            authorizeFingerprintEditing
        );

        passwordInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                authorizeFingerprintEditing();
            }
        });
    }

});
</script>
@endpush