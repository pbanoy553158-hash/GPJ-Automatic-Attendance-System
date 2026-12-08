@extends('layouts.app')

@section('title', 'Completed Class Attendance')
@section('page-heading', 'Completed Class Attendance')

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
        margin-bottom: 22px;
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
        background: rgba(255,255,255,.13);
        color: #f4a259;
        font-size: 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .management-hero h2 {
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .management-hero p {
        font-size: 13px;
        color: #cbd5e1;
        margin: 0;
    }

    .management-breadcrumb {
        font-size: 13px;
        color: var(--bs-secondary-color);
        margin-bottom: 20px;
    }

    .management-breadcrumb a {
        color: #e87924;
        text-decoration: none;
    }

    .management-breadcrumb a:hover {
        text-decoration: underline;
    }

    .management-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        padding: 21px;
        margin-bottom: 20px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 17px;
    }

    .section-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: rgba(232,121,36,.10);
        color: #e87924;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .section-heading h3 {
        font-size: 16px;
        font-weight: 750;
        margin: 0;
        color: #172033;
    }

    .section-heading p {
        font-size: 12px;
        color: #64748b;
        margin: 3px 0 0;
    }

    /* Filter Layout */
    .filter-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
        align-items: end;
        gap: 14px;
    }

    .filter-field {
        min-width: 0;
    }

    .filter-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .filter-field select {
        width: 100%;
        height: 42px;
        border: 1px solid #dbe1e8;
        border-radius: 9px;
        padding: 0 12px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .filter-field select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232, 121, 36, .12);
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 1px;
    }

    .btn-orange,
    .btn-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s, transform .2s;
    }

    .btn-orange {
        color: #fff;
        background: #e87924;
    }

    .btn-orange:hover {
        background: #d96816;
        color: #fff;
    }

    .btn-light {
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .btn-light:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .result-count {
        font-size: 12px;
        color: #64748b;
        margin-left: auto;
        white-space: nowrap;
    }

    .table-wrap {
        overflow-x: auto;
        width: 100%;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .history-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 750;
        padding: 13px 12px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .history-table td {
        padding: 14px 12px;
        font-size: 12px;
        color: #475569;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .history-table tr:last-child td {
        border-bottom: 0;
    }

    .class-name {
        font-weight: 750;
        color: #172033;
        font-size: 13px;
    }

    .sub-text {
        display: block;
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .time-schedule {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 8px;
        background: #fff7ed;
        color: #c45d16;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .time-schedule i {
        font-size: 12px;
    }

    .session-count {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-ended {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
        color: #64748b;
    }

    .empty-state i {
        font-size: 32px;
        color: #cbd5e1;
        margin-bottom: 10px;
        display: block;
    }

    .empty-state h4 {
        font-size: 15px;
        font-weight: 750;
        color: #334155;
        margin-bottom: 5px;
    }

    .empty-state p {
        font-size: 12px;
        margin: 0;
    }

    /* Responsive */
    @media(max-width: 900px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-actions {
            grid-column: 1 / -1;
            justify-content: flex-start;
        }
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 22px;
        }

        .management-card {
            padding: 16px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            grid-column: auto;
            flex-wrap: wrap;
        }

        .filter-actions .btn-orange,
        .filter-actions .btn-light {
            flex: 1;
        }

        .section-heading {
            flex-wrap: wrap;
        }

        .result-count {
            width: 100%;
            margin-left: 53px;
        }
    }
</style>

<div class="management-page">

    {{-- Page Header --}}
    <div class="management-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="hero-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>
                <h2>Completed Class Attendance</h2>
                <p>
                    View and manage completed class attendance records by classroom
                    and schedule.
                </p>
            </div>
        </div>
    </div>

    <div class="management-breadcrumb">
        <i class="bi bi-house-door me-1"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('monitoring.index') }}">Classroom Attendance</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Completed Class Attendance</span>
    </div>

    {{-- Filters --}}
    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-funnel"></i>
            </div>

            <div>
                <h3>Choose Class</h3>
                <p>Find completed attendance records using the classroom and schedule.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('monitoring.past') }}">
            <div class="filter-grid">

                {{-- Classroom Filter --}}
                <div class="filter-field">
                    <label for="classroom">Classroom / Room</label>

                    <select name="classroom" id="classroom">
                        <option value="">All Classrooms</option>

                        @foreach($classrooms as $classroom)
                            <option
                                value="{{ $classroom }}"
                                @selected((string)($filters['classroom'] ?? '') === (string)$classroom)
                            >
                                {{ $classroom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Schedule Filter --}}
                <div class="filter-field">
                    <label for="schedule_id">Schedule</label>

                    <select name="schedule_id" id="schedule_id">
                        <option value="">All Schedules</option>

                        @foreach($schedules as $schedule)
                            <option
                                value="{{ $schedule->id }}"
                                @selected((string)($filters['schedule_id'] ?? '') === (string)$schedule->id)
                            >
                                {{ $schedule->name }}

                                @if($schedule->year_level)
                                    · {{ $schedule->year_level }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Buttons --}}
                <div class="filter-actions">
                    <button type="submit" class="btn-orange">
                        <i class="bi bi-search"></i>
                        Find Records
                    </button>

                    <a
                        href="{{ route('monitoring.past') }}"
                        class="btn-light"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Attendance Records --}}
    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div>
                <h3>Class Attendance Records</h3>
                <p>
                    Each row represents one class and attendance date.
                    Open a record to see the entire student roster.
                </p>
            </div>

            <span class="result-count">
                {{ $classGroups->count() }} class record(s)
            </span>
        </div>

        @if($classGroups->isNotEmpty())

            <div class="table-wrap">
                <table class="history-table">

                    <thead>
                        <tr>
                            <th>Class / Schedule</th>
                            <th>Classroom</th>
                            <th>Time Schedule</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Attendance Date</th>
                            <th>Sessions</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($classGroups as $group)

                            <tr>
                                {{-- Class / Schedule --}}
                                <td>
                                    <span class="class-name">
                                        {{ $group['schedule_name'] }}
                                    </span>

                                    <span class="sub-text">
                                        Schedule #{{ $group['schedule_id'] }}
                                    </span>
                                </td>

                                {{-- Classroom --}}
                                <td>
                                    {{ $group['classroom'] }}
                                </td>

                                {{-- Time Schedule --}}
                                <td>
                                    <span class="time-schedule">
                                        <i class="bi bi-clock"></i>
                                        {{ $group['time_schedule'] ?? 'Not Set' }}
                                    </span>
                                </td>

                                {{-- Course --}}
                                <td>
                                    {{ $group['course'] }}
                                </td>

                                {{-- Year Level --}}
                                <td>
                                    {{ $group['year_level'] ?: '—' }}
                                </td>

                                {{-- Attendance Date --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($group['attendance_date'])->format('M d, Y') }}
                                </td>

                                {{-- Sessions --}}
                                <td>
                                    <span class="session-count">
                                        {{ $group['session_count'] }}
                                        {{ $group['session_count'] === 1 ? 'session' : 'sessions' }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="status-ended">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Completed
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td>
                                    <a
                                        href="{{ route('monitoring.past.show', $group['session']->id) }}"
                                        class="btn-orange"
                                    >
                                        <i class="bi bi-people"></i>
                                        View Class List
                                    </a>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="empty-state">
                <i class="bi bi-folder2-open"></i>

                <h4>No Completed Class Attendance</h4>

                <p>
                    No completed attendance records match your selected filters.
                </p>
            </div>

        @endif
    </div>

    {{-- Back Button --}}
    <div>
        <a
            href="{{ route('monitoring.index') }}"
            class="btn-light"
        >
            <i class="bi bi-arrow-left"></i>
            Back to Attendance Monitoring
        </a>
    </div>

</div>
@endsection