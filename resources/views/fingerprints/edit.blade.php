
@extends('layouts.app')

@section('title', 'Edit Fingerprint')
@section('page-heading', 'Edit Fingerprint')

@section('content')

@php
    $isAuthorized = (bool) ($isAuthorized ?? false);
@endphp

<style>
.fingerprint-edit-page {
    max-width: 1100px;
    margin: 0 auto;
}

.fingerprint-hero {
    position: relative;
    overflow: hidden;
    padding: 25px;
    margin-bottom: 22px;
    border-radius: 16px;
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
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 13px;
    background: rgba(255,255,255,.13);
    color: #fff;
    font-size: 22px;
}

.fingerprint-hero h3 {
    font-size: 20px;
}

.fingerprint-hero-description {
    margin: 0;
    color: rgba(255,255,255,.72);
    font-size: 13px;
}

.fingerprint-breadcrumb {
    font-size: 13px;
    color: #888;
}

.fingerprint-breadcrumb a {
    color: #e87924;
}

.fingerprint-card {
    overflow: hidden;
    margin-bottom: 22px;
    border: 1px solid #ececec;
    border-radius: 15px;
    background: var(--bs-body-bg, #fff);
}

.fingerprint-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.fingerprint-section-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 19px;
}

.fingerprint-section-icon.orange {
    color: #e87924;
    background: rgba(232,121,36,.10);
}

.fingerprint-section-icon.green {
    color: #198754;
    background: rgba(25,135,84,.10);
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

.fingerprint-edit-page .form-label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 650;
    color: var(--bs-body-color);
}

.fingerprint-edit-page .form-control,
.fingerprint-edit-page .form-select {
    min-height: 42px;
    border: 1px solid #dedede;
    border-radius: 9px;
    font-size: 13px;
    box-shadow: none;
}

.fingerprint-edit-page .form-control:focus,
.fingerprint-edit-page .form-select:focus {
    border-color: #e87924;
    box-shadow: 0 0 0 3px rgba(232,121,36,.10);
}

.fingerprint-hint {
    margin-top: 7px;
    color: #888;
    font-size: 12px;
    line-height: 1.5;
}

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

.fingerprint-edit-page .btn-cancel {
    color: #555;
    background: #fff;
    border: 1px solid #dedede;
}

.fingerprint-edit-page .btn-submit {
    color: #fff;
    background: #e87924;
    border: 1px solid #e87924;
}

.fingerprint-edit-page .btn-submit:hover {
    color: #fff;
    background: #d96b18;
    border-color: #d96b18;
}

/* Locked form */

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

/* Authorization popup */

.admin-authorization-overlay {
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

.authorization-title {
    margin: 0 0 8px;
    font-size: 19px;
    font-weight: 750;
    color: var(--bs-body-color);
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

.authorization-locked {
    display: none;
    padding: 12px 15px;
    margin-bottom: 18px;
    border: 1px solid rgba(232,121,36,.2);
    border-radius: 10px;
    background: rgba(232,121,36,.07);
    color: var(--bs-body-color);
    font-size: 12px;
}

.authorization-locked.show {
    display: block;
}

.authorization-locked i {
    color: #e87924;
    margin-right: 7px;
}

.authorization-success {
    display: none;
    padding: 11px 14px;
    margin-bottom: 18px;
    border: 1px solid rgba(25,135,84,.2);
    border-radius: 10px;
    background: rgba(25,135,84,.07);
    color: #198754;
    font-size: 12px;
}

.authorization-success.show {
    display: block;
}

@media (max-width: 767px) {
    .fingerprint-hero {
        padding: 25px;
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

@media (max-width: 400px) {
    .fingerprint-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .fingerprint-form-actions .btn {
        width: 100%;
    }

    .authorization-modal-actions {
        flex-direction: column-reverse;
    }
}
</style>

<div class="fingerprint-edit-page">

    <div class="fingerprint-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="fingerprint-hero-icon">
                <i class="bi bi-fingerprint"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    Edit Fingerprint Mapping
                </h3>

                <p class="fingerprint-hero-description">
                    Update the student assignment, ESP32 device, or registered fingerprint slot.
                </p>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="fingerprint-breadcrumb">
            <a href="{{ route('fingerprints.index') }}" class="text-decoration-none">
                Fingerprints
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                Edit Mapping
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-fingerprint me-1" style="color:#e87924;"></i>
            AS608 Fingerprint Sensor
        </span>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle me-2"></i>
                Please review the following errors.
            </div>

            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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

    <form
        method="POST"
        action="{{ route('fingerprints.update', $fingerprint) }}"
        id="fingerprintEditForm"
    >
        @csrf
        @method('PUT')

        <fieldset
            id="fingerprintFormFields"
            class="fingerprint-fieldset"
            {{ $isAuthorized ? '' : 'disabled' }}
        >

            <div class="fingerprint-card">

                <div class="fingerprint-card-header">
                    <div class="fingerprint-section-icon orange">
                        <i class="bi bi-fingerprint"></i>
                    </div>

                    <div>
                        <h6 class="fingerprint-card-title">Fingerprint Information</h6>
                        <p class="fingerprint-card-subtitle">
                            Review and update the existing fingerprint registration details.
                        </p>
                    </div>
                </div>

                <div class="fingerprint-card-body">
                    <div class="row g-4">

                        <div class="col-12">
                            <label for="student_id" class="form-label">
                                Student <span class="text-danger">*</span>
                            </label>

                            <select
                                name="student_id"
                                id="student_id"
                                class="form-select"
                                required
                            >
                                <option value="">Select Student</option>

                                @foreach ($students as $student)
                                    <option
                                        value="{{ $student->id }}"
                                        @selected(old('student_id', $fingerprint->student_id) == $student->id)
                                    >
                                        {{ $student->student_id }} — {{ $student->full_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('student_id')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="fingerprint-hint">
                                Select the student assigned to this fingerprint template.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="device_id" class="form-label">
                                ESP32 Device <span class="text-danger">*</span>
                            </label>

                            <select
                                name="device_id"
                                id="device_id"
                                class="form-select"
                                required
                            >
                                <option value="">Select ESP32 Device</option>

                                @foreach ($devices as $device)
                                    <option
                                        value="{{ $device->device_id }}"
                                        @selected(old('device_id', $fingerprint->device_id) == $device->device_id)
                                    >
                                        {{ $device->name }} ({{ $device->device_id }})
                                    </option>
                                @endforeach
                            </select>

                            @error('device_id')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="fingerprint-hint">
                                Choose the ESP32 controller connected to the biometric reader.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="template_id" class="form-label">
                                AS608 Template Slot ID <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="template_id"
                                id="template_id"
                                min="1"
                                max="200"
                                class="form-control"
                                value="{{ old('template_id', $fingerprint->template_id) }}"
                                required
                            >

                            @error('template_id')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="fingerprint-hint">
                                Enter the existing fingerprint template slot stored in the AS608 sensor.
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="fingerprint-card">

                <div class="fingerprint-card-header">
                    <div class="fingerprint-section-icon green">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <div>
                        <h6 class="fingerprint-card-title">Fingerprint Mapping Notes</h6>
                        <p class="fingerprint-card-subtitle">
                            Important details before saving changes to this biometric record.
                        </p>
                    </div>
                </div>

                <div class="fingerprint-card-body">
                    <div class="fingerprint-info">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fingerprint-info-icon">
                                <i class="bi bi-fingerprint"></i>
                            </div>

                            <div>
                                <div class="fw-bold mb-1" style="font-size:13px;color:#e87924;">
                                    Database Mapping vs. Sensor Memory
                                </div>

                                <div class="text-muted" style="font-size:13px;">
                                    Changing the template slot ID here updates the Laravel fingerprint mapping.
                                    It does not move or rename the actual fingerprint stored inside the AS608 sensor.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fingerprint-form-actions">
                    <a href="{{ route('fingerprints.index') }}" class="btn btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-submit">
                        <i class="bi bi-check-circle"></i>
                        Save Changes
                    </button>
                </div>

            </div>

        </fieldset>
    </form>

</div>

@if (!$isAuthorized)
    <div
        class="admin-authorization-overlay"
        id="adminAuthorizationOverlay"
        role="dialog"
        aria-modal="true"
        aria-labelledby="authorizationTitle"
    >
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

                    <button
                        type="button"
                        class="authorization-password-toggle"
                        id="toggleAuthorizationPassword"
                        aria-label="Show password"
                    >
                        <i class="bi bi-eye" id="authorizationPasswordIcon"></i>
                    </button>
                </div>

                <div
                    class="authorization-error"
                    id="authorizationError"
                    role="alert"
                ></div>
            </div>

            <div class="authorization-modal-actions">
                <button
                    type="button"
                    class="authorization-cancel"
                    id="cancelAuthorization"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    class="authorization-submit"
                    id="authorizeFingerprintButton"
                >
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
    | Fingerprint Edit Authorization
    |--------------------------------------------------------------------------
    */

    const overlay = document.getElementById(
        'adminAuthorizationOverlay'
    );

    if (!overlay) {
        return;
    }

    const passwordInput = document.getElementById(
        'administratorPassword'
    );

    const togglePasswordButton = document.getElementById(
        'toggleAuthorizationPassword'
    );

    const passwordIcon = document.getElementById(
        'authorizationPasswordIcon'
    );

    const authorizeButton = document.getElementById(
        'authorizeFingerprintButton'
    );

    const authorizeButtonText = document.getElementById(
        'authorizeButtonText'
    );

    const authorizationError = document.getElementById(
        'authorizationError'
    );

    const cancelButton = document.getElementById(
        'cancelAuthorization'
    );

    const fingerprintFields = document.getElementById(
        'fingerprintFormFields'
    );

    const authorizationSuccess = document.getElementById(
        'authorizationSuccess'
    );

    const authorizationLocked = document.getElementById(
        'authorizationLocked'
    );

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content');

    const authorizationUrl = @json(
        route('fingerprints.authorize-edit', $fingerprint)
    );

    const fingerprintIndexUrl = @json(
        route('fingerprints.index')
    );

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
        if (authorizationInProgress) {
            return;
        }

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

});
</script>
@endpush
