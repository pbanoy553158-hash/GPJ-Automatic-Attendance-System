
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
        padding: 27px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 20px;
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
    }

    .info-item {
        padding: 13px;
        background: #f8fafc;
        border: 1px solid #edf0f4;
        border-radius: 10px;
    }

    .info-item label {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .info-item strong {
        color: #172033;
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

    .summary-card span {
        display: block;
        color: #64748b;
        font-size: 11px;
        font-weight: 650;
        margin-bottom: 7px;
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
        background: #fff1e6;
        color: #e87924;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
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

    .student-number {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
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
@endphp

<div class="management-page">

    <div class="management-hero">
        <h2>{{ $schedule->name }} — Class Attendance</h2>
        <p>
            Complete student attendance list for the selected class and date.
        </p>

        <div class="class-info-grid">
            <div class="info-item">
                <label>Classroom</label>
                <strong>{{ $schedule->classroom ?: 'Not Assigned' }}</strong>
            </div>

            <div class="info-item">
                <label>Course</label>
                <strong>{{ $schedule->course ?: 'Not Specified' }}</strong>
            </div>

            <div class="info-item">
                <label>Year Level</label>
                <strong>{{ $schedule->year_level ?: '—' }}</strong>
            </div>

            <div class="info-item">
                <label>Attendance Date</label>
                <strong>{{ $date->format('M d, Y') }}</strong>
            </div>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <span>Total Students</span>
            <strong>{{ $summary['total'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Present</span>
            <strong>{{ $summary['present'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Late</span>
            <strong>{{ $summary['late'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Absent</span>
            <strong>{{ $summary['absent'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Excused</span>
            <strong>{{ $summary['excused'] }}</strong>
        </div>
    </div>

    <div class="management-card">
        <div class="section-heading">
            <div class="section-icon">
                <i class="fas fa-users"></i>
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
            This class has {{ $relatedSessions->count() }}
            completed attendance session(s) recorded on this date.
            The roster is displayed once for the schedule and date.
        </div>
    </div>

    <div style="display:flex;gap:9px;flex-wrap:wrap;">
        <a href="{{ route('monitoring.past') }}" class="btn-light">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Class Attendance History
        </a>

        <a href="{{ route('monitoring.index') }}" class="btn-orange">
            <i class="fas fa-desktop mr-1"></i>
            Attendance Monitoring
        </a>
    </div>

</div>
@endsection
