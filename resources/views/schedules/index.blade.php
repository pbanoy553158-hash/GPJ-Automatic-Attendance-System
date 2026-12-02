
@extends('layouts.app')

@section('title', 'Schedule Management')
@section('page-heading', 'Schedule Management')

@section('content')

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* Page Header */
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

    /* Management Card */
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
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(232,121,36,.10);
        color: #e87924;
        font-size: 19px;
        flex-shrink: 0;
    }

    /* Active Schedule Notice */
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

    /* Table */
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
        border-bottom: 1px solid #eeeeee;
    }

    .management-table tbody td {
        padding: 14px 15px;
        font-size: 13px;
        vertical-align: middle;
        border-color: #eeeeee;
    }

    .management-table tbody tr:hover {
        background: #fffaf5;
    }

    .management-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* Schedule Information */
    .schedule-name {
        font-weight: 650;
        color: #333;
        font-size: 13px;
    }

    .schedule-subtext {
        color: #888;
        font-size: 12px;
        margin-top: 3px;
    }

    /* Status */
    .management-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    /* Action Buttons */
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

    /* Empty State */
    .management-empty {
        text-align: center;
        padding: 48px 20px !important;
        white-space: normal;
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

    /* Pagination */
    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eeeeee;
    }

    .management-pagination .pagination {
        margin-bottom: 0;
    }

    .management-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-pagination {
            padding: 15px 18px;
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
                        Configure class schedules and attendance time rules.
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

    {{-- Active Schedule Notice --}}
    @if($activeSchedule)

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
                    This schedule is currently being used for attendance monitoring.
                </div>
            </div>

        </div>

    @else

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

    {{-- Unified Schedule Records Card --}}
    <div class="management-card">

        {{-- Card Header --}}
        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="section-icon">
                    <i class="bi bi-calendar2-range"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Class Schedules
                    </h6>

                    <p class="management-card-subtitle">
                        View and manage available class schedules and attendance time rules.
                    </p>
                </div>

            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $schedules->total() }} Records
            </span>

        </div>

        {{-- Schedule Table --}}
        <div class="table-responsive">

            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>Schedule Information</th>
                        <th>Course</th>
                        <th>Year / Section</th>
                        <th>Class Time</th>
                        <th>School Days</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($schedules as $schedule)

                        <tr>

                            {{-- Schedule Information --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <div class="section-icon">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>

                                    <div>
                                        <div class="schedule-name">
                                            {{ $schedule->name }}
                                        </div>

                                        <div class="schedule-subtext">
                                            {{ $schedule->academic_year ?? 'No academic year' }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            {{-- Course --}}
                            <td>
                                <span class="fw-semibold">
                                    {{ $schedule->course ?: 'All Courses' }}
                                </span>
                            </td>

                            {{-- Year / Section --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ $schedule->year_level ?: 'All Years' }}
                                </div>

                                <div class="schedule-subtext">
                                    {{ $schedule->section ? 'Section '.$schedule->section : 'All Sections' }}
                                </div>
                            </td>

                            {{-- Class Time --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($schedule->school_start_time)->format('h:i A') }}
                                    –
                                    {{ \Carbon\Carbon::parse($schedule->time_out_time)->format('h:i A') }}
                                </div>

                                <div class="schedule-subtext">
                                    <i class="bi bi-clock me-1"></i>
                                    Cutoff:
                                    {{ \Carbon\Carbon::parse($schedule->attendance_cutoff)->format('h:i A') }}
                                </div>
                            </td>

                            {{-- School Days --}}
                            <td>
                                @if(!empty($schedule->school_days))
                                    <span class="text-body">
                                        {{ implode(', ', $schedule->school_days) }}
                                    </span>
                                @else
                                    <span class="text-muted">
                                        Not specified
                                    </span>
                                @endif
                            </td>

                            {{-- Status --}}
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

                            {{-- Actions --}}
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

                                    {{-- Delete --}}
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

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="management-empty">

                                <i class="bi bi-calendar-x d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No Schedule Records Found
                                </div>

                                <p class="management-empty-text mb-3">
                                    There are currently no class schedules registered.
                                </p>

                                <a href="{{ route('schedules.create') }}"
                                   class="btn btn-sm"
                                   style="background:#e87924;color:white;padding:9px 16px;">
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
