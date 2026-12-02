
@extends('layouts.app')

@section('title', 'Classroom Attendance Monitoring')
@section('page-heading', 'Classroom Attendance Monitoring')

@section('content')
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

    .hero-icon, .section-icon, .summary-icon {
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

    .management-card, .summary-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .management-card { margin-bottom: 24px; }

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

    .management-filters {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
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

    .btn-filter:hover {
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

    .summary-card {
        padding: 20px;
        height: 100%;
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
        font-size: 19px;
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

    .management-table tbody tr:hover { background: #fffaf5; }
    .management-table tbody tr:last-child td { border-bottom: 0; }

    .monitoring-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-verified, .badge-recorded, .badge-present {
        color: #157347;
        background: #d1e7dd;
    }

    .badge-rejected, .badge-not-recorded, .badge-absent {
        color: #b02a37;
        background: #f8d7da;
    }

    .badge-late {
        color: #997404;
        background: #fff3cd;
    }

    .badge-neutral {
        color: #495057;
        background: #e9ecef;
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

    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eee;
    }

    .management-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .monitoring-live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #198754;
        font-size: 12px;
        font-weight: 600;
    }

    .monitoring-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #198754;
        display: inline-block;
        animation: monitoringPulse 1.5s infinite;
    }

    @keyframes monitoringPulse {
        0% { box-shadow: 0 0 0 0 rgba(25,135,84,.4); }
        70% { box-shadow: 0 0 0 7px rgba(25,135,84,0); }
        100% { box-shadow: 0 0 0 0 rgba(25,135,84,0); }
    }

    @media(max-width:767px) {
        .management-hero { padding: 21px; }
        .management-card-header { padding: 16px 18px; }
        .management-filters { padding: 17px 18px; }
        .management-pagination { padding: 15px 18px; }
        .management-hero .btn { width: 100%; }
        .management-table { min-width: 1100px; }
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
                    <i class="bi bi-activity"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">Classroom Attendance Monitoring</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Monitor student attendance, RFID and fingerprint verification in real time.
                    </p>
                </div>
            </div>

            <button type="button" class="btn btn-light px-3 py-2"
                    id="refresh-monitoring">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </button>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Classroom Attendance</span>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Total Events Today</div>
                        <div class="summary-value" id="summary-total">
                            {{ $summary['total_events'] ?? 0 }}
                        </div>
                    </div>
                    <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Identity Verified</div>
                        <div class="summary-value text-success" id="summary-verified">
                            {{ $summary['verified'] ?? 0 }}
                        </div>
                    </div>
                    <div class="summary-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Rejected Verifications</div>
                        <div class="summary-value text-danger" id="summary-rejected">
                            {{ $summary['rejected'] ?? 0 }}
                        </div>
                    </div>
                    <div class="summary-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-shield-x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Official Attendance Today</div>
                        <div class="summary-value text-warning" id="summary-attendance">
                            {{ $summary['attendance_entries'] ?? 0 }}
                        </div>
                    </div>
                    <div class="summary-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="summary-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="summary-label">Students Currently Inside</div>
                        <div class="summary-value text-primary" id="summary-inside">
                            {{ $summary['students_inside'] ?? 0 }}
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
                        <div class="summary-label">Classroom Power Status</div>
                        <div class="summary-value text-success" id="summary-power">
                            {{ $summary['classroom_power'] ?? 'OFF' }}
                        </div>
                    </div>
                    <div class="summary-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTERS --}}
    <div class="management-card">

        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-funnel"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Attendance Filters</h6>
                    <p class="management-card-subtitle">
                        Search by student, RFID UID, device, or select an event date.
                    </p>
                </div>
            </div>
        </div>

        <div class="management-filters">
            <form method="GET" action="{{ route('monitoring.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-6">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Student name, student ID, RFID UID, device..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label">Verification Result</label>
                    <select name="result" class="form-select">
                        <option value="">All results</option>
                        <option value="verified" @selected(request('result') === 'verified')>
                            Verified
                        </option>
                        <option value="rejected" @selected(request('result') === 'rejected')>
                            Rejected
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="date" class="form-control"
                           value="{{ request('date') }}">
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i> Search
                    </button>

                    <a href="{{ route('monitoring.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- OFFICIAL ATTENDANCE RECORDS --}}
    <div class="management-card">

        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Classroom Attendance Records</h6>
                    <p class="management-card-subtitle">
                        Official attendance records, including Time In, Time Out, duration, and status.
                    </p>
                </div>
            </div>

            <span class="monitoring-live-indicator">
                <span class="monitoring-live-dot"></span>
                Live Monitoring
            </span>
        </div>

        <div class="table-responsive">
            <table class="table management-table align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Course / Year / Section</th>
                        <th>Class / Schedule</th>
                        <th>Date</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Verification</th>
                        <th>Device</th>
                    </tr>
                </thead>

                <tbody id="monitoring-attendance-body">
                    @include('monitoring.partials.attendance')
                </tbody>
            </table>
        </div>
    </div>

    {{-- VERIFICATION LOGS --}}
    <div class="management-card">

        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-list-check"></i>
                </div>

                <div>
                    <h6 class="management-card-title">RFID & Fingerprint Verification Logs</h6>
                    <p class="management-card-subtitle">
                        Every successful and rejected verification attempt from the device.
                    </p>
                </div>
            </div>

            <div class="text-end">
                <div class="monitoring-live-indicator">
                    <span class="monitoring-live-dot"></span>
                    Live Monitoring
                </div>

                <div class="text-muted mt-1" style="font-size:11px;"
                     id="monitoring-update-status">
                    Last updated: {{ now()->format('M d, Y h:i:s A') }}
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table management-table align-middle">
                <thead>
                    <tr>
                        <th>Date / Time</th>
                        <th>Student</th>
                        <th>Device</th>
                        <th>RFID UID</th>
                        <th>Fingerprint ID</th>
                        <th>Identity</th>
                        <th>Attendance Result</th>
                        <th>Message</th>
                    </tr>
                </thead>

                <tbody id="monitoring-log-body">
                    @include('monitoring.partials.logs')
                </tbody>
            </table>
        </div>

        <div class="management-pagination" id="monitoring-pagination">
            {{ $logs->withQueryString()->links() }}
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const refreshButton = document.getElementById('refresh-monitoring');
    const logBody = document.getElementById('monitoring-log-body');
    const attendanceBody = document.getElementById('monitoring-attendance-body');
    const updateStatus = document.getElementById('monitoring-update-status');
    const pagination = document.getElementById('monitoring-pagination');

    const feedUrl = @json(route('monitoring.feed'));

    const filters = @json(request()->only([
        'search',
        'result',
        'date'
    ]));

    const params = new URLSearchParams();

    Object.entries(filters).forEach(([key, value]) => {
        if (value !== null && value !== '') {
            params.append(key, value);
        }
    });

    const finalFeedUrl = params.toString()
        ? feedUrl + '?' + params.toString()
        : feedUrl;

    let isRefreshing = false;

    function updateSummary(summary) {

        if (!summary) return;

        document.getElementById('summary-total').textContent =
            summary.total_events ?? 0;

        document.getElementById('summary-verified').textContent =
            summary.verified ?? 0;

        document.getElementById('summary-rejected').textContent =
            summary.rejected ?? 0;

        document.getElementById('summary-attendance').textContent =
            summary.attendance_entries ?? 0;

        document.getElementById('summary-inside').textContent =
            summary.students_inside ?? 0;

        document.getElementById('summary-power').textContent =
            summary.classroom_power ?? 'OFF';
    }

    function refreshMonitoring() {

        if (isRefreshing) return;

        isRefreshing = true;

        if (refreshButton) {
            refreshButton.disabled = true;
            refreshButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Refreshing';
        }

        fetch(finalFeedUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            cache: 'no-store'
        })

        .then(response => {

            if (!response.ok) {
                throw new Error('Unable to refresh monitoring data.');
            }

            return response.json();
        })

        .then(data => {

            if (logBody && data.html !== undefined) {
                logBody.innerHTML = data.html;
            }

            if (attendanceBody && data.attendance_html !== undefined) {
                attendanceBody.innerHTML = data.attendance_html;
            }

            updateSummary(data.summary);

            if (updateStatus) {
                updateStatus.textContent =
                    'Last updated: ' + (data.updated_at ?? 'Just now');
            }
        })

        .catch(error => {

            console.error(error);

            if (updateStatus) {
                updateStatus.textContent =
                    'Unable to refresh. Retrying automatically.';
            }
        })

        .finally(() => {

            isRefreshing = false;

            if (refreshButton) {
                refreshButton.disabled = false;
                refreshButton.innerHTML =
                    '<i class="bi bi-arrow-clockwise me-1"></i> Refresh';
            }
        });
    }

    if (refreshButton) {
        refreshButton.addEventListener('click', refreshMonitoring);
    }

    // Automatically refresh every 10 seconds.
    setInterval(refreshMonitoring, 10000);

});
</script>
@endpush
