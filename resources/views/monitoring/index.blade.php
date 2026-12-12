
@extends('layouts.app')

@section('title', 'Classroom Attendance Monitoring')
@section('page-heading', 'Classroom Attendance Monitoring')

@section('content')
@php
    $monitoringDate = $monitoringDate
        ?? $dateValue
        ?? (isset($date) ? $date->toDateString() : now('Asia/Manila')->toDateString());

    $initialLatestLogId = (int) ($initialLatestLogId ?? $latestLogId ?? 0);

    $initialSummary = array_merge([
        'total' => 0,
        'present' => 0,
        'late' => 0,
        'absent' => 0,
        'excused' => 0,
        'not_scanned' => 0,
    ], $initialSummary ?? $summary ?? []);
@endphp

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* HERO */

    .management-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .management-hero::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -65px;
        top: -125px;
        pointer-events: none;
    }

    .management-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 30px solid rgba(255,255,255,.045);
        border-radius: 50%;
        right: 85px;
        bottom: -145px;
        pointer-events: none;
    }

    .hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #f4c99f;
        font-size: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .hero-title {
        font-size: 26px;
        font-weight: 750;
        letter-spacing: -.45px;
        margin: 0 0 5px;
        line-height: 1.3;
    }

    .hero-subtitle {
        color: rgba(255,255,255,.68);
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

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

    /* GENERAL CARDS */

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

    .management-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .management-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--bs-body-color);
        margin: 0 0 4px;
    }

    .management-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
        line-height: 1.5;
    }

    /* SECTION ICONS */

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

    .date-section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #e9b98f;
        font-size: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* FORM CONTROLS */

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
        border-color: #dedede;
        box-shadow: none;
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

    .management-page .btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .management-filters {
        padding: 20px 22px;
    }

    .btn-filter {
        height: 42px;
        background: #e87924;
        border: 1px solid #e87924;
        color: #fff;
        padding: 0 18px;
    }

    .btn-filter:hover,
    .btn-filter:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
    }

    .btn-reset {
        height: 42px;
        padding: 0 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* PAST ATTENDANCE BUTTON */

    .btn-past-attendance {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 9px;
        background: #172033;
        border: 1px solid #172033;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-past-attendance:hover {
        background: #263b59;
        border-color: #263b59;
        color: #fff;
        transform: translateY(-1px);
    }

    /* LIVE MONITORING STATUS */

    .monitoring-status-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding: 16px 19px;
        background: #fffaf5;
        border: 1px solid #f2dfce;
        border-radius: 14px;
        margin-bottom: 22px;
    }

    .monitoring-status-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .monitoring-status-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #fff0e2;
        color: #e87924;
        font-size: 19px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .monitoring-status-title {
        font-size: 14px;
        font-weight: 700;
        color: #343434;
        margin-bottom: 3px;
    }

    .monitoring-status-description {
        font-size: 13px;
        color: #777;
        line-height: 1.5;
    }

    .monitoring-live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #198754;
        font-size: 12px;
        font-weight: 700;
        background: #eaf7ef;
        border: 1px solid #d5ecde;
        padding: 8px 12px;
        border-radius: 30px;
        white-space: nowrap;
    }

    .monitoring-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #20a464;
        box-shadow: 0 0 0 4px rgba(32,164,100,.12);
    }

    /* SUMMARY CARDS */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .summary-card {
        position: relative;
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 19px 20px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        min-width: 0;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20,30,50,.055);
    }

    .summary-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 13px;
    }

    .summary-label {
        color: #777;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.4;
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .summary-number {
        font-size: 28px;
        line-height: 1.2;
        font-weight: 750;
        color: #202b3c;
        letter-spacing: -.5px;
    }

    .summary-note {
        color: #888;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.45;
    }

    .summary-total .summary-icon {
        background: #eef2f8;
        color: #34445f;
    }

    .summary-present .summary-icon {
        background: #e8f7ee;
        color: #198754;
    }

    .summary-late .summary-icon {
        background: #fff4df;
        color: #c98208;
    }

    .summary-absent .summary-icon {
        background: #fdecec;
        color: #dc3545;
    }

    .summary-excused .summary-icon {
        background: #f0eaff;
        color: #7653c6;
    }

    .summary-not-scanned .summary-icon {
        background: #f2f4f7;
        color: #667085;
    }

    /* AUTO REFRESH BADGE */

    .auto-refresh-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #edf8f1;
        color: #198754;
        border: 1px solid #d9eee0;
        border-radius: 30px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* RESULT MODAL */

    .attendance-result-modal .modal-dialog {
        max-width: 880px;
        margin: 1.25rem auto;
    }

    .attendance-result-modal .modal-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 65px rgba(0,0,0,.24);
    }

    .credential-header {
        padding: 18px 25px;
        background: #fff;
        color: #172033;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 3px solid #f47b20;
    }

    .credential-header-title {
        font-size: 16px;
        font-weight: 800;
        letter-spacing: .02em;
    }

    .credential-header-subtitle {
        color: #788397;
        font-size: 12px;
        margin-top: 4px;
    }

    .credential-header .btn-close {
        opacity: .65;
    }

    .modal-hero-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #fff0e2;
        color: #f47b20;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .credential-body {
        padding: 22px 25px;
        max-height: 76vh;
        overflow-y: auto;
        background: #fff;
    }

    .credential-institution {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 15px;
        margin-bottom: 16px;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        background: #f7f8fb;
    }

    .credential-institution-name {
        color: #273449;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .01em;
    }

    .credential-institution-caption {
        color: #89909c;
        font-size: 12px;
        margin-top: 4px;
    }

    .credential-reference {
        text-align: right;
        color: #89909c;
        font-size: 11px;
    }

    .credential-reference strong {
        display: block;
        color: #354258;
        font-size: 14px;
        margin-top: 3px;
    }

    .result-banner {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px 16px;
        border-radius: 13px;
        margin-bottom: 16px;
        background: #eaf7ef;
        border: 1px solid #d3eddd;
    }

    .result-banner.rejected {
        background: #fff0f0;
        border-color: #f4d1d1;
    }

    .result-banner.warning {
        background: #fff8e8;
        border-color: #f1dfb7;
    }

    .result-icon {
        width: 50px;
        height: 50px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
        background: rgba(25,135,84,.12);
        color: #198754;
    }

    .result-banner.rejected .result-icon {
        background: rgba(220,53,69,.11);
        color: #dc3545;
    }

    .result-banner.warning .result-icon {
        background: rgba(201,130,8,.12);
        color: #b77908;
    }

    .result-heading {
        font-size: 16px;
        font-weight: 800;
        color: #176b40;
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .result-banner.rejected .result-heading {
        color: #b02a37;
    }

    .result-banner.warning .result-heading {
        color: #986300;
    }

    .result-description {
        font-size: 13px;
        color: #667;
        margin: 0;
        line-height: 1.5;
    }

    .credential-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #354258;
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .credential-section-title i {
        color: #f47b20;
        font-size: 18px;
    }

    .credential-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 20px 0 11px;
    }

    .attendance-status-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 88px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.2;
    }

    .attendance-status-chip.status-present {
        color: #16834a;
        background: #e3f6eb;
    }

    .attendance-status-chip.status-late {
        color: #a96800;
        background: #fff2d6;
    }

    .attendance-status-chip.status-absent {
        color: #bd3540;
        background: #fde9eb;
    }

    .attendance-status-chip.status-empty {
        color: #687386;
        background: #eef1f5;
    }

    .credential-profile {
        display: grid;
        grid-template-columns: 104px minmax(0, 1fr);
        gap: 20px;
        padding: 18px;
        border: 1px solid #e6eaf0;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(23,32,51,.035);
        margin-bottom: 16px;
    }

    .credential-photo-wrap {
        width: 104px;
        height: 104px;
        overflow: hidden;
        border: 4px solid #fff0e2;
        border-radius: 50%;
        background: #ffe6d0;
    }

    .credential-photo,
    .credential-photo-placeholder {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .credential-photo-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e87924;
        font-size: 42px;
    }

    .credential-profile-content {
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .credential-label {
        color: #858d9a;
        font-size: 11px;
        font-weight: 750;
        text-transform: none;
        letter-spacing: .06em;
        margin-bottom: 5px;
    }

    .result-profile-name {
        color: #202c40;
        font-size: 22px;
        font-weight: 850;
        line-height: 1.25;
        margin-bottom: 9px;
        overflow-wrap: anywhere;
    }

    .credential-student-number {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #f1f4f8;
        color: #354258;
        font-size: 13px;
        font-weight: 750;
        width: max-content;
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .credential-academic-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 18px;
        margin-top: 12px;
    }

    .credential-academic-item {
        border-left: 2px solid #f4c99f;
        padding-left: 9px;
        min-width: 0;
    }

    .credential-academic-label {
        color: #858d9a;
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .credential-academic-value {
        color: #354258;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .result-details-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .result-detail {
        padding: 12px 13px;
        border: 1px solid #e9edf3;
        border-radius: 11px;
        min-width: 0;
        background: #f9fafc;
    }

    .result-detail-label {
        display: block;
        color: #858d9a;
        font-size: 10px;
        font-weight: 750;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .result-detail-value {
        display: block;
        color: #303b4c;
        font-size: 13px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .result-reason {
        margin-top: 15px;
        padding: 13px 14px;
        border-radius: 9px;
        background: #fff5f5;
        border: 1px solid #f3d6d8;
        color: #a52834;
        font-size: 13px;
        line-height: 1.6;
    }

    .credential-footer {
        padding: 13px 25px;
        border-top: 1px solid #e8eaf0;
        background: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .credential-footer-note {
        color: #858d9a;
        font-size: 11px;
    }

    /* RESPONSIVE */

    @media(max-width: 1200px) {
        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .hero-icon {
            font-size: 25px;
        }

        .hero-title {
            font-size: 20px;
            letter-spacing: -.3px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-filters {
            padding: 17px 18px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .summary-card {
            padding: 16px;
        }

        .summary-number {
            font-size: 25px;
        }

        .summary-label {
            font-size: 12px;
        }

        .summary-note {
            font-size: 10px;
        }

        .btn-past-attendance {
            width: 100%;
        }

        .monitoring-status-panel {
            align-items: flex-start;
        }

        .monitoring-live-indicator {
            margin-left: 55px;
        }

        .attendance-result-modal .modal-dialog {
            margin: .5rem;
        }

        .credential-body {
            padding: 15px;
            max-height: 80vh;
        }

        .credential-profile {
            grid-template-columns: 82px minmax(0, 1fr);
            gap: 13px;
            padding: 14px;
        }

        .credential-photo-wrap {
            width: 82px;
            height: 82px;
        }

        .result-profile-name {
            font-size: 18px;
        }

        .credential-academic-info {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .result-details-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .credential-header {
            padding: 16px;
        }

        .credential-footer {
            padding: 12px 16px;
        }
    }

    @media(max-width: 420px) {
        .result-details-grid {
            grid-template-columns: 1fr;
        }

        .credential-profile {
            grid-template-columns: 1fr;
            justify-items: center;
            text-align: center;
        }

        .credential-photo-wrap {
            width: 92px;
            height: 92px;
        }

        .credential-profile-content {
            align-items: center;
        }

        .credential-academic-info {
            text-align: left;
            width: 100%;
        }

        .credential-institution {
            align-items: flex-start;
            flex-direction: column;
        }

        .credential-reference {
            text-align: left;
        }
    }
</style>

<div class="management-page">

    {{-- PAGE HERO --}}
    <div class="management-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="hero-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>

            <div>
                <h3 class="hero-title">Classroom Attendance Monitoring</h3>
                <p class="hero-subtitle">
                    Monitor student attendance, RFID and fingerprint verification in real time.
                </p>
            </div>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Classroom Attendance</span>
    </div>

    {{-- PAST ATTENDANCE --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('monitoring.past') }}" class="btn-past-attendance">
            <i class="bi bi-clock-history"></i>
            View Past Class Attendances
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    {{-- LIVE MONITORING STATUS --}}
    <div class="monitoring-status-panel">
        <div class="monitoring-status-left">
            <div class="monitoring-status-icon">
                <i class="bi bi-broadcast"></i>
            </div>

            <div>
                <div class="monitoring-status-title" id="monitoringStatusTitle">
                    Live Attendance Monitoring
                </div>

                <div class="monitoring-status-description" id="monitoringStatusDescription">
                    Waiting for attendance device updates.
                </div>
            </div>
        </div>

        <div class="monitoring-live-indicator">
            <span class="monitoring-live-dot"></span>
            <span id="monitoringConnectionText">Connecting</span>
        </div>
    </div>

    {{-- ATTENDANCE DATE --}}
    <div class="management-card">
        <div class="management-card-header">
            <div class="management-card-heading">
                <div class="date-section-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Attendance Date</h6>
                    <p class="management-card-subtitle">
                        Select a date to view its attendance records.
                    </p>
                </div>
            </div>
        </div>

        <div class="management-filters">
            <form method="GET"
                  action="{{ route('monitoring.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-6">
                    <label class="form-label">Select Date</label>
                    <input type="date"
                           name="date"
                           class="form-control"
                           value="{{ $monitoringDate }}">
                </div>

                <div class="col-lg-4 col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        View Records
                    </button>

                    <a href="{{ route('monitoring.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ATTENDANCE SUMMARY --}}
    <div class="summary-grid">
        @foreach([
            ['total', 'Total Students', 'bi-people', 'Students in assigned schedules', 'summary-total', 'summaryTotal'],
            ['present', 'Present', 'bi-check-circle', 'Successfully timed in', 'summary-present', 'summaryPresent'],
            ['late', 'Late', 'bi-clock-history', 'Arrived after late threshold', 'summary-late', 'summaryLate'],
            ['absent', 'Absent', 'bi-x-circle', 'No attendance recorded', 'summary-absent', 'summaryAbsent'],
            ['excused', 'Excused', 'bi-file-earmark-check', 'Approved absences', 'summary-excused', 'summaryExcused'],
            ['not_scanned', 'Not Yet Scanned', 'bi-hourglass-split', 'Awaiting student verification', 'summary-not-scanned', 'summaryNotscanned']
        ] as [$key, $label, $icon, $note, $class, $elementId])
            <div class="summary-card {{ $class }}">
                <div class="summary-card-top">
                    <span class="summary-label">{{ $label }}</span>

                    <span class="summary-icon">
                        <i class="bi {{ $icon }}"></i>
                    </span>
                </div>

                <div class="summary-number" id="{{ $elementId }}">
                    {{ $initialSummary[$key] ?? 0 }}
                </div>

                <div class="summary-note">{{ $note }}</div>
            </div>
        @endforeach
    </div>

    {{-- CLASS ATTENDANCE RECORDS --}}
    <div class="management-card">
        <div class="management-card-header">
            <div class="management-card-heading">
                <div class="section-icon">
                    <i class="bi bi-list-check"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Class Attendance Records</h6>
                    <p class="management-card-subtitle">
                        Active class schedules and their assigned students.
                    </p>
                </div>
            </div>

            <span class="auto-refresh-badge">
                <i class="bi bi-arrow-repeat"></i>
                Auto-refresh enabled
            </span>
        </div>

        <div class="p-3 p-md-4" id="attendanceRoster">
            @include('monitoring.partials.logs', [
                'scheduleGroups' => $scheduleGroups ?? collect()
            ])
        </div>
    </div>

</div>

{{-- STUDENT ATTENDANCE RESULT MODAL --}}
<div class="modal fade attendance-result-modal"
     id="attendanceResultModal"
     tabindex="-1"
     aria-labelledby="attendanceResultModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="credential-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-hero-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <div>
                        <div class="credential-header-title" id="attendanceResultModalLabel">
                            Student Attendance Credentials
                        </div>

                        <div class="credential-header-subtitle">
                            Identity verification and attendance record
                        </div>
                    </div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="credential-body">

                <div class="credential-institution">
                    <div>
                        <div class="credential-institution-name">
                            Automatic Student Attendance System
                        </div>

                        <div class="credential-institution-caption">
                            Official attendance verification record
                        </div>
                    </div>

                    <div class="credential-reference">
                        RECORD REFERENCE
                        <strong id="resultReference">—</strong>
                    </div>
                </div>

                <div class="result-banner" id="resultBanner">
                    <div class="result-icon" id="resultIcon">
                        <i class="bi bi-check-lg"></i>
                    </div>

                    <div>
                        <div class="result-heading" id="resultHeading">
                            Attendance Recorded
                        </div>

                        <p class="result-description" id="resultDescription">
                            Student identity has been verified and attendance has been recorded.
                        </p>
                    </div>
                </div>

                <div class="credential-section-title">
                    <i class="bi bi-person-badge"></i>
                    Student Information
                </div>

                <div class="credential-profile">
                    <div class="credential-photo-wrap">
                        <img src=""
                             alt="Student profile"
                             class="credential-photo d-none"
                             id="resultStudentPhoto">

                        <div class="credential-photo-placeholder"
                             id="resultStudentPlaceholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>

                    <div class="credential-profile-content">
                        <div class="credential-label">Registered Student</div>

                        <div class="result-profile-name" id="resultStudentName">
                            Student Name
                        </div>

                        <div class="credential-student-number">
                            <i class="bi bi-person-vcard"></i>
                            <span id="resultStudentId">—</span>
                        </div>

                        <div class="credential-academic-info">
                            <div class="credential-academic-item">
                                <span class="credential-academic-label">Course / Program</span>
                                <span class="credential-academic-value" id="resultStudentCourse">—</span>
                            </div>

                            <div class="credential-academic-item">
                                <span class="credential-academic-label">Year Level / Section</span>
                                <span class="credential-academic-value" id="resultStudentYear">—</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="credential-section-heading">
                    <div class="credential-section-title">
                        <i class="bi bi-calendar-check"></i>
                        Latest Attendance
                    </div>

                    <span class="attendance-status-chip status-empty"
                          id="resultStatus"
                          aria-live="polite">—</span>
                </div>

                <div class="result-details-grid">
                    @foreach([
                        ['Attendance Date', 'resultDate'],
                        ['Time In', 'resultTime'],
                        ['Class Schedule', 'resultSchedule'],
                        ['RFID Card UID', 'resultRfid'],
                        ['Fingerprint Template Slot', 'resultFingerprint']
                    ] as [$label, $id])
                        <div class="result-detail">
                            <span class="result-detail-label">{{ $label }}</span>
                            <span class="result-detail-value" id="{{ $id }}">—</span>
                        </div>
                    @endforeach
                </div>

                <div class="result-reason d-none" id="resultReason">
                    <strong>
                        <i class="bi bi-info-circle me-1"></i>
                        Verification Message:
                    </strong>

                    <span id="resultReasonText"></span>
                </div>
            </div>

            <div class="credential-footer">
                <span class="credential-footer-note">
                    <i class="bi bi-shield-check me-1"></i>
                    System-generated attendance verification
                </span>

                <button type="button"
                        class="btn btn-outline-secondary px-4"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const feedUrl = @json(route('monitoring.feed'));
    const selectedDate = @json($monitoringDate);
    const roster = document.getElementById('attendanceRoster');
    const modalElement = document.getElementById('attendanceResultModal');

    let latestLogId = Number(@json($initialLatestLogId)) || 0;
    let feedInProgress = false;
    let modalIsOpen = false;

    const eventQueue = [];
    const queuedEventIds = new Set();

    const resultModal = window.bootstrap?.Modal && modalElement
        ? window.bootstrap.Modal.getOrCreateInstance(modalElement)
        : null;

    function setText(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent =
                value === undefined || value === null || value === ''
                    ? '—'
                    : String(value);
        }
    }

    function firstValue(...values) {
        return values.find(value =>
            value !== undefined &&
            value !== null &&
            String(value).trim() !== ''
        ) ?? null;
    }

    function formatDate(value) {
        if (!value || value === '—') return '—';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return String(value);

        return date.toLocaleDateString('en-PH', {
            year: 'numeric',
            month: 'long',
            day: '2-digit',
            timeZone: 'Asia/Manila'
        });
    }

    function formatTime(value) {
        if (!value || value === '—') return '—';

        const match = String(value).match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?/);

        if (!match) return String(value);

        let hour = Number(match[1]);
        const suffix = hour >= 12 ? 'PM' : 'AM';

        hour = hour % 12 || 12;

        return String(hour).padStart(2, '0') + ':' +
            match[2] + ':' + (match[3] || '00') + ' ' + suffix;
    }

    function normalizePhotoUrl(photo) {
        if (!photo || typeof photo !== 'string') return '';

        photo = photo.trim();

        if (!photo || photo === '—') return '';

        if (/^(https?:\/\/|data:image\/)/i.test(photo)) return photo;
        if (photo.startsWith('/')) return photo;

        photo = photo
            .replace(/^public\//, '')
            .replace(/^storage\//, '');

        return '/storage/' + photo.replace(/^\/+/, '');
    }

    function setStudentPhoto(photo) {
        const image = document.getElementById('resultStudentPhoto');
        const placeholder = document.getElementById('resultStudentPlaceholder');

        if (!image || !placeholder) return;

        const url = normalizePhotoUrl(photo);

        image.onerror = function () {
            image.classList.add('d-none');
            placeholder.classList.remove('d-none');
            image.removeAttribute('src');
        };

        if (!url) {
            image.classList.add('d-none');
            placeholder.classList.remove('d-none');
            image.removeAttribute('src');
            return;
        }

        image.src = url;
        image.classList.remove('d-none');
        placeholder.classList.add('d-none');
    }

    function updateSummary(summary) {
        if (!summary) return;

        setText('summaryTotal', summary.total ?? 0);
        setText('summaryPresent', summary.present ?? 0);
        setText('summaryLate', summary.late ?? 0);
        setText('summaryAbsent', summary.absent ?? 0);
        setText('summaryExcused', summary.excused ?? 0);
        setText(
            'summaryNotscanned',
            summary.not_scanned ?? summary.notYetScanned ?? 0
        );
    }

    function showEvent(event) {
        if (!event) return;

        const metadata = event.metadata || {};
        const student = event.student || metadata.student || {};
        const attendance = event.attendance || metadata.attendance || {};
        const schedule = event.schedule || metadata.schedule || {};

        const rawResult = String(
            firstValue(event.result, event.status, '')
        ).toLowerCase();

        const action = String(event.action || '').toLowerCase();

        const identityVerified =
            event.identity_verified === true ||
            event.verified === true ||
            event.accepted === true ||
            ['verified', 'success', 'accepted', 'attendance_recorded'].includes(rawResult) ||
            ['verified', 'accepted', 'attendance_recorded'].includes(action);

        const attendanceRecorded =
            event.attendance_recorded === true ||
            Boolean(attendance.id) ||
            ['attendance_recorded', 'timed_in', 'time_in'].includes(action);

        const normalizedAttendanceStatus = String(firstValue(
            attendance.status,
            event.attendance_status,
            ''
        )).trim().toLowerCase();
        const validAttendanceStatuses = ['present', 'late', 'absent'];
        const attendanceStatusLabel = validAttendanceStatuses.includes(
            normalizedAttendanceStatus
        )
            ? normalizedAttendanceStatus.charAt(0).toUpperCase() +
                normalizedAttendanceStatus.slice(1)
            : null;

        const banner = document.getElementById('resultBanner');
        const icon = document.getElementById('resultIcon');

        if (!banner || !icon) return;

        banner.classList.remove('rejected', 'warning');

        if (!identityVerified) {
            banner.classList.add('rejected');
            icon.innerHTML = '<i class="bi bi-x-lg"></i>';

            setText('resultHeading', 'IDENTITY VERIFICATION FAILED');

            setText(
                'resultDescription',
                'The submitted RFID and fingerprint verification was not accepted.'
            );
        } else if (attendanceRecorded) {
            icon.innerHTML = '<i class="bi bi-check-lg"></i>';

            setText(
                'resultHeading',
                attendanceStatusLabel
                    ? `ATTENDANCE SUCCESSFULLY RECORDED — ${attendanceStatusLabel.toUpperCase()}`
                    : 'ATTENDANCE SUCCESSFULLY RECORDED'
            );

            setText(
                'resultDescription',
                'The student identity was verified and the attendance record was saved successfully.'
            );
        } else {
            banner.classList.add('warning');
            icon.innerHTML = '<i class="bi bi-exclamation-lg"></i>';

            setText(
                'resultHeading',
                'IDENTITY VERIFIED — ATTENDANCE NOT RECORDED'
            );

            setText(
                'resultDescription',
                'The student identity was verified, but the attendance record was not saved.'
            );
        }

        const statusElement = document.getElementById('resultStatus');

        if (statusElement) {
            statusElement.className = 'attendance-status-chip ' +
                (attendanceStatusLabel
                    ? `status-${normalizedAttendanceStatus}`
                    : 'status-empty');
            statusElement.textContent = attendanceStatusLabel ?? '—';
        }

        const studentName = firstValue(
            student.full_name,
            student.name,
            event.student_name,
            'Unknown Student'
        );

        const studentNumber = firstValue(
            student.student_number,
            student.student_id,
            student.id_number,
            event.student_number,
            event.student_id
        );

        const course = firstValue(
            student.course,
            student.course_name,
            event.course,
            schedule.course
        );

        const year = firstValue(
            student.year_level,
            student.year,
            event.year_level,
            schedule.year_level
        );

        const section = firstValue(
            student.section,
            event.section,
            schedule.section
        );

        setText('resultStudentName', studentName);
        setText('resultStudentId', studentNumber);
        setText('resultStudentCourse', course);

        setText(
            'resultStudentYear',
            section ? `${year ?? '—'} / Section ${section}` : year
        );

        setText(
            'resultDate',
            formatDate(firstValue(
                attendance.attendance_date,
                attendance.date,
                event.date,
                event.event_date
            ))
        );

        setText(
            'resultTime',
            formatTime(firstValue(
                attendance.time_in,
                event.time_in,
                event.scanned_at,
                event.event_at,
                event.created_at
            ))
        );

        const scheduleParts = [
            firstValue(schedule.name, attendance.schedule_name, event.schedule_name),
            firstValue(schedule.course, event.course),
            firstValue(schedule.year_level, event.year_level),
            firstValue(schedule.section, event.section),
            firstValue(
                schedule.classroom_number,
                schedule.classroom,
                event.classroom_number
            )
        ].filter(value => value !== null);

        setText(
            'resultSchedule',
            scheduleParts.length ? scheduleParts.join(' • ') : null
        );

        setText(
            'resultRfid',
            firstValue(event.rfid_uid, event.rfid, attendance.rfid_uid)
        );

        setText(
            'resultFingerprint',
            firstValue(
                event.fingerprint_template_id,
                event.fingerprint_slot,
                attendance.fingerprint_template_id,
                attendance.fingerprint_slot
            )
        );

        setText(
            'resultReference',
            firstValue(event.event_id, event.log_id, attendance.id)
        );

        setStudentPhoto(firstValue(
            student.profile_photo_url,
            student.photo_url,
            student.avatar_url,
            student.profile_picture_url,
            student.profile_photo,
            student.profile_picture,
            student.photo,
            student.avatar,
            student.image
        ));

        const reason = firstValue(
            event.reason,
            event.message,
            event.error,
            event.rejection_reason,
            attendance.message,
            metadata.message
        );

        const reasonBox = document.getElementById('resultReason');
        const reasonText = document.getElementById('resultReasonText');

        if (reasonBox && reasonText) {
            if ((!identityVerified || !attendanceRecorded) && reason) {
                reasonText.textContent = reason;
                reasonBox.classList.remove('d-none');
            } else {
                reasonBox.classList.add('d-none');
                reasonText.textContent = '';
            }
        }
    }

    function displayNextEvent() {
        if (modalIsOpen || eventQueue.length === 0) return;

        const nextEvent = eventQueue.shift();

        if (!nextEvent) return;

        showEvent(nextEvent);

        if (resultModal) {
            modalIsOpen = true;
            resultModal.show();
        } else {
            console.error(
                'Bootstrap Modal is unavailable. Check layouts/app.blade.php.'
            );

            window.alert(
                (nextEvent.student?.name || nextEvent.student_name || 'Student') +
                '\n' +
                (nextEvent.message || 'Attendance verification event received.')
            );

            window.setTimeout(displayNextEvent, 150);
        }
    }

    function enqueueEvents(events) {
        if (!Array.isArray(events)) return;

        events.forEach(event => {
            if (!event) return;

            const key = String(event.log_id ?? event.event_id ?? '');

            if (!key || queuedEventIds.has(key)) return;

            queuedEventIds.add(key);
            eventQueue.push(event);
        });

        displayNextEvent();
    }

    if (modalElement) {
        modalElement.addEventListener('hidden.bs.modal', function () {
            modalIsOpen = false;
            window.setTimeout(displayNextEvent, 250);
        });
    }

    function collectEvents(data) {
        if (Array.isArray(data.events)) return data.events;
        if (Array.isArray(data.attendance_events)) return data.attendance_events;
        if (Array.isArray(data.rejected_events)) return data.rejected_events;

        return [];
    }

    async function refreshFeed() {
        if (feedInProgress || !roster) return;

        feedInProgress = true;

        try {
            const params = new URLSearchParams({
                date: selectedDate,
                after_log_id: String(latestLogId)
            });

            const response = await fetch(
                feedUrl + '?' + params.toString(),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    cache: 'no-store'
                }
            );

            if (!response.ok) {
                throw new Error(
                    'Unable to retrieve attendance updates. HTTP ' + response.status
                );
            }

            const data = await response.json();

            if (data.success === false) {
                throw new Error(
                    data.message ||
                    'Monitoring feed returned an unsuccessful response.'
                );
            }

            if (typeof data.html === 'string') {
                roster.innerHTML = data.html;
            }

            updateSummary(data.summary);
            enqueueEvents(collectEvents(data));

            const newLatestId = Number(data.latest_log_id ?? latestLogId);

            if (Number.isFinite(newLatestId) && newLatestId > latestLogId) {
                latestLogId = newLatestId;
            }

            setText('monitoringConnectionText', 'Live');

            setText(
                'monitoringStatusDescription',
                'Class rosters and attendance verification results are updating automatically.'
            );

        } catch (error) {
            setText('monitoringConnectionText', 'Connection issue');

            setText(
                'monitoringStatusDescription',
                'Unable to refresh attendance records. Retrying automatically.'
            );

            console.error('Monitoring feed error:', error);

        } finally {
            feedInProgress = false;
        }
    }

    refreshFeed();
    window.setInterval(refreshFeed, 3000);
});
</script>
@endpush
