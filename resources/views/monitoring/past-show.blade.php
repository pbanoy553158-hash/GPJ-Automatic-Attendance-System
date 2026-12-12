
@extends('layouts.app')

@section('title', 'Class Attendance Details')
@section('page-heading', 'Class Attendance Details')

@section('content')
@php
    $statusClass = function ($status) {
        return match (strtolower((string) $status)) {
            'present' => 'status-present',
            'late' => 'status-late',
            'absent' => 'status-absent',
            'excused' => 'status-excused',
            default => 'status-other',
        };
    };

    $statusIcon = function ($status) {
        return match (strtolower((string) $status)) {
            'present' => 'bi-check-circle-fill',
            'late' => 'bi-clock-history',
            'absent' => 'bi-x-circle-fill',
            'excused' => 'bi-file-earmark-check-fill',
            default => 'bi-dash-circle',
        };
    };
@endphp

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
        width: 175px;
        height: 175px;
        border: 28px solid rgba(255,255,255,.045);
        border-radius: 50%;
        right: 110px;
        bottom: -135px;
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
        color: #cbd5e1;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    /* CLASS INFORMATION */
    .class-info-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 22px;
        position: relative;
        z-index: 1;
    }

    .info-item {
        min-width: 0;
        padding: 14px 15px;
        background: rgba(255,255,255,.075);
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 11px;
    }

    .info-item label {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .035em;
        margin-bottom: 7px;
    }

    .info-item label i {
        color: #f4c99f;
        font-size: 13px;
    }

    .info-item strong {
        display: block;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.4;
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

    /* SUMMARY CARDS */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .summary-card {
        position: relative;
        overflow: hidden;
        padding: 16px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
        transition: transform .2s, box-shadow .2s;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(0,0,0,.055);
    }

    .summary-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .summary-card-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 650;
    }

    .summary-card-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: rgba(232,121,36,.10);
        color: #e87924;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .summary-card strong {
        display: block;
        color: #172033;
        font-size: 25px;
        font-weight: 750;
        line-height: 1.1;
    }

    .summary-card.total .summary-card-icon { background: #eff6ff; color: #2563eb; }
    .summary-card.present .summary-card-icon { background: #dcfce7; color: #15803d; }
    .summary-card.late .summary-card-icon { background: #fef3c7; color: #b45309; }
    .summary-card.absent .summary-card-icon { background: #fee2e2; color: #b91c1c; }
    .summary-card.excused .summary-card-icon { background: #e0f2fe; color: #0369a1; }

    /* CONTENT CARD */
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
    }

    .section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #e9b98f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .section-heading h3 {
        font-size: 15px;
        font-weight: 700;
        color: #172033;
        margin: 0;
    }

    .section-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 4px 0 0;
        line-height: 1.5;
    }

    .roster-count {
        margin-left: auto;
        padding: 7px 11px;
        border: 1px solid #e8edf2;
        border-radius: 8px;
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* TABLE */
    .table-wrap {
        overflow-x: auto;
        width: 100%;
        border: 1px solid #edf0f4;
        border-radius: 11px;
    }

    .attendance-table {
        width: 100%;
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .attendance-table th {
        padding: 14px 15px;
        background: #fafafa;
        color: #777;
        text-align: left;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: .035em;
        font-weight: 750;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .attendance-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #edf0f4;
        color: #475569;
        font-size: 13px;
        vertical-align: middle;
    }

    .attendance-table tbody tr { transition: background .15s; }
    .attendance-table tbody tr:nth-child(even) { background: #f8f9fa; }
    .attendance-table tbody tr:hover { background: #fffaf5; }
    .attendance-table tbody tr:last-child td { border-bottom: 0; }

    .row-number {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 700;
    }

    .student-name {
        display: block;
        font-size: 13px;
        font-weight: 650;
        color: #333;
        line-height: 1.4;
    }

    .student-id {
        color: #596579;
        font-size: 13px;
        font-weight: 600;
    }

    .time-value {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .verification-value {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    .verification-value i {
        color: #94a3b8;
        font-size: 14px;
    }

    /* STATUS BADGES */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-present { color: #15803d; background: #dcfce7; }
    .status-late { color: #b45309; background: #fef3c7; }
    .status-absent { color: #b91c1c; background: #fee2e2; }
    .status-excused { color: #0369a1; background: #e0f2fe; }
    .status-other { color: #475569; background: #f1f5f9; }

    /* EMPTY STATE */
    .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .empty-state-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        border-radius: 14px;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 24px;
    }

    .empty-state h4 {
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .empty-state p {
        font-size: 12px;
        margin: 0;
    }

    /* ACTIONS */
    .page-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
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
        transition: background .2s;
    }

    .btn-orange { background: #e87924; color: #fff; }
    .btn-orange:hover { background: #d96816; color: #fff; }

    .btn-light {
        background: #f1f5f9;
        color: #475569;
        border-color: #e2e8f0;
    }

    .btn-light:hover { background: #e2e8f0; color: #334155; }

    /* RESPONSIVE */
    @media(max-width: 1100px) {
        .summary-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .class-info-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media(max-width: 767px) {
        .management-hero { padding: 21px; }
        .management-hero h2 { font-size: 16px; }
        .hero-icon { font-size: 27px; }

        .class-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-top: 18px;
        }

        .info-item { padding: 11px; }
        .info-item strong { font-size: 12px; }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .summary-card { padding: 14px; }
        .summary-card-label { font-size: 12px; }
        .summary-card strong { font-size: 23px; }

        .management-card { padding: 16px; }
        .section-heading { flex-wrap: wrap; }
        .section-heading h3 { font-size: 14px; }
        .section-heading p { font-size: 12px; }
        .roster-count { margin-left: 0; }
        .page-actions > a { flex: 1; }
    }

    @media(max-width: 420px) {
        .info-item strong { font-size: 11px; }
    }
</style>

<div class="management-page">

    {{-- CLASS HEADER --}}
    <div class="management-hero">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>

            <div>
                <h2>{{ $schedule->name }} — Class Attendance</h2>
                <p>Complete student attendance list for the selected class and date.</p>
            </div>
        </div>

        <div class="class-info-grid">
            <div class="info-item">
                <label><i class="bi bi-door-open"></i> Classroom</label>
                <strong>{{ $schedule->classroom ?: 'Not Assigned' }}</strong>
            </div>

            <div class="info-item">
                <label><i class="bi bi-mortarboard"></i> Course</label>
                <strong>{{ $schedule->course ?: 'Not Specified' }}</strong>
            </div>

            <div class="info-item">
                <label><i class="bi bi-bar-chart-steps"></i> Year Level</label>
                <strong>{{ $schedule->year_level ?: '—' }}</strong>
            </div>

            <div class="info-item">
                <label><i class="bi bi-calendar3"></i> Attendance Date</label>
                <strong>{{ $date->format('M d, Y') }}</strong>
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
        <a href="{{ route('monitoring.past') }}">Completed Class Attendance</a>
        <i class="bi bi-chevron-right separator"></i>
        <span class="fw-semibold text-body">Class Attendance Details</span>
    </div>

    {{-- ATTENDANCE SUMMARY --}}
    <div class="summary-grid">
        <div class="summary-card total">
            <div class="summary-card-top">
                <span class="summary-card-label">Total Students</span>
                <span class="summary-card-icon"><i class="bi bi-people"></i></span>
            </div>
            <strong>{{ $summary['total'] }}</strong>
        </div>

        <div class="summary-card present">
            <div class="summary-card-top">
                <span class="summary-card-label">Present</span>
                <span class="summary-card-icon"><i class="bi bi-check-circle"></i></span>
            </div>
            <strong>{{ $summary['present'] }}</strong>
        </div>

        <div class="summary-card late">
            <div class="summary-card-top">
                <span class="summary-card-label">Late</span>
                <span class="summary-card-icon"><i class="bi bi-clock-history"></i></span>
            </div>
            <strong>{{ $summary['late'] }}</strong>
        </div>

        <div class="summary-card absent">
            <div class="summary-card-top">
                <span class="summary-card-label">Absent</span>
                <span class="summary-card-icon"><i class="bi bi-x-circle"></i></span>
            </div>
            <strong>{{ $summary['absent'] }}</strong>
        </div>

        <div class="summary-card excused">
            <div class="summary-card-top">
                <span class="summary-card-label">Excused</span>
                <span class="summary-card-icon"><i class="bi bi-file-earmark-check"></i></span>
            </div>
            <strong>{{ $summary['excused'] }}</strong>
        </div>
    </div>

    {{-- STUDENT ATTENDANCE LIST --}}
    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-people"></i>
            </div>

            <div>
                <h3>Complete Student Attendance List</h3>
                <p>Student attendance records for {{ $date->format('F d, Y') }}.</p>
            </div>

            <span class="roster-count">
                {{ $students->count() }} {{ $students->count() === 1 ? 'student' : 'students' }}
            </span>
        </div>

        @if($students->isNotEmpty())
            <div class="table-wrap">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th style="width:55px;">#</th>
                            <th>Student Name</th>
                            <th>Student ID</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Verification</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($students as $index => $student)
                            @php
                                $record = $student->monitoring_attendance;
                                $status = $student->monitoring_status;
                            @endphp

                            <tr>
                                <td>
                                    <span class="row-number">{{ $index + 1 }}</span>
                                </td>

                                <td>
                                    <span class="student-name">
                                        {{ $student->full_name ?: trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="student-id">{{ $student->student_id ?: '—' }}</span>
                                </td>

                                <td>
                                    <span class="time-value">{{ $student->monitoring_time_in ?: '—' }}</span>
                                </td>

                                <td>
                                    <span class="time-value">{{ $student->monitoring_time_out ?: '—' }}</span>
                                </td>

                                <td>
                                    @if($record?->verification_method)
                                        <span class="verification-value">
                                            <i class="bi bi-shield-check"></i>
                                            {{ ucwords(str_replace('_', ' ', $record->verification_method)) }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass($status) }}">
                                        <i class="bi {{ $statusIcon($status) }}"></i>
                                        {{ ucfirst((string) $status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-people"></i>
                </div>

                <h4>No Students Found</h4>
                <p>No students are currently assigned to this schedule.</p>
            </div>
        @endif
    </div>

    {{-- PAGE ACTIONS --}}
    <div class="page-actions">
        <a href="{{ route('monitoring.past') }}" class="btn-light">
            <i class="bi bi-arrow-left"></i>
            Back to Class Attendance History
        </a>

        <a href="{{ route('monitoring.index') }}" class="btn-orange">
            <i class="bi bi-clipboard2-check"></i>
            Attendance Monitoring
        </a>
    </div>

</div>
@endsection
