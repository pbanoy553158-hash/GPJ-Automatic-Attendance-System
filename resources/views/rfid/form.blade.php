@extends('layouts.app')

@section('title', ($isEdit ?? false) ? 'Edit RFID Card' : 'Register RFID Card')
@section('page-heading', ($isEdit ?? false) ? 'Edit RFID Card' : 'Register RFID Card')

@section('content')

@php
    $card = $card ?? new \App\Models\RfidCard();

    $editing = (bool) ($isEdit ?? $card->exists);
    $isAuthorized = $editing && (bool) ($isAuthorized ?? false);

    $students = $students ?? collect();

    $selectedStudent = old(
        'student_id',
        $card->student_id ?? request('student_id')
    );

    $currentUid = old('uid', $card->uid ?? '');

    /*
    |--------------------------------------------------------------------------
    | Generate the authorization URL only for an existing RFID record.
    | This prevents a missing {rfid} parameter on the Create page.
    |--------------------------------------------------------------------------
    */
    $authorizationUrl = $editing
        ? route('rfid.authorize-edit', ['rfid' => $card->getRouteKey()])
        : null;
@endphp

<style>
.rfid-page {
    max-width: 1100px;
    margin: 0 auto;
}

/* PAGE HERO */

.rfid-hero {
    position: relative;
    overflow: hidden;
    padding: 28px;
    margin-bottom: 22px;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(120deg, #172033, #263b59);
}

.rfid-hero::after {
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

/* HERO ICON */

.rfid-hero-icon {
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

.rfid-hero h3 {
    font-size: 23px;
    font-weight: 750;
}

.rfid-hero-description {
    margin: 0;
    color: rgba(255,255,255,.72);
    font-size: 13px;
}

/* BREADCRUMB */

.rfid-breadcrumb {
    font-size: 12px;
    color: var(--bs-secondary-color);
}

.rfid-breadcrumb a {
    color: #e87924;
}

/* MAIN CARDS */

.rfid-card {
    overflow: hidden;
    margin-bottom: 22px;
    border: 1px solid #ececec;
    border-radius: 16px;
    background: var(--bs-body-bg);
    box-shadow: 0 3px 14px rgba(0,0,0,.035);
}

.rfid-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px 22px;
    border-bottom: 1px solid #eeeeee;
}

/* SECTION ICON */

.rfid-section-icon {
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

.rfid-card-title {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 700;
}

.rfid-card-subtitle {
    margin: 0;
    color: #888;
    font-size: 13px;
}

.rfid-card-body {
    padding: 24px;
}

/* FORM FIELDS */

.rfid-page .form-label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 650;
    color: var(--bs-body-color);
}

.rfid-page .form-control,
.rfid-page .form-select {
    min-height: 42px;
    border: 1px solid #dedede;
    border-radius: 9px;
    font-size: 13px;
    box-shadow: none;
}

.rfid-page .form-control:focus,
.rfid-page .form-select:focus {
    border-color: #e87924;
    box-shadow: 0 0 0 3px rgba(232,121,36,.10);
}

.rfid-hint {
    margin-top: 7px;
    color: #888;
    font-size: 12px;
    line-height: 1.5;
}

/* RFID SCANNER */

.rfid-scanner-panel {
    padding: 20px;
    border: 1px solid #eee;
    border-radius: 13px;
}

.rfid-scanner-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.rfid-scanner-status.disconnected {
    color: #6c757d;
    background: rgba(108,117,125,.10);
}

.rfid-scanner-status.connected {
    color: #198754;
    background: rgba(25,135,84,.10);
}

.rfid-scanner-status.scanning {
    color: #e87924;
    background: rgba(232,121,36,.10);
}

.rfid-scanner-status.error {
    color: #dc3545;
    background: rgba(220,53,69,.10);
}

.rfid-scanner-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.rfid-scanner-display {
    min-height: 110px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    margin-top: 17px;
    border: 1px dashed #dedede;
    border-radius: 12px;
    background: #fafafa;
    text-align: center;
}

.rfid-scanner-display .scan-display-icon {
    margin-bottom: 8px;
    color: #e87924;
    font-size: 30px;
}

.scan-display-text {
    color: #555;
    font-size: 13px;
    font-weight: 600;
}

.scan-display-subtext {
    margin-top: 5px;
    color: #888;
    font-size: 12px;
}

.rfid-scanner-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.rfid-scanner-controls button {
    min-height: 42px;
    padding: 0 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.rfid-scan-btn,
.rfid-submit {
    color: #fff;
    background: #e87924;
    border: 1px solid #e87924;
}

.rfid-scan-btn:hover,
.rfid-submit:hover {
    color: #fff;
    background: #d96b18;
    border-color: #d96b18;
}

.rfid-scan-btn.stop {
    color: #fff;
    background: #dc3545;
    border-color: #dc3545;
}

.rfid-scan-btn.stop:hover {
    background: #bb2d3b;
    border-color: #bb2d3b;
}

.rfid-scanner-controls button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.rfid-uid-display {
    color: #198754;
    font-size: 20px;
    font-weight: 750;
    letter-spacing: 2px;
    word-break: break-all;
}

/* INFORMATION PANEL */

.rfid-info {
    padding: 20px;
    border: 1px solid rgba(232,121,36,.20);
    border-radius: 12px;
    background: rgba(232,121,36,.055);
}

.rfid-scan-icon {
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

/* FORM ACTIONS */

.rfid-form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 22px;
    border-top: 1px solid #eee;
}

.rfid-form-actions .btn {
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

.rfid-page .btn-cancel {
    color: #555;
    background: #fff;
    border: 1px solid #dedede;
}

.rfid-page .btn-submit {
    color: #fff;
    background: #e87924;
    border: 1px solid #e87924;
}

.rfid-page .btn-submit:hover {
    color: #fff;
    background: #d96b18;
    border-color: #d96b18;
}

/* LOCKED FORM */

.rfid-edit-fieldset {
    min-width: 0;
    margin: 0;
    padding: 0;
    border: 0;
}

.rfid-edit-fieldset:disabled {
    opacity: .65;
}

.rfid-edit-fieldset:disabled button,
.rfid-edit-fieldset:disabled input,
.rfid-edit-fieldset:disabled select {
    cursor: not-allowed;
}

/* AUTHORIZATION POPUP */

.rfid-auth-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 18, 22, .72);
    backdrop-filter: blur(5px);
}

.rfid-auth-modal {
    width: 100%;
    max-width: 440px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 18px;
    background: var(--bs-body-bg, #fff);
    box-shadow: 0 24px 80px rgba(0,0,0,.30);
}

.rfid-auth-header {
    padding: 24px 25px 18px;
    text-align: center;
}

.rfid-auth-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border-radius: 17px;
    color: #e87924;
    background: rgba(232,121,36,.12);
    font-size: 25px;
}

.rfid-auth-title {
    margin: 0 0 8px;
    font-size: 19px;
    font-weight: 750;
    color: var(--bs-body-color);
}

.rfid-auth-description {
    margin: 0;
    color: var(--bs-secondary-color, #777);
    font-size: 13px;
    line-height: 1.6;
}

.rfid-auth-body {
    padding: 5px 25px 22px;
}

.rfid-auth-body label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 650;
}

.rfid-auth-password-wrap {
    position: relative;
}

.rfid-auth-password-wrap input {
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

.rfid-auth-password-wrap input:focus {
    border-color: #e87924;
    box-shadow: 0 0 0 3px rgba(232,121,36,.12);
}

.rfid-auth-toggle {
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

.rfid-auth-error {
    display: none;
    margin-top: 10px;
    color: #dc3545;
    font-size: 12px;
    line-height: 1.5;
}

.rfid-auth-error.show {
    display: block;
}

.rfid-auth-actions {
    display: flex;
    gap: 10px;
    padding: 0 25px 24px;
}

.rfid-auth-actions button {
    flex: 1;
    min-height: 43px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 650;
    cursor: pointer;
}

.rfid-auth-cancel {
    border: 1px solid #dedede;
    background: transparent;
    color: var(--bs-body-color, #555);
}

.rfid-auth-submit {
    border: 1px solid #e87924;
    background: #e87924;
    color: #fff;
}

.rfid-auth-submit:hover {
    background: #d96b18;
}

.rfid-auth-submit:disabled {
    opacity: .65;
    cursor: not-allowed;
}

.rfid-auth-locked-message {
    display: none;
    padding: 12px 15px;
    margin-bottom: 18px;
    border: 1px solid rgba(232,121,36,.2);
    border-radius: 10px;
    background: rgba(232,121,36,.07);
    color: var(--bs-body-color);
    font-size: 12px;
}

.rfid-auth-locked-message.show {
    display: block;
}

.rfid-auth-success {
    display: none;
    padding: 11px 14px;
    margin-bottom: 18px;
    border: 1px solid rgba(25,135,84,.2);
    border-radius: 10px;
    background: rgba(25,135,84,.07);
    color: #198754;
    font-size: 12px;
}

.rfid-auth-success.show {
    display: block;
}

/* RESPONSIVE */

@media (max-width: 767px) {
    .rfid-hero {
        padding: 21px;
    }

    .rfid-card-header {
        padding: 16px 18px;
    }

    .rfid-card-body {
        padding: 18px;
    }

    .rfid-form-actions {
        padding: 16px 18px;
    }

    .rfid-form-actions .btn {
        flex: 1;
        padding: 10px 12px;
    }

    .rfid-scanner-controls > button {
        flex: 1;
    }
}

@media (max-width: 400px) {
    .rfid-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .rfid-form-actions .btn {
        width: 100%;
    }

    .rfid-auth-actions {
        flex-direction: column-reverse;
    }
}
</style>

<div class="rfid-page">

    {{-- PAGE HERO --}}
    <div class="rfid-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">

            <div class="rfid-hero-icon">
                <i class="bi bi-credit-card-2-front"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit RFID Card' : 'Register RFID Card' }}
                </h3>

                <p class="rfid-hero-description">
                    {{ $editing
                        ? 'Update the student assignment or card status.'
                        : 'Automatically capture an RFID card using the ESP32 USB connection.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">

        <div class="rfid-breadcrumb">
            <a href="{{ route('rfid.index') }}" class="text-decoration-none">
                RFID Cards
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit Registration' : 'New Registration' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-usb me-1" style="color:#e87924;"></i>
            USB RFID Scanner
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

    {{-- AUTHORIZATION MESSAGES --}}
    <div id="rfid-auth-locked-message"
         class="rfid-auth-locked-message {{ $editing && !$isAuthorized ? 'show' : '' }}">
        <i class="bi bi-lock-fill me-2" style="color:#e87924;"></i>
        This RFID record is locked. Verify your administrator password to edit it.
    </div>

    <div id="rfid-auth-success"
         class="rfid-auth-success {{ $editing && $isAuthorized ? 'show' : '' }}">
        <i class="bi bi-shield-check me-2"></i>
        Administrator authorization verified. You may now edit this RFID card.
    </div>

    {{-- RFID FORM --}}
    <form
        method="POST"
        action="{{ $editing ? route('rfid.update', $card) : route('rfid.store') }}"
        id="rfid-registration-form"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <fieldset
            id="rfid-edit-fields"
            class="rfid-edit-fieldset"
            {{ $editing && !$isAuthorized ? 'disabled' : '' }}
        >

            {{-- RFID REGISTRATION DETAILS --}}
            <div class="rfid-card">

                <div class="rfid-card-header">

                    <div class="rfid-section-icon">
                        <i class="bi bi-credit-card-2-front"></i>
                    </div>

                    <div>
                        <h6 class="rfid-card-title">RFID Registration Details</h6>

                        <p class="rfid-card-subtitle">
                            Select a student and automatically capture their RFID card.
                        </p>
                    </div>

                </div>

                <div class="rfid-card-body">

                    <div class="row g-4">

                        {{-- STUDENT --}}
                        <div class="col-12">

                            <label class="form-label">
                                Student <span class="text-danger">*</span>
                            </label>

                            <select
                                name="student_id"
                                id="rfid-student"
                                class="form-select"
                                required
                            >
                                <option value="">Select student</option>

                                @foreach($students as $student)
                                    <option
                                        value="{{ $student->id }}"
                                        @selected((string) $selectedStudent === (string) $student->id)
                                    >
                                        {{ $student->full_name }} — {{ $student->student_id }}
                                    </option>
                                @endforeach
                            </select>

                            @error('student_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="rfid-hint">
                                Select the student before scanning their RFID card.
                            </div>

                        </div>

                        {{-- RFID UID --}}
                        <div class="col-12">

                            <label class="form-label">
                                RFID Card UID <span class="text-danger">*</span>
                            </label>

                            <input
                                type="hidden"
                                name="uid"
                                id="rfid_uid"
                                value="{{ $currentUid }}"
                                required
                            >

                            <div class="rfid-scanner-panel">

                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                                    <div>
                                        <div class="fw-semibold" style="font-size:13px;">
                                            RFID Scanner Connection
                                        </div>

                                        <div class="rfid-hint mt-1">
                                            Connect the ESP32 through USB to capture the UID.
                                        </div>
                                    </div>

                                    <span id="rfid-connection-status"
                                          class="rfid-scanner-status disconnected">
                                        <span class="rfid-scanner-dot"></span>
                                        Disconnected
                                    </span>

                                </div>

                                <div class="rfid-scanner-display" id="rfid-scanner-display">

                                    <i class="bi bi-credit-card scan-display-icon"
                                       id="rfid-display-icon"></i>

                                    <div class="scan-display-text" id="rfid-display-text">
                                        Scanner not connected
                                    </div>

                                    <div class="scan-display-subtext" id="rfid-display-subtext">
                                        Connect the ESP32 to begin RFID registration.
                                    </div>

                                </div>

                                <div class="rfid-scanner-controls">

                                    <button type="button"
                                            class="rfid-scan-btn"
                                            id="rfid-connect-btn">
                                        <i class="bi bi-usb me-1"></i>
                                        Connect ESP32
                                    </button>

                                    <button type="button"
                                            class="rfid-scan-btn"
                                            id="rfid-start-btn"
                                            disabled>
                                        <i class="bi bi-broadcast me-1"></i>
                                        Start Scanning
                                    </button>

                                    <button type="button"
                                            class="rfid-scan-btn stop"
                                            id="rfid-stop-btn"
                                            disabled>
                                        <i class="bi bi-stop-circle me-1"></i>
                                        Stop Scanning
                                    </button>

                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            id="rfid-disconnect-btn"
                                            style="min-height:42px;border-radius:9px;font-size:13px;"
                                            disabled>
                                        <i class="bi bi-plug me-1"></i>
                                        Disconnect
                                    </button>

                                </div>

                                {{-- CAPTURED UID --}}
                                <div class="mt-4">

                                    <label class="form-label">Captured UID</label>

                                    <div class="border rounded-3 p-3 bg-light">
                                        <div id="rfid-captured-display"
                                             class="rfid-uid-display text-muted"
                                             style="font-size:16px;letter-spacing:1px;">
                                            Awaiting scan
                                        </div>
                                    </div>

                                </div>

                            </div>

                            @error('uid')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                            <div class="rfid-hint">
                                The UID is captured automatically. Manual UID entry is disabled.
                            </div>

                        </div>

                        {{-- CARD STATUS --}}
                        @if($editing)
                            <div class="col-md-6">

                                <label class="form-label">
                                    Card Status <span class="text-danger">*</span>
                                </label>

                                <select name="status" class="form-select" required>

                                    <option value="active"
                                        @selected(old('status', $card->status) === 'active')>
                                        Active
                                    </option>

                                    <option value="inactive"
                                        @selected(old('status', $card->status) === 'inactive')>
                                        Inactive
                                    </option>

                                </select>

                                @error('status')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror

                                <div class="rfid-hint">
                                    Inactive cards must not be accepted for attendance verification.
                                </div>

                            </div>
                        @endif

                    </div>

                </div>
            </div>

            {{-- SCANNING INSTRUCTIONS --}}
            <div class="rfid-card">

                <div class="rfid-card-header">

                    <div class="rfid-section-icon">
                        <i class="bi bi-broadcast"></i>
                    </div>

                    <div>
                        <h6 class="rfid-card-title">RFID Scanning Instructions</h6>

                        <p class="rfid-card-subtitle">
                            Follow these steps to register a student's RFID card.
                        </p>
                    </div>

                </div>

                <div class="rfid-card-body">

                    <div class="rfid-info">

                        <div class="d-flex align-items-center gap-3">

                            <div class="rfid-scan-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>

                            <div>
                                <div class="fw-bold mb-1" style="font-size:13px;color:#e87924;">
                                    Automatic RFID Registration
                                </div>

                                <div class="text-muted" style="font-size:13px;">
                                    The card UID will automatically appear when the card is scanned.
                                </div>
                            </div>

                        </div>

                        <hr class="my-3" style="border-color:rgba(232,121,36,.25);">

                        <div style="font-size:13px;">

                            <div class="fw-semibold mb-3">
                                Registration Steps
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-1-circle-fill text-success me-2"></i>
                                Select the student.
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-2-circle-fill text-success me-2"></i>
                                Connect the ESP32 using USB.
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-3-circle-fill text-success me-2"></i>
                                Wait until the ESP32 is ready, then start scanning.
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-4-circle-fill text-success me-2"></i>
                                Tap the RFID card on the MFRC522.
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-5-circle-fill text-success me-2"></i>
                                Wait for the UID to appear automatically.
                            </div>

                            <div>
                                <i class="bi bi-6-circle-fill text-success me-2"></i>
                                Register the card.
                            </div>

                        </div>

                    </div>

                </div>

                {{-- FORM ACTIONS --}}
                <div class="rfid-form-actions">

                    <a href="{{ route('rfid.index') }}" class="btn btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-submit" id="rfid-submit-btn">
                        <i class="bi bi-check-circle"></i>
                        {{ $editing ? 'Save Changes' : 'Register RFID Card' }}
                    </button>

                </div>

            </div>

        </fieldset>
    </form>

</div>

{{-- ADMIN AUTHORIZATION MODAL --}}
@if($editing && !$isAuthorized)
    <div
        class="rfid-auth-overlay"
        id="rfid-auth-overlay"
        role="dialog"
        aria-modal="true"
        aria-labelledby="rfid-auth-title"
    >

        <div class="rfid-auth-modal">

            <div class="rfid-auth-header">

                <div class="rfid-auth-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <h4 class="rfid-auth-title" id="rfid-auth-title">
                    Admin Authorization Required
                </h4>

                <p class="rfid-auth-description">
                    Enter your administrator password to continue editing this registered credential.
                </p>

            </div>

            <div class="rfid-auth-body">

                <label for="rfid-admin-password">
                    Administrator Password
                </label>

                <div class="rfid-auth-password-wrap">

                    <input
                        type="password"
                        id="rfid-admin-password"
                        autocomplete="current-password"
                        placeholder="Enter your administrator password"
                        required
                    >

                    <button
                        type="button"
                        class="rfid-auth-toggle"
                        id="rfid-auth-toggle"
                        aria-label="Show password"
                    >
                        <i class="bi bi-eye"></i>
                    </button>

                </div>

                <div class="rfid-auth-error" id="rfid-auth-error" role="alert"></div>

            </div>

            <div class="rfid-auth-actions">

                <button
                    type="button"
                    class="rfid-auth-cancel"
                    id="rfid-auth-cancel"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="rfid-auth-submit"
                    id="rfid-auth-submit"
                >
                    <i class="bi bi-unlock me-1"></i>
                    Authorize
                </button>

            </div>

        </div>

    </div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Browser Back/Forward Cache Protection
    |--------------------------------------------------------------------------
    */

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | RFID Edit Authorization
    |--------------------------------------------------------------------------
    */

    const editing = @json($editing);
    const alreadyAuthorized = @json($isAuthorized);

    // This is null on the Create page.
    const authorizationUrl = @json($authorizationUrl);

    const authOverlay = document.getElementById('rfid-auth-overlay');
    const authPassword = document.getElementById('rfid-admin-password');
    const authSubmit = document.getElementById('rfid-auth-submit');
    const authCancel = document.getElementById('rfid-auth-cancel');
    const authToggle = document.getElementById('rfid-auth-toggle');
    const authError = document.getElementById('rfid-auth-error');

    const editFields = document.getElementById('rfid-edit-fields');
    const lockedMessage = document.getElementById('rfid-auth-locked-message');
    const successMessage = document.getElementById('rfid-auth-success');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    let authorizationInProgress = false;

    function showAuthorizationError(message) {
        if (!authError) {
            return;
        }

        authError.textContent = message;
        authError.classList.add('show');
    }

    function clearAuthorizationError() {
        if (!authError) {
            return;
        }

        authError.textContent = '';
        authError.classList.remove('show');
    }

    function unlockRfidForm() {
        if (editFields) {
            editFields.disabled = false;
        }

        if (authOverlay) {
            authOverlay.remove();
        }

        if (lockedMessage) {
            lockedMessage.classList.remove('show');
        }

        if (successMessage) {
            successMessage.classList.add('show');
        }

        if (authPassword) {
            authPassword.value = '';
        }
    }

    if (editing && alreadyAuthorized) {
        unlockRfidForm();
    }

    if (authOverlay && authPassword) {
        setTimeout(function () {
            authPassword.focus();
        }, 100);
    }

    if (authToggle && authPassword) {
        authToggle.addEventListener('click', function () {
            const showing = authPassword.type === 'text';

            authPassword.type = showing ? 'password' : 'text';

            authToggle.innerHTML = showing
                ? '<i class="bi bi-eye"></i>'
                : '<i class="bi bi-eye-slash"></i>';

            authToggle.setAttribute(
                'aria-label',
                showing ? 'Show password' : 'Hide password'
            );
        });
    }

    if (authCancel) {
        authCancel.addEventListener('click', function () {
            window.location.href = @json(route('rfid.index'));
        });
    }

    async function authorizeRfidEditing() {
        if (
            !editing ||
            !authorizationUrl ||
            !authPassword ||
            !authSubmit ||
            authorizationInProgress
        ) {
            return;
        }

        const password = authPassword.value;

        clearAuthorizationError();

        if (!password.trim()) {
            showAuthorizationError('Please enter your administrator password.');
            authPassword.focus();
            return;
        }

        if (!csrfToken) {
            showAuthorizationError('Security token is missing. Refresh the page and try again.');
            return;
        }

        authorizationInProgress = true;

        authSubmit.disabled = true;
        authSubmit.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';

        try {
            const response = await fetch(
                authorizationUrl,
                {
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
                }
            );

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                if (response.status === 401) {
                    throw new Error(
                        'Your login session has expired. Please log in again.'
                    );
                }

                if (response.status === 403) {
                    throw new Error(
                        'Only an administrator can authorize this edit.'
                    );
                }

                throw new Error(
                    data.message || 'Password verification failed. Please try again.'
                );
            }

            if (!data.authorized) {
                throw new Error(
                    data.message || 'Authorization could not be completed.'
                );
            }

            unlockRfidForm();

        } catch (error) {
            showAuthorizationError(
                error.message || 'An unexpected error occurred.'
            );

            authPassword.value = '';
            authPassword.focus();

        } finally {
            authorizationInProgress = false;

            if (authSubmit && document.body.contains(authSubmit)) {
                authSubmit.disabled = false;
                authSubmit.innerHTML =
                    '<i class="bi bi-unlock me-1"></i>Authorize';
            }
        }
    }

    if (authSubmit) {
        authSubmit.addEventListener('click', authorizeRfidEditing);
    }

    if (authPassword) {
        authPassword.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                authorizeRfidEditing();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RFID USB Serial Scanner
    |--------------------------------------------------------------------------
    */

    const connectButton = document.getElementById('rfid-connect-btn');
    const startButton = document.getElementById('rfid-start-btn');
    const stopButton = document.getElementById('rfid-stop-btn');
    const disconnectButton = document.getElementById('rfid-disconnect-btn');

    const statusElement = document.getElementById('rfid-connection-status');
    const displayIcon = document.getElementById('rfid-display-icon');
    const displayText = document.getElementById('rfid-display-text');
    const displaySubtext = document.getElementById('rfid-display-subtext');

    const capturedDisplay = document.getElementById('rfid-captured-display');
    const uidInput = document.getElementById('rfid_uid');
    const studentSelect = document.getElementById('rfid-student');
    const registrationForm = document.getElementById('rfid-registration-form');

    let serialPort = null;
    let reader = null;

    let connected = false;
    let scannerReady = false;
    let scanning = false;
    let readLoopRunning = false;

    let textBuffer = '';

    let readyTimeout = null;
    let scanReadyTimeout = null;

    function setStatus(message, state) {
        statusElement.className = 'rfid-scanner-status ' + state;

        const dot = document.createElement('span');
        dot.className = 'rfid-scanner-dot';

        statusElement.replaceChildren(
            dot,
            document.createTextNode(message)
        );
    }

    function setDisplay(icon, title, subtitle) {
        displayIcon.className = 'bi ' + icon;
        displayText.textContent = title;
        displaySubtext.textContent = subtitle || '';
    }

    function updateButtons() {
        connectButton.disabled = connected;

        startButton.disabled =
            !connected || !scannerReady || scanning;

        stopButton.disabled =
            !connected || !scanning;

        disconnectButton.disabled = !connected;
    }

    function normalizeUID(uid) {
        return String(uid)
            .replace(/[^a-fA-F0-9]/g, '')
            .toUpperCase();
    }

    function isValidUID(uid) {
        return [8, 14, 20].includes(uid.length);
    }

    async function sendCommand(command) {
        if (!connected || !serialPort || !serialPort.writable) {
            throw new Error('ESP32 serial connection is not writable.');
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

    function clearCapturedUID() {
        uidInput.value = '';

        capturedDisplay.textContent = 'Awaiting scan';
        capturedDisplay.classList.remove('text-success');
        capturedDisplay.classList.add('text-muted');
    }

    function captureUID(rawUID) {
        if (!scanning) {
            return;
        }

        const uid = normalizeUID(rawUID);

        if (!isValidUID(uid)) {
            setDisplay(
                'bi-exclamation-circle',
                'Invalid RFID UID',
                'The ESP32 returned an unrecognized UID format.'
            );

            setStatus('Invalid UID', 'error');
            return;
        }

        if (!studentSelect.value) {
            scanning = false;

            sendCommand('RFID_SCAN_STOP').catch(console.error);

            setStatus('Student not selected', 'error');

            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before registering the card.'
            );

            updateButtons();
            return;
        }

        uidInput.value = uid;

        capturedDisplay.textContent = uid;
        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        scanning = false;

        clearTimeout(scanReadyTimeout);

        setStatus('Card captured', 'connected');

        setDisplay(
            'bi-check-circle-fill',
            'RFID card detected',
            'UID successfully captured: ' + uid
        );

        updateButtons();

        sendCommand('RFID_SCAN_STOP').catch(function (error) {
            console.error('Unable to stop RFID registration mode:', error);
        });
    }

    function processLine(line) {
        line = String(line).trim();

        if (!line) {
            return;
        }

        if (
            line === 'SYSTEM_READY' ||
            line === 'SYSTEM READY' ||
            line === 'ESP32_STATUS'
        ) {
            scannerReady = true;

            clearTimeout(readyTimeout);

            setStatus('Connected and ready', 'connected');

            setDisplay(
                'bi-check-circle-fill',
                'ESP32 ready',
                'The scanner is ready. Click Start Scanning.'
            );

            updateButtons();
            return;
        }

        if (line === 'RFID_SCAN_READY') {
            clearTimeout(scanReadyTimeout);

            if (!scanning) {
                return;
            }

            setStatus('Scanning', 'scanning');

            setDisplay(
                'bi-credit-card',
                'Ready to scan',
                'RFID registration mode is active. Tap your card.'
            );

            updateButtons();
            return;
        }

        if (line === 'RFID_SCAN_STOPPED') {
            return;
        }

        if (
            line.startsWith('WIFI:') ||
            line.startsWith('FINGERPRINT:') ||
            line.startsWith('SESSION:') ||
            line.startsWith('MODE:') ||
            line.startsWith('FINGERPRINT_CAPACITY:') ||
            line.startsWith('FINGERPRINT_COUNT:') ||
            line.startsWith('SESSION_STATUS_KNOWN:')
        ) {
            return;
        }

        const match = line.match(
            /^(?:RFID_UID|UID|RFID)\s*[:=]\s*([a-fA-F0-9:\-\s]+)$/i
        );

        if (match && scanning) {
            captureUID(match[1]);
        }
    }

    async function readSerialLoop() {
        if (
            !serialPort ||
            !serialPort.readable ||
            readLoopRunning
        ) {
            return;
        }

        readLoopRunning = true;

        const decoder = new TextDecoder();

        try {
            reader = serialPort.readable.getReader();

            while (connected) {
                const result = await reader.read();

                if (result.done) {
                    break;
                }

                if (!result.value) {
                    continue;
                }

                textBuffer += decoder.decode(result.value, {
                    stream: true
                });

                let newlineIndex;

                while ((newlineIndex = textBuffer.indexOf('\n')) !== -1) {
                    const line = textBuffer
                        .slice(0, newlineIndex)
                        .replace(/\r/g, '')
                        .trim();

                    textBuffer = textBuffer.slice(newlineIndex + 1);

                    processLine(line);
                }
            }
        } catch (error) {
            if (connected) {
                console.error('Serial read error:', error);

                scannerReady = false;
                scanning = false;

                clearTimeout(readyTimeout);
                clearTimeout(scanReadyTimeout);

                setStatus('Serial error', 'error');

                setDisplay(
                    'bi-exclamation-triangle',
                    'Serial communication error',
                    error.message || 'Unable to read from the ESP32.'
                );

                updateButtons();
            }
        } finally {
            if (reader) {
                try {
                    reader.releaseLock();
                } catch (error) {
                    console.warn('Reader release:', error);
                }

                reader = null;
            }

            readLoopRunning = false;
        }
    }

    async function connectESP32() {
        if (!('serial' in navigator)) {
            setStatus('Unsupported browser', 'error');

            setDisplay(
                'bi-exclamation-triangle',
                'Web Serial unavailable',
                'Use Google Chrome or Microsoft Edge.'
            );

            return;
        }

        if (!studentSelect.value) {
            setStatus('Select a student first', 'error');

            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before connecting and scanning.'
            );

            studentSelect.focus();
            return;
        }

        try {
            connectButton.disabled = true;

            setDisplay(
                'bi-usb',
                'Select ESP32 serial port',
                'Choose your ESP32 USB serial device in the browser dialog.'
            );

            serialPort = await navigator.serial.requestPort();

            await serialPort.open({
                baudRate: 115200
            });

            connected = true;
            scannerReady = false;
            scanning = false;
            textBuffer = '';

            setStatus('Connected - initializing', 'scanning');

            setDisplay(
                'bi-hourglass-split',
                'Initializing ESP32',
                'Waiting for the ESP32 startup confirmation.'
            );

            updateButtons();

            readSerialLoop();

            await new Promise(resolve => setTimeout(resolve, 1500));

            if (!connected) {
                return;
            }

            await sendCommand('STATUS');

            clearTimeout(readyTimeout);

            readyTimeout = setTimeout(function () {
                if (!scannerReady && connected) {
                    setStatus('Device not responding', 'error');

                    setDisplay(
                        'bi-exclamation-triangle',
                        'ESP32 did not respond',
                        'Check the firmware, USB cable, baud rate, and serial connection.'
                    );

                    updateButtons();
                }
            }, 15000);

        } catch (error) {
            console.error('ESP32 connection error:', error);

            clearTimeout(readyTimeout);

            connected = false;
            scannerReady = false;
            scanning = false;

            if (reader) {
                try {
                    await reader.cancel();
                } catch (cancelError) {
                    console.warn('Reader cancellation:', cancelError);
                }
            }

            if (serialPort) {
                try {
                    await serialPort.close();
                } catch (closeError) {
                    console.warn('Port close error:', closeError);
                }
            }

            serialPort = null;

            setStatus('Connection failed', 'error');

            setDisplay(
                'bi-exclamation-circle',
                'Unable to connect',
                error.message || 'Check the USB cable and COM port.'
            );

            updateButtons();
        }
    }

    async function startScanning() {
        if (!connected || !serialPort || !scannerReady || scanning) {
            return;
        }

        if (!studentSelect.value) {
            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before scanning.'
            );

            setStatus('Student not selected', 'error');
            studentSelect.focus();

            return;
        }

        clearCapturedUID();

        scanning = true;

        setStatus('Starting scanner', 'scanning');

        setDisplay(
            'bi-hourglass-split',
            'Activating RFID scanner',
            'Waiting for the ESP32 to confirm RFID registration mode.'
        );

        updateButtons();

        try {
            await sendCommand('RFID_SCAN_START');

            clearTimeout(scanReadyTimeout);

            scanReadyTimeout = setTimeout(function () {
                if (scanning) {
                    scanning = false;

                    setStatus('Scanner timeout', 'error');

                    setDisplay(
                        'bi-exclamation-triangle',
                        'ESP32 did not confirm scanning',
                        'No RFID_SCAN_READY response was received. Check the ESP32 firmware.'
                    );

                    updateButtons();
                }
            }, 10000);

        } catch (error) {
            console.error('Unable to start RFID scanning:', error);

            clearTimeout(scanReadyTimeout);

            scanning = false;

            setStatus('Command failed', 'error');

            setDisplay(
                'bi-exclamation-triangle',
                'Unable to start scanner',
                error.message || 'Could not send RFID_SCAN_START.'
            );

            updateButtons();
        }
    }

    async function stopScanning() {
        if (!connected) {
            return;
        }

        scanning = false;

        clearTimeout(scanReadyTimeout);

        try {
            await sendCommand('RFID_SCAN_STOP');
        } catch (error) {
            console.error('Unable to stop scanner:', error);
        }

        setStatus('Connected and ready', 'connected');

        setDisplay(
            'bi-stop-circle',
            'Scanning stopped',
            'Click Start Scanning to scan another card.'
        );

        updateButtons();
    }

    async function disconnectESP32() {
        if (!connected && !serialPort) {
            return;
        }

        scanning = false;
        scannerReady = false;

        clearTimeout(readyTimeout);
        clearTimeout(scanReadyTimeout);

        const portToClose = serialPort;

        setStatus('Disconnecting', 'disconnected');

        updateButtons();

        if (connected && portToClose) {
            try {
                await sendCommand('RFID_SCAN_STOP');
            } catch (error) {
                console.warn('Could not send stop command:', error);
            }
        }

        connected = false;

        try {
            if (reader) {
                await reader.cancel();
            }
        } catch (error) {
            console.warn('Reader cancellation:', error);
        }

        for (let attempt = 0; attempt < 30 && readLoopRunning; attempt++) {
            await new Promise(resolve => setTimeout(resolve, 100));
        }

        try {
            if (portToClose) {
                await portToClose.close();
            }
        } catch (error) {
            console.warn('Serial port close:', error);
        }

        serialPort = null;
        reader = null;
        textBuffer = '';

        setStatus('Disconnected', 'disconnected');

        setDisplay(
            'bi-usb',
            'Scanner disconnected',
            'Connect the ESP32 again to continue.'
        );

        updateButtons();
    }

    connectButton.addEventListener('click', connectESP32);
    startButton.addEventListener('click', startScanning);
    stopButton.addEventListener('click', stopScanning);
    disconnectButton.addEventListener('click', disconnectESP32);

    studentSelect.addEventListener('change', function () {
        if (scanning) {
            stopScanning();
        }

        clearCapturedUID();

        setDisplay(
            connected
                ? (scannerReady ? 'bi-credit-card' : 'bi-hourglass-split')
                : 'bi-usb',
            connected
                ? (scannerReady ? 'Ready to scan' : 'ESP32 initializing')
                : 'Scanner not connected',
            connected
                ? 'Select a student and click Start Scanning.'
                : 'Connect the ESP32 to begin RFID registration.'
        );
    });

    registrationForm.addEventListener('submit', function (event) {
        if (!studentSelect.value) {
            event.preventDefault();
            alert('Please select a student.');
            studentSelect.focus();
            return;
        }

        const uid = normalizeUID(uidInput.value);

        if (!uid || !isValidUID(uid)) {
            event.preventDefault();
            alert('Please scan an RFID card before submitting.');
            return;
        }

        uidInput.value = uid;

        scanning = false;

        clearTimeout(readyTimeout);
        clearTimeout(scanReadyTimeout);

        if (connected) {
            sendCommand('RFID_SCAN_STOP').catch(function (error) {
                console.warn('Could not stop RFID scanner:', error);
            });
        }
    });

    updateButtons();

    const existingUID = @json($currentUid);

    if (existingUID) {
        capturedDisplay.textContent = existingUID;

        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        setDisplay(
            'bi-credit-card',
            'Existing RFID UID',
            'Scan another card to replace the existing UID.'
        );
    }

});
</script>
@endpush