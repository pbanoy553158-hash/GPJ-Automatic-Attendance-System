
@extends('layouts.app')

@section('title', 'Schedule Management')
@section('page-heading', 'Schedule Management')

@section('content')

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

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

    .hero-icon,
    .section-icon,
    .summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .hero-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        background: rgba(255,255,255,.13);
        font-size: 27px;
    }

    .management-card,
    .summary-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .management-card {
        overflow: hidden;
    }

    .management-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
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
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(232,121,36,.10);
        color: #e87924;
        font-size: 19px;
    }

    .summary-card {
        padding: 20px;
        height: 100%;
    }

    .summary-label {
        color: #777;
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 7px;
    }

    .summary-value {
        color: var(--bs-body-color);
        font-size: 25px;
        font-weight: 650;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        font-size: 19px;
    }

    .management-filters {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }

    .management-page .form-label {
        font-size: 13px;
        font-weight: 550;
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

    .btn-orange {
        background: #e87924;
        border-color: #e87924;
        color: #fff;
    }

    .btn-orange:hover {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
    }

    .management-page .btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 550;
    }

    .management-table {
        margin: 0;
        white-space: nowrap;
    }

    .management-table thead th {
        background: #fafafa;
        color: #777;
        padding: 14px 15px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .035em;
        font-weight: 750;
        border-bottom: 1px solid #eee;
    }

    .management-table tbody td {
        padding: 14px 15px;
        font-size: 13px;
        vertical-align: middle;
        border-color: #eee;
    }

    .management-table tbody tr:hover {
        background: #fffaf5;
    }

    .management-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .schedule-name {
        font-weight: 650;
        color: var(--bs-body-color);
        font-size: 13px;
    }

    .schedule-subtext {
        font-size: 11px;
        color: #888;
        margin-top: 3px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 650;
    }

    .management-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .management-actions {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .management-actions .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 13px;
    }

    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eee;
    }

    .management-pagination .pagination {
        margin-bottom: 0;
    }

    .management-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .schedule-notice {
        padding: 15px 18px;
        border-radius: 12px;
        margin-bottom: 22px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 13px;
    }

    .schedule-notice i {
        font-size: 18px;
        margin-top: 1px;
    }

    .schedule-notice-active {
        background: rgba(25,135,84,.08);
        border: 1px solid rgba(25,135,84,.18);
        color: #198754;
    }

    .schedule-notice-inactive {
        background: rgba(255,193,7,.10);
        border: 1px solid rgba(255,193,7,.25);
        color: #997404;
    }

    .management-empty,
    .empty-state {
        text-align: center;
        padding: 45px 20px !important;
        white-space: normal;
    }

    .management-empty i,
    .empty-state i {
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

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .management-table {
            min-width: 1250px;
        }

        .management-card-header,
        .management-filters,
        .management-pagination {
            padding-left: 17px;
            padding-right: 17px;
        }

        .management-hero .btn {
            width: 100%;
        }
    }
</style>

<div class="management-page">

    {{-- Page Header --}}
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

            <a href="{{ route('schedules.create') }}"
               class="btn btn-light px-3 py-2">
                <i class="bi bi-plus-circle me-1"></i>
                Add Schedule
            </a>

        </div>
    </div>

    {{-- Breadcrumb --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Schedule Management</span>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Active Schedule Notice --}}
    @if(isset($activeSchedule) && $activeSchedule)

        <div class="schedule-notice schedule-notice-active">
            <i class="bi bi-check-circle-fill"></i>

            <div>
                <strong>Currently Active:</strong>
                {{ $activeSchedule->name }}

                @if($activeSchedule->course)
                    · {{ $activeSchedule->course }}
                @endif

                @if($activeSchedule->year_level)
                    · {{ $activeSchedule->year_level }}
                @endif

                @if($activeSchedule->section)
                    · Section {{ $activeSchedule->section }}
                @endif

                <div class="small mt-1">
                    This schedule is currently active for attendance monitoring.
                </div>
            </div>
        </div>

    @elseif(isset($activeSchedule))

        <div class="schedule-notice schedule-notice-inactive">
            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                <strong>No Active Schedule</strong>
                <div class="small mt-1">
                    No active schedule is currently selected. Activate a schedule to use it for attendance monitoring.
                </div>
            </div>
        </div>

    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Total Schedules</div>
                        <div class="summary-value">
                            {{ $summary['total'] ?? (isset($schedules) ? $schedules->total() : 0) }}
                        </div>
                    </div>

                    <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-calendar3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Active Schedules</div>
                        <div class="summary-value text-success">
                            {{ $summary['active'] ?? 0 }}
                        </div>
                    </div>

                    <div class="summary-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Inactive Schedules</div>
                        <div class="summary-value text-secondary">
                            {{ $summary['inactive'] ?? 0 }}
                        </div>
                    </div>

                    <div class="summary-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Assigned Students</div>
                        <div class="summary-value text-warning">
                            {{ $summary['students'] ?? 0 }}
                        </div>
                    </div>

                    <div class="summary-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Schedule Records --}}
    <div class="management-card">

        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Class Schedules</h6>
                    <p class="management-card-subtitle">
                        View each schedule's classroom, assigned students, and attendance time rules.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $schedules->total() }} Records
            </span>
        </div>

        {{-- Search and Filters --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('schedules.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-7 col-md-6">
                    <label class="form-label">Search Schedule</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Search schedule, course, year level, or classroom...">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label">Schedule Status</label>
                    <select name="status" class="form-select">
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

                <div class="col-lg-2 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-orange flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('schedules.index') }}"
                       class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-3">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>
        </div>

        {{-- Schedule Table --}}
        <div class="table-responsive">
            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>Schedule</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Classroom</th>
                        <th>Class End Month</th>
                        <th>School Days</th>
                        <th>School Time</th>
                        <th>Students</th>
                        <th>Academic Year</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)

                        <tr>
                            <td>
                                <div class="schedule-name">
                                    {{ $schedule->name }}
                                </div>

                                <div class="schedule-subtext">
                                    {{ $schedule->semester ?: 'No semester specified' }}
                                </div>
                            </td>

                            <td>
                                {{ $schedule->course ?: '—' }}
                            </td>

                            <td>
                                {{ $schedule->year_level ?: '—' }}
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $schedule->classroom ?: 'Not assigned' }}
                                </span>
                            </td>

                            <td>
                                {{ $schedule->class_end_month ?: '—' }}
                            </td>

                            <td>
                                <div style="max-width:180px; white-space:normal;">
                                    @php
                                        $schoolDays = $schedule->school_days;

                                        if (is_string($schoolDays)) {
                                            $schoolDays = json_decode($schoolDays, true) ?: [];
                                        }

                                        $schoolDays = is_array($schoolDays) ? $schoolDays : [];
                                    @endphp

                                    {{ count($schoolDays) ? implode(', ', $schoolDays) : 'Not specified' }}
                                </div>
                            </td>

                            <td>
                                <div>
                                    {{ $schedule->school_start_time
                                        ? \Carbon\Carbon::parse($schedule->school_start_time)->format('h:i A')
                                        : '—' }}
                                </div>

                                <div class="schedule-subtext">
                                    Out:
                                    {{ $schedule->time_out_time
                                        ? \Carbon\Carbon::parse($schedule->time_out_time)->format('h:i A')
                                        : '—' }}
                                </div>
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $schedule->students_count ?? $schedule->students()->count() }}
                                </span>

                                <div class="schedule-subtext">
                                    Assigned students
                                </div>
                            </td>

                            <td>
                                {{ $schedule->academic_year ?: '—' }}
                            </td>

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

                            <td class="text-end">
                                <div class="management-actions">

                                    {{-- Activate --}}
                                    @if(!$schedule->is_active)
                                        <form method="POST"
                                              action="{{ route('schedules.activate', $schedule) }}"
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

                                    {{-- Edit --}}
                                    <a href="{{ route('schedules.edit', $schedule) }}"
                                       class="btn btn-outline-primary"
                                       title="Edit Schedule">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    {{-- Delete only when no attendance history exists --}}
                                    @if(($schedule->attendance_count ?? $schedule->attendance()->count()) == 0)

                                        <form method="POST"
                                              action="{{ route('schedules.destroy', $schedule) }}"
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
                            <td colspan="11" class="management-empty">

                                <i class="bi bi-calendar2-x d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No Schedule Records Found
                                </div>

                                <p class="management-empty-text mb-3">
                                    There are currently no class schedules matching your search.
                                </p>

                                <a href="{{ route('schedules.create') }}"
                                   class="btn btn-orange btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Create Schedule
                                </a>

                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($schedules->hasPages())
            <div class="management-pagination">
                {{ $schedules->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
