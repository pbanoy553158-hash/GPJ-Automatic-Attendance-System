@extends('layouts.app')

@section('title', 'Schedule Management')
@section('page-heading', 'Schedule Management')

@section('content')
@php
    $activeCount = $summary['active'] ?? 0;
    $inactiveCount = $summary['inactive'] ?? 0;
    $totalCount = $summary['total'] ?? (isset($schedules) ? $schedules->total() : 0);
    $studentCount = $summary['students'] ?? 0;
@endphp

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* PAGE HEADER */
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

    /* ADD SCHEDULE BUTTON */
    .btn-add-schedule {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 17px;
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

    .btn-add-schedule:hover,
    .btn-add-schedule:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(232,121,36,.24);
    }

    .btn-add-schedule i {
        font-size: 16px;
        line-height: 1;
    }

    /* SUMMARY CARDS */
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
        font-size: 28px;
        font-weight: 750;
        line-height: 1.2;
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

    /* MANAGEMENT CARD */
    .management-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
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

    /* SEARCH AND FILTERS */
    .management-filters {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
    }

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

    /* TABLE */
    .management-table {
        width: 100%;
        margin: 0;
        white-space: nowrap;
        border-collapse: collapse;
        border-color: #e9edf2;
    }

    .management-table thead th {
        background: #f8f9fa;
        color: #667085;
        padding: 14px 15px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .035em;
        font-weight: 750;
        border: 1px solid #e9edf2;
        border-top: 0;
    }

    .management-table tbody td {
        padding: 14px 15px;
        font-size: 13px;
        vertical-align: middle;
        border: 1px solid #e9edf2;
        background: transparent;
    }

    /* ALTERNATING ROW COLORS */
    .management-table tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    .management-table tbody tr:nth-child(even) {
        background-color: #f5f6f8;
    }

    /* HOVER EFFECT */
    .management-table tbody tr {
        transition: background-color .15s ease;
    }

    .management-table tbody tr:hover {
        background-color: #fff7f0;
    }

    .management-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .schedule-name {
        font-size: 14px;
        font-weight: 650;
        color: #333;
    }

    .schedule-subtext {
        color: #888;
        font-size: 12px;
        margin-top: 3px;
    }

    /* CLASSROOM */
    .table-chip {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        color: #596579;
        background: #f2f4f7;
        border: 1px solid #e9edf2;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* SCHOOL DAYS */
    .school-days {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
        max-width: 190px;
    }

    .school-day-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 8px;
        color: #596579;
        background: #f1f3f6;
        border: 1px solid #e7eaf0;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 650;
        line-height: 1.2;
        white-space: nowrap;
    }

    /* SCHOOL TIME */
    .school-time-in {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 9px;
        color: #c85d11;
        background: #fff3e8;
        border: 1px solid #f7dec8;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .school-time-out {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 7px;
    }

    .school-time-out-label {
        color: #888;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        min-width: 22px;
    }

    .school-time-out-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        color: #475467;
        background: #f2f4f7;
        border: 1px solid #e4e7ec;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* END MONTH / ACADEMIC YEAR */
    .term-month {
        font-size: 13px;
        font-weight: 650;
        color: #333;
        line-height: 1.3;
    }

    .term-year {
        color: #888;
        font-size: 12px;
        margin-top: 4px;
        line-height: 1.3;
    }

    /* STATUS */
    .management-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    /* ACTION BUTTONS */
    .management-actions {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .management-actions .btn {
        width: auto;
        min-width: 0;
        height: auto;
        padding: 5px 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        font-size: 16px;
        line-height: 1;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    .management-actions .btn:hover:not(:disabled),
    .management-actions .btn:focus:not(:disabled) {
        transform: translateY(-1px);
    }

    .management-actions .btn:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .management-actions .btn-outline-secondary {
        color: #7c8b9e !important;
    }

    .management-actions .btn-outline-secondary:hover:not(:disabled),
    .management-actions .btn-outline-secondary:focus:not(:disabled) {
        color: #55657a !important;
        background: rgba(124,139,158,.15) !important;
    }

    .management-actions .btn-outline-primary {
        color: #5c9cf5 !important;
    }

    .management-actions .btn-outline-primary:hover:not(:disabled),
    .management-actions .btn-outline-primary:focus:not(:disabled) {
        color: #2f7ae5 !important;
        background: rgba(92,156,245,.16) !important;
    }

    .management-actions .btn-outline-danger {
        color: #eb737d !important;
    }

    .management-actions .btn-outline-danger:hover:not(:disabled),
    .management-actions .btn-outline-danger:focus:not(:disabled) {
        color: #d64552 !important;
        background: rgba(235,115,125,.16) !important;
    }

    .management-actions .btn-outline-success {
        color: #52be88 !important;
    }

    .management-actions .btn-outline-success:hover:not(:disabled),
    .management-actions .btn-outline-success:focus:not(:disabled) {
        color: #299e63 !important;
        background: rgba(82,190,136,.16) !important;
    }

    /* EMPTY STATE */
    .management-empty {
        text-align: center;
        padding: 48px 20px !important;
        white-space: normal;
        border: 0 !important;
        background: #fff !important;
    }

    .management-empty i {
        font-size: 38px;
        color: #b5b5b5;
    }

    .management-empty-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .management-empty-text {
        color: #888;
        font-size: 12px;
        margin: 0;
    }

    /* PAGINATION */
    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eeeeee;
    }

    .management-pagination .pagination {
        margin-bottom: 0;
    }

    /* BREADCRUMB */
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

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-filters {
            padding: 17px 18px;
        }

        .management-pagination {
            padding: 15px 18px;
        }

        .management-hero .btn-add-schedule {
            width: 100%;
        }

        .summary-card {
            padding: 16px;
        }

        .summary-value {
            font-size: 25px;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }
    }
</style>

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">Schedule Management</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Manage class schedules, classroom assignments, and attendance time configurations.
                    </p>
                </div>
            </div>

            {{-- ADD SCHEDULE BUTTON --}}
            <a href="{{ route('schedules.create') }}"
               class="btn-add-schedule">
                <i class="bi bi-plus-circle"></i>
                Add Schedule
            </a>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Schedule Management</span>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="summary-label">Total Schedules</div>
                        <div class="summary-value">{{ $totalCount }}</div>
                    </div>

                    <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-calendar3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="summary-label">Active Schedules</div>
                        <div class="summary-value text-success">{{ $activeCount }}</div>
                    </div>

                    <div class="summary-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="summary-label">Inactive Schedules</div>
                        <div class="summary-value text-secondary">{{ $inactiveCount }}</div>
                    </div>

                    <div class="summary-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="summary-label">Assigned Students</div>
                        <div class="summary-value text-warning">{{ $studentCount }}</div>
                    </div>

                    <div class="summary-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN MANAGEMENT CARD --}}
    <div class="management-card">

        {{-- CARD HEADER --}}
        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Class Schedules
                    </h6>

                    <p class="management-card-subtitle">
                        View and manage all configured class schedules.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $schedules->total() }} Records
            </span>

        </div>

        {{-- SEARCH AND FILTERS --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('schedules.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-6 col-md-6">
                    <label for="search" class="form-label">
                        Search Schedule
                    </label>

                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           placeholder="Search schedule, course, year level, or classroom..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label for="status" class="form-label">
                        Schedule Status
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">All statuses</option>

                        <option value="active"
                            @selected(request('status') === 'active')>
                            Active
                        </option>

                        <option value="inactive"
                            @selected(request('status') === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('schedules.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- SCHEDULE TABLE --}}
        <div class="table-responsive">
            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>Schedule</th>
                        <th>Course / Year</th>
                        <th>Classroom</th>
                        <th>School Days</th>
                        <th>School Time</th>
                        <th>End Month / A.Y.</th>
                        <th>Students</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)
                        @php
                            $schoolDays = $schedule->school_days;

                            if (is_string($schoolDays)) {
                                $schoolDays = json_decode($schoolDays, true) ?: [];
                            }

                            $schoolDays = is_array($schoolDays) ? $schoolDays : [];

                            $studentTotal = $schedule->students_count
                                ?? $schedule->students()->count();

                            $attendanceTotal = $schedule->attendance_count
                                ?? $schedule->attendance()->count();

                            $academicYear = is_string($schedule->academic_year)
                                ? trim($schedule->academic_year)
                                : $schedule->academic_year;
                        @endphp

                        <tr>
                            {{-- SCHEDULE --}}
                            <td>
                                <div class="schedule-name">
                                    {{ $schedule->name }}
                                </div>

                                <div class="schedule-subtext">
                                    {{ $schedule->semester ?: 'No semester specified' }}
                                </div>
                            </td>

                            {{-- COURSE / YEAR --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ $schedule->course ?: '—' }}
                                </div>

                                <div class="schedule-subtext">
                                    {{ $schedule->year_level ?: '' }}
                                    {{ $schedule->section ? ' / ' . $schedule->section : '' }}
                                </div>
                            </td>

                            {{-- CLASSROOM --}}
                            <td>
                                <span class="table-chip">
                                    {{ $schedule->classroom ?: 'Not assigned' }}
                                </span>
                            </td>

                            {{-- SCHOOL DAYS --}}
                            <td>
                                <div class="school-days">
                                    @if(count($schoolDays))
                                        @foreach($schoolDays as $day)
                                            <span class="school-day-chip">
                                                {{ $day }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="text-muted" style="font-size:12px;">
                                            Not specified
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- SCHOOL TIME --}}
                            <td>
                                <div>
                                    <span class="school-time-in">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $schedule->school_start_time
                                            ? \Carbon\Carbon::parse($schedule->school_start_time)->format('h:i A')
                                            : '—' }}
                                    </span>
                                </div>

                                <div class="school-time-out">
                                    <span class="school-time-out-label">Out</span>

                                    <span class="school-time-out-box">
                                        {{ $schedule->time_out_time
                                            ? \Carbon\Carbon::parse($schedule->time_out_time)->format('h:i A')
                                            : '—' }}
                                    </span>
                                </div>
                            </td>

                            {{-- END MONTH / ACADEMIC YEAR --}}
                            <td>
                                <div class="term-month">
                                    {{ $schedule->class_end_month ?: '—' }}
                                </div>

                                <div class="term-year">
                                    {{ $academicYear ?: '—' }}
                                </div>
                            </td>

                            {{-- STUDENTS --}}
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-2"
                                      style="font-size:12px;">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $studentTotal }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($schedule->is_active)
                                    <span class="management-status bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="management-status bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-pause-circle-fill"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="text-end">
                                <div class="management-actions">

                                    @if(!$schedule->is_active)
                                        <form action="{{ route('schedules.activate', $schedule) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Activate this schedule? Other active schedules will be deactivated.')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-outline-success"
                                                    title="Activate Schedule">
                                                <i class="bi bi-check-circle"></i>
                                            </button>

                                        </form>
                                    @endif

                                    <a href="{{ route('schedules.edit', $schedule) }}"
                                       class="btn btn-outline-primary"
                                       title="Edit Schedule">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @if($attendanceTotal == 0)
                                        <form action="{{ route('schedules.destroy', $schedule) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this schedule?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger"
                                                    title="Delete Schedule">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>
                                    @else
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                disabled
                                                title="Schedule has attendance history">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="management-empty">
                                <i class="bi bi-calendar2-x d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No Schedule Records Found
                                </div>

                                <p class="management-empty-text mb-3">
                                    There are currently no class schedules matching your search.
                                </p>

                                <a href="{{ route('schedules.create') }}"
                                   class="btn btn-filter btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Create Schedule
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($schedules->hasPages())
            <div class="management-pagination">
                {{ $schedules->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
