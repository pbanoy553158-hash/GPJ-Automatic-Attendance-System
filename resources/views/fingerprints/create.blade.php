
@extends('layouts.app')

@section('title', 'Add Fingerprint')
@section('page-heading', 'Add Fingerprint')

@section('content')

<style>
    .fingerprint-page {
        max-width: 1100px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    /* PAGE HERO */
    .fingerprint-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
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

    .fingerprint-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        margin: 0;
    }

    /* BREADCRUMB */
    .fingerprint-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    /* FORM CARDS */
    .fingerprint-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .fingerprint-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .fingerprint-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .fingerprint-section-icon.orange {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .fingerprint-section-icon.green {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .fingerprint-section-icon.gray {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .fingerprint-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .fingerprint-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .fingerprint-card-body {
        padding: 24px;
    }

    /* FORM CONTROLS */
    .fingerprint-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #555;
    }

    .fingerprint-page .form-control,
    .fingerprint-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .fingerprint-page .form-control:focus,
    .fingerprint-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .fingerprint-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .fingerprint-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    /* ENROLLMENT INSTRUCTIONS */
    .fingerprint-info {
        border: 1px solid rgba(232,121,36,.20);
        background: rgba(232,121,36,.055);
        border-radius: 12px;
        padding: 17px;
    }

    .fingerprint-info-heading {
        color: #e87924;
        font-size: 13px;
        font-weight: 700;
    }

    .fingerprint-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 15px;
    }

    .fingerprint-step-number {
        width: 27px;
        height: 27px;
        border-radius: 50%;
        background: rgba(232,121,36,.12);
        color: #e87924;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .fingerprint-step-title {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 3px;
    }

    .fingerprint-step-description {
        font-size: 13px;
        color: #888;
        line-height: 1.5;
    }

    /* VALIDATION */
    .fingerprint-page .alert {
        font-size: 13px;
    }

    .fingerprint-page .alert ul {
        line-height: 1.7;
    }

    /* FORM ACTIONS */
    .fingerprint-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: #fff;
    }

    .fingerprint-form-actions .btn {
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

    .fingerprint-page .btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .fingerprint-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
    }

    .fingerprint-page .btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .fingerprint-page .btn-submit:hover {
        color: #fff;
        background: #d96b18;
        border-color: #d96b18;
    }

    @media (max-width: 767px) {
        .fingerprint-hero {
            padding: 21px;
        }

        .fingerprint-card-body {
            padding: 18px;
        }

        .fingerprint-card-header {
            padding: 16px 18px;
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
    }
</style>

<div class="fingerprint-page">

    {{-- PAGE HEADER --}}
    <div class="fingerprint-hero">

        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">

            <div class="fingerprint-hero-icon">
                <i class="bi bi-fingerprint"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    Register Fingerprint
                </h3>

                <p class="fingerprint-hero-description">
                    Assign an AS608 fingerprint template to a registered student.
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
                New Registration
            </span>

        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">

            <i class="bi bi-shield-check me-1" style="color:#e87924;"></i>
            AS608 Sensor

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

    <form method="POST" action="{{ route('fingerprints.store') }}">

        @csrf

        {{-- SECTION 1: FINGERPRINT MAPPING DETAILS --}}
        <div class="fingerprint-card">

            <div class="fingerprint-card-header">

                <div class="fingerprint-section-icon orange">
                    <i class="bi bi-person-badge"></i>
                </div>

                <div>
                    <h6 class="fingerprint-card-title">
                        Fingerprint Mapping Details
                    </h6>

                    <p class="fingerprint-card-subtitle">
                        Connect a student record with a stored biometric template.
                    </p>
                </div>

            </div>

            <div class="fingerprint-card-body">

                <div class="row g-4">

                    {{-- STUDENT --}}
                    <div class="col-12">

                        <label class="form-label">
                            Student <span class="text-danger">*</span>
                        </label>

                        <select
                            name="student_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select student
                            </option>

                            @foreach($students as $student)

                                <option
                                    value="{{ $student->id }}"
                                    @selected((string) old('student_id') === (string) $student->id)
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
                            Select the student whose fingerprint is registered in the sensor.
                        </div>

                    </div>

                    {{-- ESP32 DEVICE --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            ESP32 Device <span class="text-danger">*</span>
                        </label>

                        <select
                            name="device_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select device
                            </option>

                            @foreach($devices as $device)

                                <option
                                    value="{{ $device->device_id }}"
                                    @selected(old('device_id') === $device->device_id)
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
                            Choose the ESP32 connected to the AS608 sensor.
                        </div>

                    </div>

                    {{-- TEMPLATE SLOT --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            AS608 Template Slot ID <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="template_id"
                            class="form-control"
                            min="1"
                            max="65535"
                            step="1"
                            placeholder="Enter sensor slot ID"
                            value="{{ old('template_id') }}"
                            required
                        >

                        @error('template_id')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="fingerprint-hint">
                            Enter the template slot stored inside the AS608 sensor, not the Laravel record ID.
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- SECTION 2: ENROLLMENT INSTRUCTIONS --}}
        <div class="fingerprint-card">

            <div class="fingerprint-card-header">

                <div class="fingerprint-section-icon green">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <h6 class="fingerprint-card-title">
                        Before Saving
                    </h6>

                    <p class="fingerprint-card-subtitle">
                        Follow the biometric registration procedure.
                    </p>
                </div>

            </div>

            <div class="fingerprint-card-body">

                <div class="fingerprint-info">

                    <div class="fingerprint-info-heading">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        Important Enrollment Reminder
                    </div>

                    <p class="mb-3 mt-2" style="font-size:13px;line-height:1.6;">
                        The fingerprint must already be successfully enrolled
                        in the AS608 sensor before you save its mapping.
                    </p>

                    {{-- STEP 1 --}}
                    <div class="fingerprint-step">

                        <div class="fingerprint-step-number">
                            1
                        </div>

                        <div>
                            <div class="fingerprint-step-title">
                                Select the student
                            </div>

                            <div class="fingerprint-step-description">
                                Choose the correct student record in the system.
                            </div>
                        </div>

                    </div>

                    {{-- STEP 2 --}}
                    <div class="fingerprint-step">

                        <div class="fingerprint-step-number">
                            2
                        </div>

                        <div>
                            <div class="fingerprint-step-title">
                                Enroll the fingerprint
                            </div>

                            <div class="fingerprint-step-description">
                                Connect the ESP32 to the computer through USB and use the AS608 sensor
                                to register the student's fingerprint.
                            </div>
                        </div>

                    </div>

                    {{-- STEP 3 --}}
                    <div class="fingerprint-step">

                        <div class="fingerprint-step-number">
                            3
                        </div>

                        <div>
                            <div class="fingerprint-step-title">
                                Enter the template slot ID
                            </div>

                            <div class="fingerprint-step-description">
                                Use the exact template slot number returned by the AS608 sensor.
                            </div>
                        </div>

                    </div>

                    {{-- STEP 4 --}}
                    <div class="fingerprint-step">

                        <div class="fingerprint-step-number">
                            4
                        </div>

                        <div>
                            <div class="fingerprint-step-title">
                                Save the mapping
                            </div>

                            <div class="fingerprint-step-description">
                                Verify that the student, device, and template slot all match.
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="fingerprint-form-actions">

                <a
                    href="{{ route('fingerprints.index') }}"
                    class="btn btn-cancel"
                >
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">

                    <i class="bi bi-fingerprint"></i>
                    Save Fingerprint Mapping

                </button>

            </div>

        </div>

    </form>

</div>

@endsection
