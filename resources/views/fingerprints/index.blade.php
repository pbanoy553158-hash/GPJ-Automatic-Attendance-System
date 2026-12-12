
@extends('layouts.app')

@section('title', 'Fingerprint Management')
@section('page-heading', 'Fingerprint Management')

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

    .management-page .form-control {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .management-page .form-control:focus {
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

    /* REGISTER FINGERPRINT BUTTON */
    .btn-register-fingerprint {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 17px;
        background: #e87924;
        border: 1px solid #e87924;
        border-radius: 9px;
        color: #fff;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: all .2s ease;
        box-shadow: 0 3px 9px rgba(232,121,36,.18);
    }

    .btn-register-fingerprint:hover,
    .btn-register-fingerprint:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 11px rgba(232,121,36,.23);
    }

    .btn-register-fingerprint i {
        font-size: 16px;
        line-height: 1;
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

    .management-tabs {
        display: flex;
        gap: 8px;
        padding: 16px 22px 0;
        border-bottom: 1px solid #eeeeee;
    }

    .management-tab {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 15px;
        margin-bottom: -1px;
        color: #777;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border-bottom: 3px solid transparent;
        transition: color .2s ease, border-color .2s ease;
    }

    .management-tab:hover {
        color: #e87924;
    }

    .management-tab.active {
        color: #e87924;
        border-bottom-color: #e87924;
        font-weight: 700;
    }

    .tab-count {
        min-width: 23px;
        padding: 3px 7px;
        border-radius: 20px;
        background: #f1f1f1;
        color: #666;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
    }

    .management-tab.active .tab-count {
        background: rgba(232,121,36,.12);
        color: #c86419;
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

    .student-name {
        font-weight: 650;
        color: #343a40;
        transition: color .2s ease;
    }

    .student-name.archived {
        color: #9299a3;
        font-weight: 550;
    }

    .template-slot {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        border: 1px solid #f4dfce;
        border-radius: 8px;
        background: #fff7f0;
        color: #b65c19;
        font-family: monospace;
        font-weight: 700;
        font-size: 12px;
    }

    .management-avatar-placeholder {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff3e8;
        color: #e87924;
        font-size: 18px;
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

    .management-actions {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .management-actions .btn {
        width: auto;
        min-width: 0;
        height: auto;
        padding: 5px 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        font-size: 16px;
        line-height: 1;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    .management-actions .btn:hover:not(:disabled),
    .management-actions .btn:focus:not(:disabled) {
        transform: translateY(-1px);
    }

    .management-actions .btn-outline-secondary {
        color: #7c8b9e !important;
    }

    .management-actions .btn-outline-secondary:hover:not(:disabled),
    .management-actions .btn-outline-secondary:focus:not(:disabled) {
        color: #55657a !important;
        background: rgba(124, 139, 158, .15) !important;
    }

    .management-actions .btn-outline-primary {
        color: #5c9cf5 !important;
    }

    .management-actions .btn-outline-primary:hover:not(:disabled),
    .management-actions .btn-outline-primary:focus:not(:disabled) {
        color: #2f7ae5 !important;
        background: rgba(92, 156, 245, .16) !important;
    }

    .management-actions .btn-outline-danger {
        color: #eb737d !important;
    }

    .management-actions .btn-outline-danger:hover:not(:disabled),
    .management-actions .btn-outline-danger:focus:not(:disabled) {
        color: #d64552 !important;
        background: rgba(235, 115, 125, .16) !important;
    }

    .management-actions .btn-outline-success {
        color: #52be88 !important;
    }

    .management-actions .btn-outline-success:hover:not(:disabled),
    .management-actions .btn-outline-success:focus:not(:disabled) {
        color: #299e63 !important;
        background: rgba(82, 190, 136, .16) !important;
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

    @media(max-width:767px) {
        .management-hero { padding: 21px; }
        .management-card-header { padding: 16px 18px; }
        .management-filters { padding: 17px 18px; }
        .management-pagination { padding: 15px 18px; }
        .management-hero .btn { width: 100%; }
        .management-tabs { padding-left: 15px; padding-right: 15px; }
        .management-tab { padding: 10px 9px; }
    }
</style>

@php
    $currentStatus = strtolower(trim((string) (
        $status ?? request('status', 'active')
    )));

    if (!in_array($currentStatus, ['active', 'inactive'], true)) {
        $currentStatus = 'active';
    }

    $activeCount = $activeTemplates ?? 0;
    $inactiveCount = $inactiveTemplates ?? 0;

    $statusLabel = $currentStatus === 'active'
        ? 'Active'
        : 'Inactive';

    $searchValue = request('search', '');

    $activeTabUrl = route('fingerprints.index', array_filter([
        'status' => 'active',
        'search' => $searchValue,
    ], fn ($value) => $value !== null && $value !== ''));

    $inactiveTabUrl = route('fingerprints.index', array_filter([
        'status' => 'inactive',
        'search' => $searchValue,
    ], fn ($value) => $value !== null && $value !== ''));
@endphp

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-fingerprint"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">Fingerprint Management</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Manage AS608 fingerprint templates assigned to students.
                    </p>
                </div>
            </div>

            <a href="{{ route('fingerprints.create') }}" class="btn-register-fingerprint">
                <i class="bi bi-fingerprint"></i>
                Register Fingerprint
            </a>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Fingerprint Management</span>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show small" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- MAIN CARD --}}
    <div class="management-card">

        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-fingerprint"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Registered Fingerprint Templates
                    </h6>

                    <p class="management-card-subtitle">
                        View and manage AS608 fingerprint mappings.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $templates->total() }} {{ $statusLabel }} Records
            </span>
        </div>

        {{-- ACTIVE / INACTIVE TABS --}}
        <div class="management-tabs">
            <a href="{{ $activeTabUrl }}"
               class="management-tab {{ $currentStatus === 'active' ? 'active' : '' }}">
                Active
                <span class="tab-count">{{ $activeCount }}</span>
            </a>

            <a href="{{ $inactiveTabUrl }}"
               class="management-tab {{ $currentStatus === 'inactive' ? 'active' : '' }}">
                Inactive
                <span class="tab-count">{{ $inactiveCount }}</span>
            </a>
        </div>

        {{-- SEARCH --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('fingerprints.index') }}"
                  class="row g-3 align-items-end">

                <input type="hidden" name="status" value="{{ $currentStatus }}">

                <div class="col-lg-8 col-md-8">
                    <label class="form-label">Search Fingerprint</label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search student, student ID, device ID, template slot..."
                           value="{{ $searchValue }}">
                </div>

                <div class="col-lg-4 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('fingerprints.index', ['status' => $currentStatus]) }}"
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
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Device ID</th>
                        <th>Template Slot</th>
                        <th>Registered Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($templates as $template)
                        @php
                            $isArchivedStudent = $template->student?->trashed() ?? false;
                        @endphp

                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="management-avatar-placeholder">
                                        <i class="bi bi-fingerprint"></i>
                                    </div>

                                    <div>
                                        <div class="student-name {{ $isArchivedStudent ? 'archived' : '' }}">
                                            {{ $template->student?->full_name ?? 'Student unavailable' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $template->student?->student_id ?? '—' }}
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $template->device_id ?: 'Not assigned' }}
                                </span>
                            </td>

                            <td>
                                <span class="template-slot">
                                    <i class="bi bi-fingerprint"></i>
                                    Slot {{ $template->template_id }}
                                </span>
                            </td>

                            <td>
                                <div>
                                    {{ $template->registered_at?->format('M d, Y') ?? '—' }}
                                </div>

                                <div class="text-muted" style="font-size:12px;">
                                    {{ $template->registered_at?->format('h:i A') ?? '' }}
                                </div>
                            </td>

                            <td>
                                @if($template->status === 'active')
                                    <span class="management-status bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="management-status bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Inactive
                                    </span>

                                    @if($template->student_archive_deactivated)
                                        <div class="text-muted mt-1" style="font-size:11px;">
                                            Deactivated by student archive
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="management-actions">
                                    <a href="{{ route('fingerprints.edit', $template) }}"
                                       class="btn btn-outline-primary"
                                       title="Edit Fingerprint">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @if($template->status === 'active')
                                        <form action="{{ route('fingerprints.destroy', $template) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Deactivate this fingerprint mapping?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger"
                                                    title="Deactivate Fingerprint">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>

                                    @elseif(
                                        !$template->student?->trashed()
                                        && $template->student?->enrollment_status === 'active'
                                    )
                                        <form action="{{ route('fingerprints.activate', $template) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Reactivate this fingerprint mapping?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-outline-success"
                                                    title="Activate Fingerprint">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                class="btn btn-outline-secondary"
                                                title="Restore or reactivate the student first"
                                                disabled>
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="management-empty">
                                <i class="bi bi-fingerprint d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No {{ $statusLabel }} Fingerprint Templates
                                </div>

                                <p class="management-empty-text">
                                    @if($currentStatus === 'active')
                                        There are currently no active fingerprint templates.
                                    @else
                                        There are currently no inactive fingerprint templates.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($templates->hasPages())
            <div class="management-pagination">
                {{ $templates->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
