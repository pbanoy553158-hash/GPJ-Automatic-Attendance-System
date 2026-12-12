@extends('layouts.app')

@section('title', 'SMS Notifications')
@section('page-heading', 'SMS Notifications')

@section('content')
<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* PAGE HEADER */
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

    /* TRANSPARENT HERO ICON - SAME AS SCHEDULE MANAGEMENT */
    .hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #f4c99f;
        font-size: 30px;
        flex-shrink: 0;
    }

    /* SUMMARY CARDS */
    .sms-summary-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 19px 20px;
        height: 100%;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .sms-summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20,30,50,.055);
    }

    .sms-summary-label {
        font-size: 13px;
        font-weight: 650;
        color: #777;
        margin-bottom: 7px;
    }

    .sms-summary-value {
        font-size: 28px;
        font-weight: 750;
        color: #202b3c;
        line-height: 1.2;
    }

    .sms-summary-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* MANAGEMENT CARD */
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

    /* TRANSPARENT SECTION ICON - SAME AS SCHEDULE MANAGEMENT */
    .section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #e9b98f;
        font-size: 25px;
        flex-shrink: 0;
    }

    /* SEARCH AND FILTERS */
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

    /* TABLE */
    .management-table {
        width: 100%;
        margin: 0;
        white-space: nowrap;
        border-collapse: collapse;
        border-color: #e9edf2;
    }

    .management-table thead th {
        background: #f8f9fa;
        color: #667085;
        padding: 14px 15px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .035em;
        font-weight: 750;
        border: 1px solid #e9edf2;
        border-top: 0;
    }

    .management-table tbody td {
        padding: 14px 15px;
        font-size: 13px;
        vertical-align: middle;
        border: 1px solid #e9edf2;
        background: transparent;
    }

    .management-table tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    .management-table tbody tr:nth-child(even) {
        background-color: #f5f6f8;
    }

    .management-table tbody tr {
        transition: background-color .15s ease;
    }

    .management-table tbody tr:hover {
        background-color: #fff7f0;
    }

    .management-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* NOTIFICATION INFORMATION */
    .notification-name {
        font-weight: 650;
        color: #333;
        font-size: 13px;
    }

    .notification-subtext {
        color: #888;
        font-size: 12px;
        margin-top: 3px;
    }

    .notification-message {
        color: #666;
        font-size: 12px;
        line-height: 1.5;
        white-space: normal;
        min-width: 220px;
        max-width: 340px;
    }

    .notification-event {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #596579;
        font-size: 12px;
        font-weight: 600;
    }

    /* STATUS BADGES */
    .management-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-delivered {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .status-sent {
        background: rgba(13,110,253,.10);
        color: #0d6efd;
    }

    .status-pending,
    .status-queued {
        background: rgba(255,193,7,.15);
        color: #a66b13;
    }

    .status-failed {
        background: rgba(220,53,69,.10);
        color: #dc3545;
    }

    .status-default {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    /* EMPTY STATE */
    .management-empty {
        text-align: center;
        padding: 48px 20px !important;
        white-space: normal;
        border: 0 !important;
        background: #fff !important;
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

    /* PAGINATION */
    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eeeeee;
    }

    .management-pagination .pagination {
        margin-bottom: 0;
    }

    /* BREADCRUMB */
    .management-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .management-breadcrumb a {
        color: #e87924;
        text-decoration: none;
    }

    .management-breadcrumb a:hover {
        text-decoration: underline;
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-filters {
            padding: 17px 18px;
        }

        .management-pagination {
            padding: 15px 18px;
        }

        .sms-summary-card {
            padding: 16px;
        }

        .sms-summary-value {
            font-size: 25px;
        }

        .sms-summary-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }
    }
</style>

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-chat-dots"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">SMS Notifications</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Monitor guardian notifications and track SMS delivery activity.
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">SMS Notifications</span>
    </div>

    {{-- SMS SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg">
            <div class="sms-summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="sms-summary-label">Total Notifications</div>
                        <div class="sms-summary-value">
                            {{ number_format($totalSms) }}
                        </div>
                    </div>

                    <div class="sms-summary-icon"
                         style="background:rgba(232,121,36,.10);color:#e87924;">
                        <i class="bi bi-chat-square-text"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="sms-summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="sms-summary-label">Pending</div>
                        <div class="sms-summary-value">
                            {{ number_format($pendingSms) }}
                        </div>
                    </div>

                    <div class="sms-summary-icon"
                         style="background:rgba(255,193,7,.13);color:#c28a16;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="sms-summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="sms-summary-label">Sent</div>
                        <div class="sms-summary-value">
                            {{ number_format($sentSms) }}
                        </div>
                    </div>

                    <div class="sms-summary-icon"
                         style="background:rgba(13,110,253,.10);color:#0d6efd;">
                        <i class="bi bi-send"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="sms-summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="sms-summary-label">Delivered</div>
                        <div class="sms-summary-value">
                            {{ number_format($deliveredSms) }}
                        </div>
                    </div>

                    <div class="sms-summary-icon"
                         style="background:rgba(25,135,84,.10);color:#198754;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="sms-summary-card">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="sms-summary-label">Failed</div>
                        <div class="sms-summary-value">
                            {{ number_format($failedSms) }}
                        </div>
                    </div>

                    <div class="sms-summary-icon"
                         style="background:rgba(220,53,69,.10);color:#dc3545;">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN SMS MANAGEMENT CARD --}}
    <div class="management-card">

        {{-- CARD HEADER --}}
        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-chat-left-text"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        SMS Notification History
                    </h6>

                    <p class="management-card-subtitle">
                        View and monitor SMS notifications sent to student guardians.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $notifications->total() }} Records
            </span>

        </div>

        {{-- SEARCH AND FILTERS --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('sms.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-4 col-md-6">
                    <label class="form-label">Search Notifications</label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search recipient, student, or message..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label">SMS Status</label>

                    <select name="status" class="form-select">
                        <option value="">All statuses</option>

                        <option value="pending"
                            @selected(request('status') === 'pending')>
                            Pending
                        </option>

                        <option value="queued"
                            @selected(request('status') === 'queued')>
                            Queued
                        </option>

                        <option value="sent"
                            @selected(request('status') === 'sent')>
                            Sent
                        </option>

                        <option value="delivered"
                            @selected(request('status') === 'delivered')>
                            Delivered
                        </option>

                        <option value="failed"
                            @selected(request('status') === 'failed')>
                            Failed
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label">Event Type</label>

                    <select name="event_type" class="form-select">
                        <option value="">All events</option>

                        @foreach($eventTypes as $eventType)
                            <option value="{{ $eventType }}"
                                @selected(request('event_type') === $eventType)>
                                {{ ucwords(str_replace('_', ' ', $eventType)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="form-label">Notification Date</label>

                    <input type="date"
                           name="date"
                           class="form-control"
                           value="{{ request('date') }}">
                </div>

                <div class="col-lg-2 col-md-3 d-flex gap-2">
                    <button type="submit"
                            class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('sms.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- SMS NOTIFICATION TABLE --}}
        <div class="table-responsive">
            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>Recipient Information</th>
                        <th>Student</th>
                        <th>Event Type</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Notification Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($notifications as $notification)

                        @php
                            $statusClass = match(strtolower($notification->status)) {
                                'delivered' => 'status-delivered',
                                'sent' => 'status-sent',
                                'pending' => 'status-pending',
                                'queued' => 'status-queued',
                                'failed' => 'status-failed',
                                default => 'status-default',
                            };

                            $statusIcon = match(strtolower($notification->status)) {
                                'delivered' => 'bi-check-circle-fill',
                                'sent' => 'bi-send-check-fill',
                                'pending', 'queued' => 'bi-clock-fill',
                                'failed' => 'bi-x-circle-fill',
                                default => 'bi-info-circle-fill',
                            };
                        @endphp

                        <tr>

                            {{-- RECIPIENT INFORMATION --}}
                            <td>
                                <div class="notification-name">
                                    {{ $notification->guardian?->full_name ?? 'Guardian' }}
                                </div>

                                <div class="notification-subtext">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $notification->recipient }}
                                </div>
                            </td>

                            {{-- STUDENT --}}
                            <td>
                                <div class="notification-name">
                                    {{ $notification->student?->full_name ?? 'N/A' }}
                                </div>

                                <div class="notification-subtext">
                                    {{ $notification->student?->student_id ?? 'No student ID' }}
                                </div>
                            </td>

                            {{-- EVENT TYPE --}}
                            <td>
                                <span class="notification-event">
                                    <i class="bi bi-bell text-warning"></i>
                                    {{ ucwords(str_replace('_', ' ', $notification->event_type)) }}
                                </span>
                            </td>

                            {{-- MESSAGE --}}
                            <td>
                                <div class="notification-message">
                                    {{ $notification->message }}
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="management-status {{ $statusClass }}">
                                    <i class="bi {{ $statusIcon }}"></i>
                                    {{ $notification->status }}
                                </span>
                            </td>

                            {{-- NOTIFICATION DATE --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ ($notification->sent_at ?? $notification->created_at)?->format('M d, Y') ?? 'N/A' }}
                                </div>

                                <div class="notification-subtext">
                                    {{ ($notification->sent_at ?? $notification->created_at)?->format('h:i A') ?? '' }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="management-empty">
                                <i class="bi bi-chat-square-text d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No SMS Notifications Found
                                </div>

                                <p class="management-empty-text">
                                    No SMS notifications match your search criteria.
                                    Notifications will appear here when records are created.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($notifications->hasPages())
            <div class="management-pagination">
                {{ $notifications->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
