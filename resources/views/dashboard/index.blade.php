
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    .dashboard-page {
        width: 100%;
    }

    /* Dashboard heading */
    .dashboard-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .dashboard-heading h2 {
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.7px;
        color: var(--bs-emphasis-color);
        margin-bottom: 5px;
    }

    .dashboard-heading p {
        font-size: 13px;
        color: var(--bs-secondary-color);
        margin: 0;
    }

    /* Summary cards */
    .stat-card-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .stat-card {
        height: 100%;
        min-height: 112px;
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        padding: 19px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .035);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card-link:hover .stat-card {
        transform: translateY(-4px);
        border-color: #93c5fd;
        box-shadow: 0 9px 24px rgba(37, 99, 235, .11);
    }

    .stat-card-left {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .stat-icon.blue {
        color: #2563eb;
        background: #eff6ff;
    }

    .stat-icon.green {
        color: #16a34a;
        background: #f0fdf4;
    }

    .stat-icon.orange {
        color: #ea580c;
        background: #fff7ed;
    }

    .stat-icon.red {
        color: #dc2626;
        background: #fef2f2;
    }

    .stat-icon.purple {
        color: #9333ea;
        background: #faf5ff;
    }

    .stat-icon.cyan {
        color: #0891b2;
        background: #ecfeff;
    }

    .stat-icon.yellow {
        color: #ca8a04;
        background: #fefce8;
    }

    .stat-label {
        display: block;
        color: var(--bs-secondary-color);
        font-size: 12px;
        font-weight: 650;
        line-height: 1.4;
        margin-bottom: 0;
    }

    .stat-card-right {
        margin-left: auto;
        text-align: right;
        flex-shrink: 0;
    }

    .stat-value {
        color: var(--bs-emphasis-color);
        font-size: 29px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -.8px;
        font-variant-numeric: tabular-nums;
    }

    /* Content cards */
    .content-card {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .035);
    }

    .card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .card-heading h5 {
        font-size: 15px;
        font-weight: 750;
        color: var(--bs-emphasis-color);
        margin-bottom: 5px;
    }

    .card-heading p {
        font-size: 12px;
        color: var(--bs-secondary-color);
        margin: 0;
    }

    .chart-period {
        padding: 7px 11px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .chart-container {
        position: relative;
        height: 280px;
        width: 100%;
    }

    .chart-container-small {
        height: 280px;
    }

    /* Tables */
    .dashboard-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .dashboard-table thead th {
        background: #f1f5f9;
        color: #475569;
        padding: 13px 14px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }

    .dashboard-table tbody td {
        padding: 13px 14px;
        font-size: 12px;
        vertical-align: middle;
        border-color: var(--bs-border-color);
    }

    .dashboard-table tbody tr:hover {
        background: #f8fbff;
    }

    .table-person {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-avatar {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .table-person strong {
        display: block;
        color: var(--bs-emphasis-color);
        font-size: 12px;
        font-weight: 700;
    }

    .table-person small,
    .dashboard-table td small {
        display: block;
        color: var(--bs-secondary-color);
        font-size: 10px;
        margin-top: 3px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        text-transform: capitalize;
    }

    .status-present,
    .status-active,
    .status-sent,
    .status-delivered,
    .status-online {
        background: #dcfce7;
        color: #15803d;
    }

    .status-late,
    .status-pending,
    .status-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .status-absent,
    .status-failed,
    .status-offline,
    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-excused {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .empty-state {
        text-align: center;
        padding: 30px 15px !important;
        color: var(--bs-secondary-color);
        font-size: 12px;
    }

    .empty-state i {
        display: block;
        font-size: 25px;
        margin-bottom: 8px;
        color: #94a3b8;
    }

    .view-all-link {
        color: #2563eb;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap;
    }

    .view-all-link:hover {
        color: #1d4ed8;
    }

    @media(max-width: 767px) {
        .dashboard-heading h2 {
            font-size: 21px;
        }

        .stat-card {
            min-height: 105px;
            padding: 15px;
        }

        .stat-value {
            font-size: 25px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            font-size: 18px;
        }

        .content-card {
            padding: 16px;
        }

        .chart-container,
        .chart-container-small {
            height: 240px;
        }
    }
</style>

<div class="dashboard-page">

    {{-- DASHBOARD HEADING --}}
    <div class="dashboard-heading">
        <div>
            <h2>Dashboard Overview</h2>
            <p>
                Welcome back, {{ auth()->user()->name }}.
                Here's an overview of your attendance system.
            </p>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        @foreach($cards as $card)

            @php
                $label = strtolower($card['label']);

                $destination = route('dashboard');

                if (
                    str_contains($label, 'student') &&
                    !str_contains($label, 'present') &&
                    !str_contains($label, 'absent') &&
                    !str_contains($label, 'late')
                ) {
                    $destination = route('students.index');
                } elseif (str_contains($label, 'guardian')) {
                    $destination = route('guardians.index');
                } elseif (str_contains($label, 'rfid')) {
                    $destination = route('rfid.index');
                } elseif (str_contains($label, 'fingerprint')) {
                    $destination = route('fingerprints.index');
                } elseif (str_contains($label, 'device')) {
                    $destination = route('modules.placeholder', ['module' => 'devices']);
                } elseif (str_contains($label, 'schedule')) {
                    $destination = route('modules.placeholder', ['module' => 'schedules']);
                } elseif (str_contains($label, 'sms') || str_contains($label, 'notification')) {
                    $destination = route('modules.placeholder', ['module' => 'sms']);
                } elseif (
                    str_contains($label, 'attendance') ||
                    str_contains($label, 'present') ||
                    str_contains($label, 'absent') ||
                    str_contains($label, 'late')
                ) {
                    $destination = route('modules.placeholder', ['module' => 'records']);
                } elseif (str_contains($label, 'report')) {
                    $destination = route('modules.placeholder', ['module' => 'reports']);
                } elseif (str_contains($label, 'user')) {
                    $destination = route('modules.placeholder', ['module' => 'users']);
                }
            @endphp

            <div class="col-12 col-sm-6 col-xl-3">

                <a href="{{ $destination }}" class="stat-card-link">

                    <div class="stat-card">

                        <div class="stat-card-left">

                            <div class="stat-icon {{ $card['color'] }}">
                                <i class="bi {{ $card['icon'] }}"></i>
                            </div>

                            <div>
                                <span class="stat-label">
                                    {{ $card['label'] }}
                                </span>
                            </div>

                        </div>

                        <div class="stat-card-right">
                            <div class="stat-value">
                                {{ $card['value'] }}
                            </div>
                        </div>

                    </div>

                </a>

            </div>

        @endforeach

    </div>

    {{-- ATTENDANCE CHARTS --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-xl-8">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Attendance Trends</h5>
                        <p>Present, late, and absent student records</p>
                    </div>

                    <span class="chart-period">Last 7 Days</span>
                </div>

                <div class="chart-container">
                    <canvas id="attendanceChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Today's Attendance</h5>
                        <p>Attendance status distribution</p>
                    </div>
                </div>

                <div class="chart-container chart-container-small">
                    <canvas id="statusChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Attendance by Course</h5>
                        <p>Today's recorded attendance by course</p>
                    </div>
                </div>

                <div class="chart-container">
                    <canvas id="courseChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>SMS Activity</h5>
                        <p>Notification status over the last 7 days</p>
                    </div>
                </div>

                <div class="chart-container">
                    <canvas id="smsChart"></canvas>
                </div>

            </div>
        </div>

    </div>

    {{-- RECENT ATTENDANCE --}}
    <div class="content-card mb-4">

        <div class="card-heading">
            <div>
                <h5>Recent Attendance</h5>
                <p>Latest attendance records for today</p>
            </div>

            <a href="{{ route('modules.placeholder', ['module' => 'records']) }}"
               class="view-all-link">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table align-middle">

                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentAttendance as $record)

                        <tr>
                            <td>
                                <div class="table-person">
                                    <div class="table-avatar">
                                        {{ strtoupper(substr($record->student?->first_name ?? '?', 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $record->student?->full_name ?? 'Deleted Student' }}
                                        </strong>

                                        <small>
                                            {{ $record->student?->course ?? 'No course assigned' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $record->student?->student_id ?? '—' }}</td>

                            <td>{{ $record->time_in?->format('h:i A') ?? '—' }}</td>

                            <td>{{ $record->time_out?->format('h:i A') ?? '—' }}</td>

                            <td>
                                <span class="status-badge status-{{ strtolower($record->status) }}">
                                    {{ ucfirst($record->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-calendar-x"></i>
                                No attendance records for today.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- LOWER TABLES --}}
    <div class="row g-3 mb-4">

        {{-- CURRENTLY PRESENT --}}
        <div class="col-12 col-xl-6">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Currently Present</h5>
                        <p>Students who have not recorded Time Out</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table align-middle">

                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Time In</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($currentlyPresentStudents as $record)

                                <tr>
                                    <td>
                                        <strong>
                                            {{ $record->student?->full_name ?? 'Deleted Student' }}
                                        </strong>

                                        <small>
                                            {{ $record->student?->student_id ?? '—' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $record->time_in?->format('h:i A') ?? '—' }}
                                    </td>

                                    <td>
                                        <span class="status-badge status-{{ strtolower($record->status) }}">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        No students currently present.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        {{-- RECENT STUDENTS --}}
        <div class="col-12 col-xl-6">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Recently Registered Students</h5>
                        <p>Latest student registrations</p>
                    </div>

                    <a href="{{ route('students.index') }}" class="view-all-link">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table align-middle">

                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentStudents as $student)

                                <tr>
                                    <td>
                                        <div class="table-person">
                                            <div class="table-avatar">
                                                {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <strong>{{ $student->full_name }}</strong>
                                                <small>
                                                    {{ $student->course ?? 'No course assigned' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $student->student_id }}</td>

                                    <td>
                                        <span class="status-badge status-{{ strtolower($student->enrollment_status) }}">
                                            {{ ucfirst($student->enrollment_status) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        No students registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        {{-- RECENT SMS --}}
        <div class="col-12 col-xl-6">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Recent SMS Notifications</h5>
                        <p>Latest notification records</p>
                    </div>

                    <a href="{{ route('modules.placeholder', ['module' => 'sms']) }}"
                       class="view-all-link">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table align-middle">

                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Recipient</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentSms as $sms)

                                <tr>
                                    <td>
                                        {{ $sms->student?->full_name ?? '—' }}
                                    </td>

                                    <td>{{ $sms->recipient }}</td>

                                    <td>
                                        <span class="status-badge status-{{ strtolower($sms->status) }}">
                                            {{ ucfirst($sms->status) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        No SMS notifications recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        {{-- DEVICE ACTIVITIES --}}
        <div class="col-12 col-xl-6">
            <div class="content-card h-100">

                <div class="card-heading">
                    <div>
                        <h5>Device Activities</h5>
                        <p>Registered attendance devices</p>
                    </div>

                    <a href="{{ route('modules.placeholder', ['module' => 'devices']) }}"
                       class="view-all-link">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table align-middle">

                        <thead>
                            <tr>
                                <th>Device</th>
                                <th>Device ID</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($devices as $device)

                                <tr>
                                    <td>
                                        <strong>{{ $device->name }}</strong>

                                        <small>
                                            {{ $device->model ?? 'Model not specified' }}
                                        </small>
                                    </td>

                                    <td>{{ $device->device_id }}</td>

                                    <td>
                                        <span class="status-badge status-{{ strtolower($device->status) }}">
                                            {{ ucfirst($device->status) }}
                                        </span>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        No devices registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>

    {{-- CHART DATA --}}
    <script type="application/json" id="attendance-chart-data">
        @json($attendanceChart)
    </script>

    <script type="application/json" id="status-chart-data">
        @json($statusChart)
    </script>

    <script type="application/json" id="course-chart-data">
        @json($courseChart)
    </script>

    <script type="application/json" id="sms-chart-data">
        @json($smsChart)
    </script>

</div>

@endsection
