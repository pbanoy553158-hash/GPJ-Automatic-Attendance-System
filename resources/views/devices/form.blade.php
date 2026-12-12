@extends('layouts.app')

@section('title', $isEdit ? 'Edit Device' : 'Register Device')
@section('page-heading', $isEdit ? 'Edit Device' : 'Register Device')

@section('content')

@php
    $editing = (bool) $isEdit;
@endphp

<style>
    .device-form-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    .device-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .device-hero::after {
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

    .device-hero-icon {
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

    .device-hero h3 {
        font-size: 23px;
        font-weight: 750;
    }

    .device-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
    }

    .device-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .device-breadcrumb a {
        color: #e87924;
    }

    .device-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .device-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .device-section-icon {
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

    .device-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .device-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .device-card-body {
        padding: 24px;
    }

    .device-form-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: var(--bs-body-color);
    }

    .device-form-page .form-control,
    .device-form-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .device-form-page .form-control:focus,
    .device-form-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .device-form-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .device-form-page .form-control[readonly] {
        background: #f7f7f7;
        color: #777;
        cursor: not-allowed;
    }

    .device-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .device-info-panel {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        background: #fffaf5;
        border: 1px solid #f3e2d3;
        border-radius: 13px;
    }

    .device-info-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(232,121,36,.11);
        color: #e87924;
        font-size: 18px;
    }

    .device-info-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--bs-body-color);
        margin-bottom: 3px;
    }

    .device-info-description {
        color: #888;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    .device-form-page .alert {
        font-size: 13px;
    }

    .device-form-page .alert ul {
        line-height: 1.7;
    }

    .device-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: var(--bs-body-bg);
    }

    .device-form-actions .btn {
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

    .device-form-page .btn-cancel {
        color: #555;
        background: var(--bs-body-bg);
        border: 1px solid #dedede;
    }

    .device-form-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
    }

    .device-form-page .btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .device-form-page .btn-submit:hover {
        color: #fff;
        background: #d96b18;
        border-color: #d96b18;
    }

    @media (max-width: 767px) {
        .device-hero {
            padding: 21px;
        }

        .device-card-body {
            padding: 18px;
        }

        .device-card-header {
            padding: 16px 18px;
        }

        .device-form-actions {
            padding: 16px 18px;
        }

        .device-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }

    @media (max-width: 400px) {
        .device-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .device-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="device-form-page">

    {{-- PAGE HEADER --}}
    <div class="device-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">

            <div class="device-hero-icon">
                <i class="bi bi-cpu"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit Attendance Device' : 'Register Attendance Device' }}
                </h3>

                <p class="device-hero-description">
                    {{ $editing
                        ? 'Update device information while keeping its registered ID and credentials protected.'
                        : 'Register an ESP32 attendance device and configure its identification details.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">

        <div class="device-breadcrumb">
            <a href="{{ route('admin.devices.index') }}" class="text-decoration-none">
                Device Management
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit Device' : 'New Registration' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-shield-lock me-1" style="color:#e87924;"></i>
            Device Credentials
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
            ? route('admin.devices.update', $device)
            : route('admin.devices.store') }}"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- SECTION 1: DEVICE IDENTIFICATION --}}
        <div class="device-card">

            <div class="device-card-header">

                <div class="device-section-icon">
                    <i class="bi bi-upc-scan"></i>
                </div>

                <div>
                    <h6 class="device-card-title">Device Identification</h6>

                    <p class="device-card-subtitle">
                        Configure the unique identifier used to recognize the attendance device
                    </p>
                </div>

            </div>

            <div class="device-card-body">

                <div class="row g-4">

                    {{-- DEVICE ID --}}
                    <div class="col-12">

                        <label for="device_id" class="form-label">
                            Device ID
                            @unless($editing)
                                <span class="text-danger">*</span>
                            @endunless
                        </label>

                        @unless($editing)

                            <input
                                type="text"
                                id="device_id"
                                name="device_id"
                                value="{{ old('device_id', $device->device_id) }}"
                                class="form-control @error('device_id') is-invalid @enderror"
                                placeholder="e.g. ESP32-ATTENDANCE-01"
                                maxlength="255"
                                required
                            >

                            @error('device_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="device-hint">
                                <i class="bi bi-info-circle me-1"></i>
                                This must exactly match the device ID configured in the ESP32 firmware.
                            </div>

                        @else

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $device->device_id }}"
                                readonly
                            >

                            <div class="device-hint">
                                <i class="bi bi-lock me-1"></i>
                                Device ID cannot be changed after registration.
                            </div>

                        @endunless

                    </div>

                </div>

            </div>

        </div>

        {{-- SECTION 2: DEVICE DETAILS --}}
        <div class="device-card">

            <div class="device-card-header">

                <div class="device-section-icon">
                    <i class="bi bi-pc-display-horizontal"></i>
                </div>

                <div>
                    <h6 class="device-card-title">Device Details</h6>

                    <p class="device-card-subtitle">
                        Provide the device name, hardware model, and assigned location
                    </p>
                </div>

            </div>

            <div class="device-card-body">

                <div class="row g-4">

                    {{-- DEVICE NAME --}}
                    <div class="col-12">

                        <label for="name" class="form-label">
                            Device Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $device->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="e.g. Classroom 202 Attendance Scanner"
                            maxlength="255"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- MODEL --}}
                    <div class="col-12 col-md-6">

                        <label for="model" class="form-label">
                            Device Model
                        </label>

                        <input
                            type="text"
                            id="model"
                            name="model"
                            value="{{ old('model', $device->model) }}"
                            class="form-control @error('model') is-invalid @enderror"
                            placeholder="e.g. ESP32 DOIT DevKit V1"
                            maxlength="255"
                        >

                        @error('model')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="device-hint">
                            Optional hardware model or device type.
                        </div>

                    </div>

                    {{-- LOCATION --}}
                    <div class="col-12 col-md-6">

                        <label for="location" class="form-label">
                            Assigned Location
                        </label>

                        <input
                            type="text"
                            id="location"
                            name="location"
                            value="{{ old('location', $device->location) }}"
                            class="form-control @error('location') is-invalid @enderror"
                            placeholder="e.g. Classroom 202"
                            maxlength="255"
                        >

                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="device-hint">
                            Optional classroom or installation location.
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- SECTION 3: DEVICE SECURITY INFORMATION --}}
        <div class="device-card">

            <div class="device-card-header">

                <div class="device-section-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <h6 class="device-card-title">Device Security</h6>

                    <p class="device-card-subtitle">
                        Important information about device authentication and credentials
                    </p>
                </div>

            </div>

            <div class="device-card-body">

                <div class="device-info-panel">

                    <div class="device-info-icon">
                        <i class="bi bi-key-fill"></i>
                    </div>

                    <div>
                        <div class="device-info-title">
                            {{ $editing ? 'Protected Device Credentials' : 'One-Time Device Token' }}
                        </div>

                        <p class="device-info-description">
                            @if($editing)
                                The device ID and authentication credentials are protected and cannot
                                be modified through this form. Use the device management page to
                                rotate the device token when necessary.
                            @else
                                A secure authentication token will be generated after registration
                                and displayed only once. Copy and securely store the token because
                                it is required by the ESP32 device to authenticate with the attendance server.
                            @endif
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="device-card">

            <div class="device-form-actions">

                <a href="{{ route('admin.devices.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-check-circle"></i>
                    {{ $editing ? 'Save Changes' : 'Register Device' }}
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
