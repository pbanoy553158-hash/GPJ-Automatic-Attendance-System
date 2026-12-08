@extends('layouts.app')

@section('title', 'Class Attendance Details')
@section('page-heading', 'Class Attendance Details')

@section('content')
<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    .management-hero {
        position: relative;
        overflow: hidden;
        padding: 27px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 20px;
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
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: rgba(255,255,255,.13);
        color: #f4a259;
        font-size: 26px;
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
        color: #cbd5e1;
        font-size: 13px;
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

    .class-info-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-top: 20px;
        position: relative;
        z-index: 1;
    }

    .info-item {
        padding: 13px;
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 10px;
    }

    .info-item label {
        display: block;
        color: #cbd5e1;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .info-item strong {
        color: #fff;
        font-size: 13px;
        font-weight: 750;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .summary-card {
        padding: 17px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 13px;
    }

    .summary-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .summary-card span {
        display: block;
        color: #64748b;
        font-size: 12px;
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
        font-size: 15px;
        flex-shrink: 0;
    }

    .summary-card strong {
        color: #172033;
        font-size: 24px;
        font-weight: 800;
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
        color: #172033;
        margin: 0;
    }

    .section-heading p {
        color: #64748b;
        font-size: 12px;
        margin: 3px 0 0;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .attendance-table th {
        padding: 13px 12px;
        background: #f8fafc;
        color: #64748b;
        text-align: left;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: .04em;
        font-weight: 750;
        border-bottom: 1px solid #e5e7eb;
    }

    .attendance-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f4;
        color: #475569;
        font-size: 12px;
    }

    .attendance-table tr:last-child td {
        border-bottom: 0;
    }

    .student-name {
        font-size: 12px;
        font-weight: 750;
        color: #172033;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
    }

    .status-present {
        color: #15803d;
        background: #dcfce7;
    }

    .status-late {
        color: #b45309;
        background: #fef3c7;
    }

    .status-absent {
        color: #b91c1c;
        background: #fee2e2;
    }

    .status-excused {
        color: #0369a1;
        background: #e0f2fe;
    }

    .status-other {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-orange,
    .btn-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 39px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-orange {
        background: #e87924;
        color: #fff;
    }

    .btn-orange:hover {
        background: #d96816;
        color: #fff;
    }

    .btn-light {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .btn-light:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .session-note {
        font-size: 12px;
        color: #64748b;
        margin-top: 14px;
    }

    .empty-state {
        padding: 35px 15px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    @media(max-width: 1000px) {
        .class-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .class-info-grid,
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .management-card {
            padding: 15px;
        }
    }
</style>

@php
    $statusClass = function ($status) {
        return match (strtolower($status)) {
            'present' => 'status-present',
            'late' => 'status-late',
            'absent' => 'status-absent',
            'excused' => 'status-excused',
            default => 'status-other',
        };
    };

    $statusIcon = function ($status) {
        return match (strtolower($status)) {
            'present' => 'bi-check-circle-fill',
            'late' => 'bi-clock-history',
            'absent' => 'bi-x-circle-fill',
            'excused' => 'bi-file-earmark-check-fill',
            default => 'bi-dash-circle',
        };
    };
@endphp

<div class="management-page">

    <div class="management-hero">
        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">
            <div class="hero-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>

            <div>
                <h2>{{ $schedule->name }} — Class Attendance</h2>
                <p>
                    Complete student attendance list for the selected class and date.
                </p>
            </div>
        </div>

        <div class="class-info-grid">
            <div class="info-item">
                <label><i class="bi bi-door-open me-1"></i>Classroom</label>
                <strong>{{ $schedule->classroom ?: 'Not Assigned' }}</strong>
            </div>

            <div class="info-item">
                <label><i class="bi bi-mortarboard me-1"></i>Course</label>
                <strong>{{ $schedule->course ?: 'Not Specified' }}</strong>
            </div>

            <div class="info-item">
                <label><i class="bi bi-bar-chart-steps me-1"></i>Year Level</label>
                <strong>{{ $schedule->year_level ?: '—' }}</strong>
            </div>

            <div class="info-item">
                <label><i class="bi bi-calendar3 me-1"></i>Attendance Date</label>
                <strong>{{ $date->format('M d, Y') }}</strong>
            </div>
        </div>
    </div>

    <div class="management-breadcrumb">
        <i class="bi bi-house-door me-1"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('monitoring.index') }}">Classroom Attendance</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('monitoring.past') }}">Completed Class Attendance</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Class Attendance Details</span>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-card-top">
                <span>Total Students</span>
                <span class="summary-card-icon"><i class="bi bi-people"></i></span>
            </div>
            <strong>{{ $summary['total'] }}</strong>
        </div>

        <div class="summary-card">
            <div class="summary-card-top">
                <span>Present</span>
                <span class="summary-card-icon"><i class="bi bi-check-circle"></i></span>
            </div>
            <strong>{{ $summary['present'] }}</strong>
        </div>

        <div class="summary-card">
            <div class="summary-card-top">
                <span>Late</span>
                <span class="summary-card-icon"><i class="bi bi-clock-history"></i></span>
            </div>
            <strong>{{ $summary['late'] }}</strong>
        </div>

        <div class="summary-card">
            <div class="summary-card-top">
                <span>Absent</span>
                <span class="summary-card-icon"><i class="bi bi-x-circle"></i></span>
            </div>
            <strong>{{ $summary['absent'] }}</strong>
        </div>

        <div class="summary-card">
            <div class="summary-card-top">
                <span>Excused</span>
                <span class="summary-card-icon"><i class="bi bi-file-earmark-check"></i></span>
            </div>
            <strong>{{ $summary['excused'] }}</strong>
        </div>
    </div>

    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-people"></i>
            </div>

            <div>
                <h3>Complete Student Attendance List</h3>
                <p>
                    All students assigned to this schedule and their attendance
                    for {{ $date->format('F d, Y') }}.
                </p>
            </div>
        </div>

        @if($students->isNotEmpty())
            <div class="table-wrap">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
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
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <span class="student-name">
                                        {{ $student->full_name ?: trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $student->student_id ?: '—' }}
                                </td>

                                <td>
                                    {{ $student->monitoring_time_in ?: '—' }}
                                </td>

                                <td>
                                    {{ $student->monitoring_time_out ?: '—' }}
                                </td>

                                <td>
                                    {{ $record?->verification_method
                                        ? ucwords(str_replace('_', ' ', $record->verification_method))
                                        : '—' }}
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass($status) }}">
                                        <i class="bi {{ $statusIcon($status) }}"></i>
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                No students are currently assigned to this schedule.
            </div>
        @endif

        <div class="session-note">
            <i class="bi bi-info-circle me-1"></i>
            This class has {{ $relatedSessions->count() }}
            completed attendance session(s) recorded on this date.
            The roster is displayed once for the schedule and date.
        </div>
    </div>

    <div style="display:flex;gap:9px;flex-wrap:wrap;">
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