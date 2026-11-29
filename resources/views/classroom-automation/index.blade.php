
@extends('layouts.app')

@section('title', 'Classroom Automation')
@section('page-heading', 'Classroom Automation')

@section('content')

@php
    $studentsCount = $studentsInside->count();
    $powerIsOn = (bool) ($automation['should_power_on'] ?? false);
    $powerState = $powerIsOn ? 'ON' : 'OFF';

    $latestStudent = $latestAttendance?->student;

    $latestStudentName = $latestStudent?->full_name
        ?? trim(implode(' ', array_filter([
            $latestStudent?->first_name,
            $latestStudent?->middle_name,
            $latestStudent?->last_name,
        ])))
        ?: 'No recent activity';

    $deviceIdentifier = $device?->device_id ?? '—';
@endphp

<style>
    .management-page { max-width: 1500px; margin: auto; }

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

    /* SUMMARY CARDS */
    .summary-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 3px 14px rgba(0,0,0,.025);
    }

    .summary-label {
        color: #777;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #202938;
        font-size: 25px;
        font-weight: 750;
        line-height: 1.2;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    /* TABLE */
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

    .management-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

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

    .management-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    /* AUTOMATION DETAILS */
    .automation-panel {
        padding: 22px;
    }

    .automation-output {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px;
        border: 1px solid #eeeeee;
        border-radius: 13px;
        margin-bottom: 12px;
    }

    .automation-output:last-child {
        margin-bottom: 0;
    }

    .automation-output-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .automation-output-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(232,121,36,.10);
        color: #e87924;
        font-size: 20px;
        flex-shrink: 0;
    }

    .automation-output-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--bs-body-color);
    }

    .automation-output-description {
        font-size: 12px;
        color: #888;
        margin-top: 3px;
    }

    .automation-device-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #eeeeee;
        font-size: 13px;
    }

    .automation-device-row:first-child {
        padding-top: 0;
    }

    .automation-device-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .automation-device-label {
        color: #888;
    }

    .automation-device-value {
        font-weight: 650;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .automation-panel-heading {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .automation-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .automation-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .automation-status-on {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .automation-status-off {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    @media(max-width:767px) {
        .management-hero { padding: 21px; }
        .management-card-header { padding: 16px 18px; }
        .automation-panel { padding: 17px; }
        .management-table { min-width: 850px; }
        .summary-value { font-size: 22px; }
    }
</style>

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">Classroom Automation</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Monitor classroom occupancy, power status, and ESP32 device connectivity.
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Classroom Automation</span>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Students Inside</div>
                        <div class="summary-value" id="students-inside-count">
                            {{ $studentsCount }}
                        </div>
                    </div>

                    <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Classroom Power</div>
                        <div class="summary-value {{ $powerIsOn ? 'text-success' : 'text-secondary' }}">
                            {{ $powerState }}
                        </div>
                    </div>

                    <div class="summary-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-power"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">ESP32 Connection</div>
                        <div class="summary-value {{ $deviceConnected ? 'text-success' : 'text-danger' }}"
                             style="font-size:21px;">
                            {{ $deviceConnected ? 'Online' : 'Offline' }}
                        </div>
                    </div>

                    <div class="summary-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-cpu"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Latest Activity</div>
                        <div class="summary-value" style="font-size:18px;">
                            {{ $latestAttendance?->updated_at
                                ? $latestAttendance->updated_at->format('h:i A')
                                : '—' }}
                        </div>
                        <div class="text-muted mt-1" style="font-size:11px;">
                            {{ $latestStudentName }}
                        </div>
                    </div>

                    <div class="summary-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- CLASSROOM AUTOMATION STATUS --}}
    <div class="management-card mb-4">

        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Classroom Automation Status
                    </h6>

                    <p class="management-card-subtitle">
                        View automatic power status and connected ESP32 information.
                    </p>
                </div>
            </div>

            <span class="automation-status {{ $powerIsOn ? 'automation-status-on' : 'automation-status-off' }}">
                <span class="automation-status-dot"></span>
                Power {{ $powerState }}
            </span>

        </div>

        <div class="automation-panel">
            <div class="row g-4">

                {{-- POWER CONTROL --}}
                <div class="col-12 col-lg-6">

                    <h6 class="automation-panel-heading">
                        <i class="bi bi-toggles me-2 text-warning"></i>
                        Automatic Power Control
                    </h6>

                    <div class="automation-output">
                        <div class="automation-output-info">
                            <div class="automation-output-icon">
                                <i class="bi bi-fan"></i>
                            </div>

                            <div>
                                <div class="automation-output-name">
                                    Classroom Fan
                                </div>

                                <div class="automation-output-description">
                                    Occupancy-based power status
                                </div>
                            </div>
                        </div>

                        <span class="automation-status {{ $powerIsOn ? 'automation-status-on' : 'automation-status-off' }}">
                            <span class="automation-status-dot"></span>
                            {{ $powerState }}
                        </span>
                    </div>

                    <div class="automation-output">
                        <div class="automation-output-info">
                            <div class="automation-output-icon">
                                <i class="bi bi-lightbulb"></i>
                            </div>

                            <div>
                                <div class="automation-output-name">
                                    Classroom Lights
                                </div>

                                <div class="automation-output-description">
                                    Occupancy-based power status
                                </div>
                            </div>
                        </div>

                        <span class="automation-status {{ $powerIsOn ? 'automation-status-on' : 'automation-status-off' }}">
                            <span class="automation-status-dot"></span>
                            {{ $powerState }}
                        </span>
                    </div>

                </div>

                {{-- DEVICE INFORMATION --}}
                <div class="col-12 col-lg-6">

                    <h6 class="automation-panel-heading">
                        <i class="bi bi-cpu me-2 text-warning"></i>
                        ESP32 Device Information
                    </h6>

                    <div class="automation-device-row">
                        <span class="automation-device-label">Device Name</span>
                        <span class="automation-device-value">
                            {{ $device?->name ?? 'No device registered' }}
                        </span>
                    </div>

                    <div class="automation-device-row">
                        <span class="automation-device-label">Device ID</span>
                        <span class="automation-device-value">
                            {{ $deviceIdentifier }}
                        </span>
                    </div>

                    <div class="automation-device-row">
                        <span class="automation-device-label">Model</span>
                        <span class="automation-device-value">
                            {{ $device?->model ?? '—' }}
                        </span>
                    </div>

                    <div class="automation-device-row">
                        <span class="automation-device-label">Location</span>
                        <span class="automation-device-value">
                            {{ $device?->location ?? '—' }}
                        </span>
                    </div>

                    <div class="automation-device-row">
                        <span class="automation-device-label">Connection</span>
                        <span class="automation-device-value">
                            <span class="automation-status {{ $deviceConnected ? 'automation-status-on' : 'automation-status-off' }}">
                                <span class="automation-status-dot"></span>
                                {{ $deviceConnected ? 'Connected' : 'Offline' }}
                            </span>
                        </span>
                    </div>

                    <div class="automation-device-row">
                        <span class="automation-device-label">Last Heartbeat</span>
                        <span class="automation-device-value">
                            {{ $device?->last_heartbeat_at
                                ? $device->last_heartbeat_at->format('M d, Y h:i A')
                                : 'No heartbeat recorded' }}
                        </span>
                    </div>

                </div>

            </div>
        </div>

    </div>

    {{-- STUDENTS CURRENTLY INSIDE --}}
    <div class="management-card">

        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Students Currently Inside
                    </h6>

                    <p class="management-card-subtitle">
                        View students with an active time-in and no recorded time-out.
                    </p>
                </div>
            </div>

            <span class="automation-status automation-status-on">
                <span class="automation-status-dot"></span>
                {{ $studentsCount }} Inside
            </span>

        </div>

        <div class="table-responsive">
            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Schedule</th>
                        <th>Time In</th>
                        <th>Duration</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($studentsInside as $attendance)

                        @php
                            $student = $attendance->student;

                            $studentName = $student?->full_name
                                ?? trim(implode(' ', array_filter([
                                    $student?->first_name,
                                    $student?->middle_name,
                                    $student?->last_name,
                                ])))
                                ?: 'Unknown Student';

                            $durationMinutes = $attendance->time_in
                                ? max(0, $attendance->time_in->diffInMinutes(now(config('app.timezone', 'Asia/Manila'))))
                                : 0;

                            $durationHours = intdiv((int) $durationMinutes, 60);
                            $remainingMinutes = (int) $durationMinutes % 60;
                        @endphp

                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $studentName }}
                                </div>
                            </td>

                            <td>
                                {{ $student?->student_id ?? '—' }}
                            </td>

                            <td>
                                {{ $attendance->schedule?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $attendance->time_in
                                    ? $attendance->time_in->format('h:i A')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $durationHours > 0 ? $durationHours . 'h ' : '' }}{{ $remainingMinutes }}m
                            </td>

                            <td>
                                <span class="management-status bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Inside
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="management-empty">
                                <i class="bi bi-person-check d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No Students Currently Inside
                                </div>

                                <p class="management-empty-text">
                                    Students with an active time-in and no recorded time-out will appear here.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
