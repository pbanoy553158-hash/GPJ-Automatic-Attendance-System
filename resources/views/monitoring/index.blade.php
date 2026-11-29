
@extends('layouts.app')

@section('title', 'Attendance Monitoring')
@section('page-heading', 'Attendance Monitoring')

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

    .management-filters {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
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

    .management-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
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

    .btn-filter:hover,
    .btn-filter:focus {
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

    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eeeeee;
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
                    <h3 class="fw-bold mb-1">Attendance Monitoring</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Monitor RFID and fingerprint verification events in real time.
                    </p>
                </div>
            </div>

            <button type="button"
                    class="btn btn-light px-3 py-2"
                    id="refresh-monitoring">
                <i class="bi bi-arrow-clockwise me-1"></i>
                Refresh
            </button>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Attendance Monitoring</span>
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
                        <div class="summary-label">Attendance Entries Today</div>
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

    </div>

    {{-- MAIN MONITORING CARD --}}
    <div class="management-card">

        {{-- CARD HEADER --}}
        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-list-check"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Verification Logs
                    </h6>

                    <p class="management-card-subtitle">
                        View RFID and fingerprint verification activity and attendance results.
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

        {{-- FILTERS --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('monitoring.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-6">
                    <label class="form-label">Search Attendance Event</label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search student, RFID UID, device..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label">Verification Result</label>

                    <select name="result" class="form-select">
                        <option value="">All results</option>

                        <option value="verified"
                            @selected(request('result') === 'verified')>
                            Verified
                        </option>

                        <option value="rejected"
                            @selected(request('result') === 'rejected')>
                            Rejected
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label">Event Date</label>

                    <input type="date"
                           name="date"
                           class="form-control"
                           value="{{ request('date') }}">
                </div>

                <div class="col-lg-2 col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('monitoring.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- TABLE --}}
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
                        <th>Attendance</th>
                        <th>Message</th>
                    </tr>
                </thead>

                <tbody id="monitoring-log-body">
                    @include('monitoring.partials.logs')
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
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
    const updateStatus = document.getElementById('monitoring-update-status');

    const totalEvents = document.getElementById('summary-total');
    const verifiedEvents = document.getElementById('summary-verified');
    const rejectedEvents = document.getElementById('summary-rejected');
    const attendanceEntries = document.getElementById('summary-attendance');

    const feedUrl = @json(route('monitoring.feed', request()->query()));

    let isRefreshing = false;

    function refreshMonitoring() {

        if (isRefreshing) {
            return;
        }

        isRefreshing = true;

        if (refreshButton) {
            refreshButton.disabled = true;
            refreshButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Refreshing';
        }

        fetch(feedUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            cache: 'no-store'
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to refresh attendance monitoring.');
            }

            return response.json();
        })
        .then(data => {

            if (data.html !== undefined && logBody) {
                logBody.innerHTML = data.html;
            }

            if (data.summary) {

                if (totalEvents) {
                    totalEvents.textContent = data.summary.total_events ?? 0;
                }

                if (verifiedEvents) {
                    verifiedEvents.textContent = data.summary.verified ?? 0;
                }

                if (rejectedEvents) {
                    rejectedEvents.textContent = data.summary.rejected ?? 0;
                }

                if (attendanceEntries) {
                    attendanceEntries.textContent =
                        data.summary.attendance_entries ?? 0;
                }
            }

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

    // Refresh automatically every 10 seconds.
    setInterval(refreshMonitoring, 10000);

});
</script>
@endpush
