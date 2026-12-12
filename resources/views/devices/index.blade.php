@extends('layouts.app')

@section('title', 'Device Management')
@section('page-heading', 'Device Management')

@section('content')

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* HERO */

    .management-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .management-hero::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -65px;
        top: -125px;
        pointer-events: none;
    }

    .management-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 30px solid rgba(255,255,255,.045);
        border-radius: 50%;
        right: 85px;
        bottom: -145px;
        pointer-events: none;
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

    .hero-title {
        font-size: 26px;
        font-weight: 750;
        letter-spacing: -.45px;
        margin: 0 0 5px;
        line-height: 1.3;
    }

    .hero-subtitle {
        color: rgba(255,255,255,.68);
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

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

    /* GENERAL CARDS */

    .management-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        margin-bottom: 22px;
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

    .management-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .management-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--bs-body-color);
        margin: 0 0 4px;
    }

    .management-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
        line-height: 1.5;
    }

    /* SECTION ICONS */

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

    /* BUTTONS */

    .management-page .btn {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        transition: .18s ease;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 17px;
        border-radius: 9px;
        background: #e87924;
        border: 1px solid #e87924;
        color: #fff;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: .2s ease;
        position: relative;
        z-index: 1;
    }

    .btn-add:hover {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
    }

    /* SUMMARY CARDS */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .summary-card {
        position: relative;
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 19px 20px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        min-width: 0;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20,30,50,.055);
    }

    .summary-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 13px;
    }

    .summary-label {
        color: #777;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.4;
    }

    .summary-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        font-size: 19px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .summary-number {
        font-size: 28px;
        line-height: 1.2;
        font-weight: 750;
        color: #202b3c;
        letter-spacing: -.5px;
    }

    .summary-total .summary-icon {
        background: #eef2f8;
        color: #34445f;
    }

    .summary-active .summary-icon {
        background: #e8f7ee;
        color: #198754;
    }

    .summary-online .summary-icon {
        background: #e8f7ee;
        color: #198754;
    }

    /* FORM CONTROLS */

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

    .management-filters {
        padding: 20px 22px;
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
        white-space: nowrap;
    }

    /* DEVICE TOKEN ALERT */

    .device-token-alert {
        position: relative;
        background: #fffaf3;
        border: 1px solid #f0d9b9;
        border-radius: 15px;
        padding: 19px 21px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
    }

    .device-token-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 7px;
    }

    .device-token-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #fff0dc;
        color: #d17b19;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .device-token-title {
        color: #80500f;
        font-size: 14px;
        font-weight: 750;
        margin: 0;
    }

    .device-token-description {
        color: #8b7659;
        font-size: 12px;
        line-height: 1.6;
        margin: 0 0 14px;
    }

    .device-token-info {
        color: #5f513d;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .device-token-info strong {
        color: #3c3328;
    }

    .device-token-input {
        background: #fff !important;
        font-family: monospace;
        letter-spacing: .3px;
    }

    .btn-copy-token {
        background: #172033;
        border: 1px solid #172033;
        color: #fff;
        padding: 0 16px;
        font-size: 12px;
        font-weight: 650;
    }

    .btn-copy-token:hover {
        background: #263b59;
        border-color: #263b59;
        color: #fff;
    }

    /* DEVICE TABLE */

    .management-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .management-table thead th {
        background: #f8f9fb;
        color: #687386;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .045em;
        padding: 14px 13px;
        border-top: 0;
        border-bottom: 1px solid #e9edf2;
        white-space: nowrap;
    }

    .management-table tbody td {
        padding: 14px 13px;
        font-size: 13px;
        color: #465064;
        border-bottom: 1px solid #eeeeee;
        vertical-align: middle;
    }

    .management-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .management-table tbody tr {
        transition: background .15s ease;
    }

    .management-table tbody tr:hover {
        background: #fffaf5;
    }

    .device-name {
        color: #273449;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .device-meta {
        color: #9299a5;
        font-size: 11px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .device-location {
        color: #566174;
        font-size: 13px;
    }

    .device-heartbeat {
        color: #697386;
        font-size: 12px;
        white-space: nowrap;
    }

    /* CONNECTION BADGES */

    .device-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .device-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .device-status.online {
        background: #e8f7ee;
        color: #198754;
    }

    .device-status.offline {
        background: #fdecec;
        color: #dc3545;
    }

    .device-status.inactive {
        background: #f0f1f3;
        color: #697386;
    }

    /* ACTION BUTTONS */

    .device-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
    }

    .device-actions .btn {
        min-height: 31px;
        padding: 5px 10px;
        font-size: 11px;
        white-space: nowrap;
    }

    .btn-device-edit {
        color: #34445f;
        border-color: #cbd3df;
        background: #fff;
    }

    .btn-device-edit:hover {
        background: #eef2f8;
        border-color: #34445f;
        color: #263b59;
    }

    .btn-device-toggle {
        color: #687386;
        border-color: #d7dce3;
        background: #fff;
    }

    .btn-device-toggle:hover {
        background: #f0f2f5;
        border-color: #aeb7c4;
        color: #34445f;
    }

    .btn-device-rotate {
        color: #dc3545;
        border-color: #f0c7cb;
        background: #fff;
    }

    .btn-device-rotate:hover {
        color: #fff;
        background: #dc3545;
        border-color: #dc3545;
    }

    /* TABLE FOOTER */

    .management-card-footer {
        padding: 15px 20px;
        border-top: 1px solid #eeeeee;
        background: var(--bs-body-bg);
    }

    .management-card-footer nav p {
        margin-bottom: 0;
    }

    .management-card-footer .pagination {
        margin-bottom: 0;
    }

    .management-card-footer .page-link {
        font-size: 12px;
        color: #34445f;
    }

    .management-card-footer .page-item.active .page-link {
        background: #e87924;
        border-color: #e87924;
        color: #fff;
    }

    /* EMPTY STATE */

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-state-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        border-radius: 16px;
        background: #f1f3f6;
        color: #8791a1;
        font-size: 25px;
    }

    .empty-state-title {
        color: #354258;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .empty-state-description {
        color: #9299a5;
        font-size: 12px;
        margin: 0;
    }

    /* RESPONSIVE */

    @media(max-width: 1200px) {
        .management-table {
            min-width: 950px;
        }
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .hero-icon {
            font-size: 25px;
        }

        .hero-title {
            font-size: 20px;
            letter-spacing: -.3px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .summary-card {
            padding: 16px;
        }

        .summary-number {
            font-size: 25px;
        }

        .summary-label {
            font-size: 12px;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-filters {
            padding: 17px 18px;
        }

        .device-token-alert {
            padding: 16px;
        }

        .device-token-alert .input-group {
            flex-wrap: wrap;
            gap: 8px;
        }

        .device-token-alert .input-group .form-control {
            width: 100%;
            border-radius: 9px !important;
        }

        .device-token-alert .input-group .btn {
            width: 100%;
            min-height: 40px;
            border-radius: 9px !important;
        }

        .management-card-footer {
            padding: 13px 15px;
        }
    }

    @media(max-width: 420px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .summary-card {
            padding: 15px 17px;
        }

        .summary-card-top {
            margin-bottom: 9px;
        }
    }
</style>

<div class="management-page">

    {{-- PAGE HERO --}}
    <div class="management-hero">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-cpu"></i>
                </div>

                <div>
                    <h3 class="hero-title">Device Management</h3>
                    <p class="hero-subtitle">
                        Register attendance devices, monitor connection status, and manage device credentials.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.devices.create') }}" class="btn-add">
                <i class="bi bi-plus-lg"></i>
                Register Device
            </a>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Device Management</span>
    </div>

    {{-- NEW DEVICE CREDENTIALS --}}
    @if(session('newDeviceCredentials'))
        <div class="device-token-alert" role="alert">

            <div class="device-token-heading">
                <div class="device-token-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h6 class="device-token-title">
                        Save This Device Token Now
                    </h6>
                    <div class="small text-muted">
                        New device credentials generated successfully.
                    </div>
                </div>
            </div>

            <p class="device-token-description">
                This token is displayed only once. Store it securely and configure your attendance device before connecting it to the system.
            </p>

            <div class="device-token-info">
                <strong>Device ID:</strong>
                {{ session('newDeviceCredentials.device_id') }}
            </div>

            <div class="input-group">
                <input id="device-token"
                       class="form-control device-token-input"
                       value="{{ session('newDeviceCredentials.device_token') }}"
                       readonly>

                <button class="btn btn-copy-token"
                        type="button"
                        onclick="copyDeviceToken()">
                    <i class="bi bi-clipboard me-1"></i>
                    Copy Token
                </button>
            </div>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="summary-grid">

        <div class="summary-card summary-total">
            <div class="summary-card-top">
                <span class="summary-label">Registered Devices</span>

                <span class="summary-icon">
                    <i class="bi bi-cpu"></i>
                </span>
            </div>

            <div class="summary-number">
                {{ $summary['total'] ?? 0 }}
            </div>
        </div>

        <div class="summary-card summary-active">
            <div class="summary-card-top">
                <span class="summary-label">Active Devices</span>

                <span class="summary-icon">
                    <i class="bi bi-check-circle"></i>
                </span>
            </div>

            <div class="summary-number">
                {{ $summary['active'] ?? 0 }}
            </div>
        </div>

        <div class="summary-card summary-online">
            <div class="summary-card-top">
                <span class="summary-label">Online Now</span>

                <span class="summary-icon">
                    <i class="bi bi-wifi"></i>
                </span>
            </div>

            <div class="summary-number">
                {{ $summary['online'] ?? 0 }}
            </div>
        </div>

    </div>

    {{-- DEVICE RECORDS --}}
    <div class="management-card">

        {{-- SECTION HEADER --}}
        <div class="management-card-header">

            <div class="management-card-heading">
                <div class="section-icon">
                    <i class="bi bi-hdd-network"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Registered Devices</h6>
                    <p class="management-card-subtitle">
                        View, search, and manage connected attendance devices.
                    </p>
                </div>
            </div>

        </div>

        {{-- FILTERS --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('admin.devices.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-6">
                    <label class="form-label" for="device-search">
                        Search Devices
                    </label>

                    <input id="device-search"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Name, device ID, or location">
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label" for="device-status">
                        Connection / Status
                    </label>

                    <select id="device-status"
                            name="status"
                            class="form-select">

                        <option value="">All Devices</option>

                        <option value="online"
                            @selected(request('status') === 'online')>
                            Online
                        </option>

                        <option value="offline"
                            @selected(request('status') === 'offline')>
                            Offline
                        </option>

                        <option value="active"
                            @selected(request('status') === 'active')>
                            Active
                        </option>

                        <option value="inactive"
                            @selected(request('status') === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-4 col-md-12 d-flex gap-2">
                    <button class="btn btn-filter flex-fill"
                            type="submit">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>

                    <a class="btn btn-outline-secondary btn-reset"
                       href="{{ route('admin.devices.index') }}">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- DEVICE TABLE --}}
        <div class="table-responsive">
            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th class="ps-4">Device</th>
                        <th>Location</th>
                        <th>Connection</th>
                        <th>Last Heartbeat</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($devices as $device)

                        @php
                            $isOnline = $device->is_active
                                && $device->last_heartbeat_at
                                && $device->last_heartbeat_at->greaterThanOrEqualTo(now()->subMinutes(2));
                        @endphp

                        <tr>

                            {{-- DEVICE INFORMATION --}}
                            <td class="ps-4">
                                <div class="device-name">
                                    {{ $device->name }}
                                </div>

                                <div class="device-meta">
                                    {{ $device->device_id }}

                                    @if($device->model)
                                        <span class="mx-1">·</span>
                                        {{ $device->model }}
                                    @endif
                                </div>
                            </td>

                            {{-- LOCATION --}}
                            <td>
                                <span class="device-location">
                                    {{ $device->location ?: '—' }}
                                </span>
                            </td>

                            {{-- CONNECTION STATUS --}}
                            <td>
                                @if(!$device->is_active)
                                    <span class="device-status inactive">
                                        Inactive
                                    </span>
                                @elseif($isOnline)
                                    <span class="device-status online">
                                        Online
                                    </span>
                                @else
                                    <span class="device-status offline">
                                        Offline
                                    </span>
                                @endif
                            </td>

                            {{-- LAST HEARTBEAT --}}
                            <td>
                                <span class="device-heartbeat">
                                    {{ $device->last_heartbeat_at?->diffForHumans() ?? 'Never' }}
                                </span>
                            </td>

                            {{-- ACTIONS --}}
                            <td class="text-end pe-4">
                                <div class="device-actions">

                                    <a class="btn btn-device-edit"
                                       href="{{ route('admin.devices.edit', $device) }}">
                                        <i class="bi bi-pencil-square me-1"></i>
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.devices.toggle-active', $device) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-device-toggle"
                                                type="submit">
                                            @if($device->is_active)
                                                <i class="bi bi-pause-circle me-1"></i>
                                                Deactivate
                                            @else
                                                <i class="bi bi-play-circle me-1"></i>
                                                Activate
                                            @endif
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.devices.rotate-token', $device) }}"
                                          onsubmit="return confirm('The current device token will stop working. Continue?')">

                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-device-rotate"
                                                type="submit">
                                            <i class="bi bi-arrow-repeat me-1"></i>
                                            Rotate Token
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">

                                <div class="empty-state-icon">
                                    <i class="bi bi-cpu"></i>
                                </div>

                                <div class="empty-state-title">
                                    No Devices Found
                                </div>

                                <p class="empty-state-description">
                                    No devices match your current search or filter.
                                </p>

                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="management-card-footer">
            {{ $devices->links() }}
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    function copyDeviceToken() {
        const tokenInput = document.getElementById('device-token');

        if (!tokenInput) return;

        const token = tokenInput.value;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(token)
                .then(function () {
                    showCopyFeedback();
                })
                .catch(function () {
                    fallbackCopyToken(tokenInput);
                });
        } else {
            fallbackCopyToken(tokenInput);
        }
    }

    function fallbackCopyToken(input) {
        input.focus();
        input.select();
        input.setSelectionRange(0, input.value.length);

        try {
            const copied = document.execCommand('copy');

            if (copied) {
                showCopyFeedback();
            }
        } catch (error) {
            console.error('Unable to copy device token:', error);
        }
    }

    function showCopyFeedback() {
        const button = document.querySelector('.btn-copy-token');

        if (!button) return;

        const originalContent = button.innerHTML;

        button.innerHTML = '<i class="bi bi-check-lg me-1"></i> Copied!';
        button.classList.add('btn-success');
        button.classList.remove('btn-copy-token');

        window.setTimeout(function () {
            button.innerHTML = originalContent;
            button.classList.remove('btn-success');
            button.classList.add('btn-copy-token');
        }, 1800);
    }
</script>
@endpush
