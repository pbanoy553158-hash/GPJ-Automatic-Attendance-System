
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit RFID Card' : 'Register RFID Card')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit RFID Card' : 'Register RFID Card')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    $selectedStudent = old(
        'student_id',
        $card->student_id ?: request('student_id')
    );
@endphp

<style>
    .rfid-page {
        max-width: 1100px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    /* PAGE HERO */
    .rfid-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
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

    .rfid-hero-icon {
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

    .rfid-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        margin: 0;
    }

    /* BREADCRUMB */
    .rfid-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    /* FORM CARDS */
    .rfid-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .rfid-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .rfid-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .rfid-section-icon.orange {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .rfid-section-icon.green {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .rfid-section-icon.gray {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .rfid-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .rfid-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .rfid-card-body {
        padding: 24px;
    }

    /* FORM CONTROLS */
    .rfid-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #555;
    }

    .rfid-page .form-control,
    .rfid-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .rfid-page .input-group-text {
        min-height: 42px;
        border-radius: 9px 0 0 9px;
        background: #fafafa;
        font-size: 13px;
        border-color: #dedede;
    }

    .rfid-page .input-group > .form-control {
        border-radius: 0 9px 9px 0;
    }

    .rfid-page .form-control:focus,
    .rfid-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .rfid-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .rfid-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    /* SCANNING GUIDE */
    .rfid-info {
        border: 1px solid rgba(232,121,36,.20);
        background: rgba(232,121,36,.055);
        border-radius: 12px;
        padding: 17px;
    }

    .rfid-scan-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(232,121,36,.10);
        color: #e87924;
        border-radius: 13px;
        font-size: 25px;
        flex-shrink: 0;
    }

    /* VALIDATION */
    .rfid-page .alert {
        font-size: 13px;
    }

    .rfid-page .alert ul {
        line-height: 1.7;
    }

    /* FORM ACTIONS */
    .rfid-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: #fff;
    }

    .rfid-form-actions .btn {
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

    .rfid-page .btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .rfid-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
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

    @media (max-width: 767px) {
        .rfid-hero {
            padding: 21px;
        }

        .rfid-card-body {
            padding: 18px;
        }

        .rfid-card-header {
            padding: 16px 18px;
        }

        .rfid-form-actions {
            padding: 16px 18px;
        }

        .rfid-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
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
    }
</style>

<div class="rfid-page">

    {{-- PAGE HEADER --}}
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
                        : 'Assign an RFID card to a registered student.' }}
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

            <i class="bi bi-wifi me-1" style="color:#e87924;"></i>
            MFRC522 Reader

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
            ? route('rfid.update', $card)
            : route('rfid.store') }}"
    >

        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- SECTION 1: RFID REGISTRATION DETAILS --}}
        <div class="rfid-card">

            <div class="rfid-card-header">

                <div class="rfid-section-icon orange">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>

                <div>
                    <h6 class="rfid-card-title">
                        RFID Registration Details
                    </h6>

                    <p class="rfid-card-subtitle">
                        Assign the RFID card identifier to a student record.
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
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select student
                            </option>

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
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="rfid-hint">
                            Select the student who will use this RFID card for attendance.
                        </div>

                    </div>

                    {{-- RFID UID --}}
                    <div class="col-12">

                        <label class="form-label">
                            RFID Card UID <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-upc-scan" style="color:#e87924;"></i>
                            </span>

                            <input
                                type="text"
                                name="uid"
                                id="rfid_uid"
                                class="form-control"
                                required
                                autocomplete="off"
                                spellcheck="false"
                                placeholder="Scan or enter RFID card UID"
                                value="{{ old('uid', $card->uid) }}"
                            >

                        </div>

                        @error('uid')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="rfid-hint">
                            Present the RFID card to the MFRC522 reader or enter its UID manually.
                            The backend should normalize the UID before saving.
                        </div>

                    </div>

                    {{-- STATUS --}}
                    @if($editing)

                        <div class="col-md-6">

                            <label class="form-label">
                                Card Status <span class="text-danger">*</span>
                            </label>

                            <select
                                name="status"
                                class="form-select"
                                required
                            >

                                <option
                                    value="active"
                                    @selected(old('status', $card->status) === 'active')
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    @selected(old('status', $card->status) === 'inactive')
                                >
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="rfid-hint">
                                Inactive cards must not be accepted for attendance verification.
                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- SECTION 2: RFID SCANNING GUIDE --}}
        <div class="rfid-card">

            <div class="rfid-card-header">

                <div class="rfid-section-icon green">
                    <i class="bi bi-broadcast"></i>
                </div>

                <div>
                    <h6 class="rfid-card-title">
                        RFID Scanning Guide
                    </h6>

                    <p class="rfid-card-subtitle">
                        Instructions for obtaining and verifying the card UID.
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
                            <div class="fw-bold" style="font-size:13px;color:#e87924;">
                                Use the MFRC522 RFID Reader
                            </div>

                            <div class="text-muted" style="font-size:13px;">
                                Scan the card using the ESP32 RFID reader to obtain its UID.
                            </div>
                        </div>

                    </div>

                    <hr class="my-3" style="border-color:rgba(232,121,36,.25);">

                    <div style="font-size:13px;">

                        <div class="fw-semibold mb-3">
                            Registration Checklist
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Select the correct student.
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Scan the intended RFID card.
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Verify the UID displayed by the reader.
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Save the registration and ensure the UID is unique.
                        </div>

                    </div>

                </div>

            </div>

            {{-- FORM ACTIONS INSIDE THE FINAL CARD --}}
            <div class="rfid-form-actions">

                <a
                    href="{{ route('rfid.index') }}"
                    class="btn btn-cancel"
                >
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">

                    <i class="bi bi-check-circle"></i>

                    {{ $editing ? 'Save Changes' : 'Register RFID Card' }}

                </button>

            </div>

        </div>

    </form>

</div>

@endsection
