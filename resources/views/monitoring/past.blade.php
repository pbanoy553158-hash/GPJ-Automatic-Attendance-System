
@extends('layouts.app')

@section('title', 'Completed Class Attendance')
@section('page-heading', 'Completed Class Attendance')

@section('content')
<style>
    .management-page { max-width: 1500px; margin: auto; }

    /* HERO */
    .management-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 18px;
    }

    .management-hero::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -65px;
        top: -130px;
        pointer-events: none;
    }

    .management-hero::after {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        border: 28px solid rgba(255,255,255,.045);
        border-radius: 50%;
        right: 110px;
        bottom: -130px;
        pointer-events: none;
    }

    .hero-content {
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
        z-index: 1;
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

    .management-hero h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px;
        letter-spacing: -.2px;
    }

    .management-hero p {
        font-size: 13px;
        color: #cbd5e1;
        margin: 0;
        line-height: 1.6;
    }

    /* BREADCRUMB */
    .management-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 20px;
    }

    .management-breadcrumb a {
        color: #e87924;
        text-decoration: none;
    }

    .management-breadcrumb a:hover { text-decoration: underline; }

    .management-breadcrumb .separator {
        color: #cbd5e1;
        font-size: 10px;
    }

    /* MANAGEMENT CARD */
    .management-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        min-width: 0;
    }

    .section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #e9b98f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .section-heading h3 {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        color: #172033;
    }

    .section-heading p {
        font-size: 13px;
        color: #64748b;
        margin: 4px 0 0;
        line-height: 1.5;
    }

    .result-count {
        margin-left: auto;
        white-space: nowrap;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e8edf2;
        padding: 7px 11px;
        border-radius: 8px;
    }

    /* FILTERS */
    .filter-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
        align-items: end;
        gap: 15px;
    }

    .filter-field { min-width: 0; }

    .filter-field label {
        display: block;
        font-size: 13px;
        font-weight: 650;
        color: #555;
        margin-bottom: 7px;
    }

    .filter-field select {
        width: 100%;
        height: 42px;
        border: 1px solid #dedede;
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
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-orange,
    .btn-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s, border-color .2s;
    }

    .btn-orange { color: #fff; background: #e87924; }
    .btn-orange:hover { background: #d96816; color: #fff; }

    .btn-light {
        color: #475569;
        background: #f1f5f9;
        border-color: #e2e8f0;
    }

    .btn-light:hover { background: #e2e8f0; color: #334155; }

    /* TABLE */
    .table-wrap {
        overflow-x: auto;
        width: 100%;
        border: 1px solid #edf0f4;
        border-radius: 11px;
    }

    .history-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1080px;
    }

    .history-table th {
        background: #fafafa;
        color: #777;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .035em;
        font-weight: 750;
        padding: 14px 15px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .history-table td {
        padding: 14px 15px;
        font-size: 13px;
        color: #475569;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .history-table tbody tr { transition: background .15s; }
    .history-table tbody tr:nth-child(even) { background: #f8f9fa; }
    .history-table tbody tr:hover { background: #fffaf5; }
    .history-table tbody tr:last-child td { border-bottom: 0; }

    .class-name {
        display: block;
        font-weight: 650;
        color: #333;
        font-size: 13px;
        line-height: 1.4;
    }

    .sub-text {
        display: block;
        font-size: 12px;
        color: #888;
        margin-top: 4px;
    }

    .time-schedule {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 8px;
        background: #fff3e8;
        color: #c45d16;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .time-schedule i { font-size: 13px; }

    .session-count {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-ended {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .view-record-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 35px;
        padding: 0 11px;
        border-radius: 8px;
        background: #fff3e8;
        border: 1px solid #f7dec8;
        color: #c45d16;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .view-record-btn:hover {
        background: #e87924;
        border-color: #e87924;
        color: #fff;
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: #64748b;
    }

    .empty-state-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 14px;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 25px;
    }

    .empty-state h4 {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
    }

    .empty-state p {
        font-size: 12px;
        margin: 0;
        line-height: 1.6;
    }

    /* BACK ACTION */
    .page-actions {
        display: flex;
        justify-content: flex-start;
        margin-top: 2px;
    }

    /* RESPONSIVE */
    @media(max-width: 1000px) {
        .filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .filter-actions { grid-column: 1 / -1; }
    }

    @media(max-width: 767px) {
        .management-hero { padding: 21px; }
        .management-hero h2 { font-size: 16px; }
        .hero-icon { font-size: 27px; }

        .management-card { padding: 16px; }
        .filter-grid { grid-template-columns: 1fr; }
        .filter-actions { grid-column: auto; }

        .filter-actions .btn-orange,
        .filter-actions .btn-light { flex: 1; }

        .section-heading { flex-wrap: wrap; }
        .section-heading h3 { font-size: 14px; }
        .section-heading p { font-size: 12px; }
        .result-count { margin-left: 0; }
        .page-actions .btn-light { width: 100%; }
    }
</style>

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>
                <h2>Completed Class Attendance</h2>
                <p>
                    Review completed classroom attendance sessions and access
                    the recorded student attendance lists.
                </p>
            </div>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb">
        <i class="bi bi-house-door"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>

        <i class="bi bi-chevron-right separator"></i>

        <a href="{{ route('monitoring.index') }}">Classroom Attendance</a>

        <i class="bi bi-chevron-right separator"></i>

        <span class="fw-semibold text-body">Completed Class Attendance</span>
    </div>

    {{-- FILTERS --}}
    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-funnel"></i>
            </div>

            <div>
                <h3>Find Class Records</h3>
                <p>Filter completed attendance records by classroom or schedule.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('monitoring.past') }}">
            <div class="filter-grid">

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

                <div class="filter-field">
                    <label for="schedule_id">Class Schedule</label>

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

                <div class="filter-actions">
                    <button type="submit" class="btn-orange">
                        <i class="bi bi-search"></i>
                        Find Records
                    </button>

                    <a href="{{ route('monitoring.past') }}" class="btn-light">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- ATTENDANCE HISTORY --}}
    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div>
                <h3>Class Attendance History</h3>
                <p>
                    Each entry represents a class schedule and attendance date.
                    Open a record to view its complete student roster.
                </p>
            </div>

            <span class="result-count">
                {{ $classGroups->count() }} {{ $classGroups->count() === 1 ? 'record' : 'records' }}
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
                                <td>
                                    <span class="class-name">
                                        {{ $group['schedule_name'] }}
                                    </span>

                                    <span class="sub-text">
                                        Schedule #{{ $group['schedule_id'] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $group['classroom'] ?: 'Not Assigned' }}
                                </td>

                                <td>
                                    <span class="time-schedule">
                                        <i class="bi bi-clock"></i>
                                        {{ $group['time_schedule'] ?? 'Not Set' }}
                                    </span>
                                </td>

                                <td>{{ $group['course'] ?: '—' }}</td>

                                <td>{{ $group['year_level'] ?: '—' }}</td>

                                <td>
                                    <span class="class-name">
                                        {{ \Carbon\Carbon::parse($group['attendance_date'])->format('M d, Y') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="session-count">
                                        {{ $group['session_count'] }}
                                        {{ (int)$group['session_count'] === 1 ? 'session' : 'sessions' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status-ended">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Completed
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('monitoring.past.show', $group['session']->id) }}"
                                        class="view-record-btn"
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
                <div class="empty-state-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>

                <h4>No Completed Class Attendance</h4>

                <p>
                    No completed attendance records match your selected filters.
                    Try selecting a different classroom or schedule.
                </p>
            </div>
        @endif
    </div>

    {{-- BACK BUTTON --}}
    <div class="page-actions">
        <a href="{{ route('monitoring.index') }}" class="btn-light">
            <i class="bi bi-arrow-left"></i>
            Back to Attendance Monitoring
        </a>
    </div>

</div>
@endsection
