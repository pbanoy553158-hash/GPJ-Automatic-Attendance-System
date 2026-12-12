@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-heading', 'Audit Logs')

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
        margin-bottom: 22px;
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

    .hero-heading {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #f4a259;
        font-size: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .management-hero h2 {
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 5px;
        letter-spacing: -.35px;
    }

    .management-hero p {
        font-size: 13px;
        color: rgba(255,255,255,.68);
        margin: 0;
        line-height: 1.6;
    }

    /* CARDS */

    .management-card {
        background: var(--bs-body-bg, #fff);
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        padding: 21px;
        margin-bottom: 20px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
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
        color: #e87924;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .section-icon i {
        display: inline-block;
        color: #e87924;
        line-height: 1;
    }

    .section-heading h3 {
        font-size: 16px;
        font-weight: 750;
        margin: 0;
        color: var(--bs-body-color, #172033);
    }

    .section-heading p {
        font-size: 12px;
        color: #64748b;
        margin: 3px 0 0;
        line-height: 1.5;
    }

    .result-count {
        font-size: 12px;
        color: #64748b;
        margin-left: auto;
        white-space: nowrap;
    }

    /* FILTERS */

    .filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) repeat(2, minmax(160px, 1fr)) auto;
        align-items: end;
        gap: 13px;
    }

    .filter-field {
        min-width: 0;
    }

    .filter-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .filter-field input,
    .filter-field select {
        width: 100%;
        height: 42px;
        border: 1px solid #dbe1e8;
        border-radius: 9px;
        padding: 0 12px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        outline: none;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.12);
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .btn-orange,
    .btn-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s;
    }

    .btn-orange {
        color: #fff;
        background: #e87924;
    }

    .btn-orange:hover {
        background: #d96816;
        color: #fff;
    }

    .btn-light {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-light:hover {
        background: #e2e8f0;
        color: #334155;
    }

    /* TABLE */

    .table-wrap {
        overflow-x: auto;
        width: 100%;
        border-radius: 10px;
    }

    .audit-table {
        width: 100%;
        min-width: 920px;
        border-collapse: collapse;
        table-layout: auto;
    }

    .audit-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 750;
        padding: 13px 12px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .audit-table td {
        padding: 14px 12px;
        font-size: 12px;
        color: #475569;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .audit-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .user-name {
        font-size: 12px;
        font-weight: 750;
        color: #172033;
    }

    .sub-text {
        display: block;
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .action-badge,
    .module-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .action-badge {
        background: #fff7ed;
        color: #c45d16;
    }

    .module-badge {
        background: #f1f5f9;
        color: #475569;
    }

    .description-cell {
        max-width: 340px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .date-text {
        color: #334155;
        font-weight: 600;
        white-space: nowrap;
    }

    /* EMPTY TABLE ROW */

    .audit-table .empty-row td {
        padding: 0;
        border-bottom: 0;
    }

    .empty-state {
        min-height: 260px;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 45px 20px;
        color: #64748b;
        box-sizing: border-box;
    }

    .empty-state i {
        display: block;
        font-size: 34px;
        color: #cbd5e1;
        margin-bottom: 13px;
        line-height: 1;
    }

    .empty-state h4 {
        font-size: 15px;
        font-weight: 750;
        color: #334155;
        margin: 0 0 6px;
    }

    .empty-state p {
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
        max-width: 380px;
    }

    /* PAGINATION */

    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #edf0f4;
    }

    .pagination-info {
        font-size: 12px;
        color: #64748b;
    }

    .pagination-links nav > div:first-child,
    .pagination-links nav > div:last-child > div:first-child {
        display: none;
    }

    .pagination-links nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pagination-links a,
    .pagination-links span[aria-current="page"] > span,
    .pagination-links span[aria-disabled="true"] > span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        color: #475569;
        background: #fff;
    }

    .pagination-links a:hover {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #c45d16;
    }

    .pagination-links span[aria-current="page"] > span {
        background: #e87924;
        border-color: #e87924;
        color: #fff;
    }

    .pagination-links span[aria-disabled="true"] > span {
        color: #cbd5e1;
        background: #f8fafc;
    }

    /* RESPONSIVE */

    @media(max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 22px;
        }

        .hero-icon {
            font-size: 26px;
        }

        .management-hero h2 {
            font-size: 19px;
        }

        .management-card {
            padding: 16px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            grid-column: auto;
        }

        .filter-actions .btn-orange,
        .filter-actions .btn-light {
            flex: 1;
        }

        .section-heading {
            flex-wrap: wrap;
        }

        .result-count {
            width: 100%;
            margin-left: 33px;
        }

        .pagination-container {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-links {
            max-width: 100%;
            overflow-x: auto;
        }

        .empty-state {
            min-height: 220px;
            padding: 35px 15px;
        }
    }
</style>

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="hero-heading">
            <div class="hero-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>
                <h2>Audit Logs</h2>
                <p>
                    Monitor user activities and keep track of important changes
                    made throughout the attendance system.
                </p>
            </div>
        </div>
    </div>

    {{-- SEARCH AND FILTERS --}}
    <div class="management-card">

        <div class="section-heading">
            <div class="section-icon" aria-hidden="true">
                <i class="bi bi-funnel"></i>
            </div>

            <div>
                <h3>Find Audit Records</h3>
                <p>Search and filter recorded system activities.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('audit-logs.index') }}">
            <div class="filter-grid">

                <div class="filter-field">
                    <label for="search">Search</label>
                    <input
                        type="search"
                        name="search"
                        id="search"
                        value="{{ $validated['search'] ?? '' }}"
                        placeholder="User, description..."
                    >
                </div>

                <div class="filter-field">
                    <label for="module">Module</label>
                    <select name="module" id="module">
                        <option value="">All Modules</option>

                        @foreach($modules as $module)
                            <option
                                value="{{ $module }}"
                                @selected(($validated['module'] ?? '') === $module)
                            >
                                {{ $module }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="action">Action</label>
                    <select name="action" id="action">
                        <option value="">All Actions</option>

                        @foreach($actions as $action)
                            <option
                                value="{{ $action }}"
                                @selected(($validated['action'] ?? '') === $action)
                            >
                                {{ ucfirst(str_replace('_', ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-orange">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('audit-logs.index') }}" class="btn-light">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>

    {{-- AUDIT RECORDS --}}
    <div class="management-card">

        <div class="section-heading">
            <div class="section-icon" aria-hidden="true">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>
                <h3>Activity History</h3>
                <p>
                    Recorded activities are displayed from newest to oldest.
                </p>
            </div>

            <span class="result-count">
                {{ number_format($logs->total()) }} record(s)
            </span>
        </div>

        <div class="table-wrap">

            <table class="audit-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Record</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($logs as $log)

                        <tr>

                            {{-- USER --}}
                            <td>
                                <span class="user-name">
                                    {{ $log->user?->name ?? 'System / Deleted User' }}
                                </span>

                                @if($log->user?->email)
                                    <span class="sub-text">
                                        {{ $log->user->email }}
                                    </span>
                                @endif
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <span class="action-badge">
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </span>
                            </td>

                            {{-- MODULE --}}
                            <td>
                                @if($log->module)
                                    <span class="module-badge">
                                        {{ $log->module }}
                                    </span>
                                @else
                                    <span class="sub-text">Not specified</span>
                                @endif
                            </td>

                            {{-- DESCRIPTION --}}
                            <td class="description-cell">
                                {{ $log->description ?: 'No description provided.' }}
                            </td>

                            {{-- RECORD --}}
                            <td>
                                @if($log->record_type || $log->record_id)

                                    <span class="user-name">
                                        {{ class_basename($log->record_type ?? 'Record') }}
                                    </span>

                                    @if($log->record_id)
                                        <span class="sub-text">
                                            ID: {{ $log->record_id }}
                                        </span>
                                    @endif

                                @else
                                    —
                                @endif
                            </td>

                            {{-- DATE AND TIME --}}
                            <td>
                                @if($log->created_at)

                                    <span class="date-text">
                                        {{ $log->created_at->format('M d, Y') }}
                                    </span>

                                    <span class="sub-text">
                                        {{ $log->created_at->format('h:i:s A') }}
                                    </span>

                                @else
                                    —
                                @endif
                            </td>

                        </tr>

                    @empty

                        {{-- EMPTY STATE: ONE ROW SPANNING ALL SIX COLUMNS --}}
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-clipboard-x"></i>

                                    <h4>No Audit Records Found</h4>

                                    <p>
                                        There are no activity records matching your search or filters.
                                        Try changing your search criteria or reset the filters.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION: ONLY SHOW WHEN RECORDS EXIST --}}
        @if($logs->isNotEmpty())

            <div class="pagination-container">

                <div class="pagination-info">
                    Showing
                    <strong>{{ $logs->firstItem() }}</strong>
                    to
                    <strong>{{ $logs->lastItem() }}</strong>
                    of
                    <strong>{{ number_format($logs->total()) }}</strong>
                    records
                </div>

                <div class="pagination-links">
                    {{ $logs->onEachSide(1)->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

@endsection
