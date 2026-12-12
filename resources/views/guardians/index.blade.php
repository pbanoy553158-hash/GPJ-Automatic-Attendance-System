
@extends('layouts.app')

@section('title', 'Guardian Management')
@section('page-heading', 'Guardian Management')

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
        color: var(--bs-body-color);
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

    /* REGISTER GUARDIAN BUTTON */
    .btn-register-guardian {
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

    .btn-register-guardian:hover,
    .btn-register-guardian:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 11px rgba(232,121,36,.23);
    }

    .btn-register-guardian i {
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

    .guardian-name {
        font-weight: 650;
        color: #333;
        font-size: 13px;
    }

    .guardian-subtext {
        color: #888;
        font-size: 12px;
        margin-top: 3px;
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

    .management-actions .btn-outline-secondary { color: #7c8b9e !important; }
    .management-actions .btn-outline-secondary:hover:not(:disabled),
    .management-actions .btn-outline-secondary:focus:not(:disabled) {
        color: #55657a !important;
        background: rgba(124,139,158,.15) !important;
    }

    .management-actions .btn-outline-primary { color: #5c9cf5 !important; }
    .management-actions .btn-outline-primary:hover:not(:disabled),
    .management-actions .btn-outline-primary:focus:not(:disabled) {
        color: #2f7ae5 !important;
        background: rgba(92,156,245,.16) !important;
    }

    .management-actions .btn-outline-danger { color: #eb737d !important; }
    .management-actions .btn-outline-danger:hover:not(:disabled),
    .management-actions .btn-outline-danger:focus:not(:disabled) {
        color: #d64552 !important;
        background: rgba(235,115,125,.16) !important;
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

    .management-pagination .pagination {
        margin-bottom: 0;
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
    }
</style>

<div class="management-page">

    {{-- PAGE HEADER --}}
    <div class="management-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">Guardian Management</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Manage guardian information and student relationships.
                    </p>
                </div>
            </div>

            <a href="{{ route('guardians.create') }}" class="btn-register-guardian">
                <i class="bi bi-person-plus"></i>
                Register Guardian
            </a>
        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Guardian Management</span>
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
                    <i class="bi bi-person-lines-fill"></i>
                </div>

                <div>
                    <h6 class="management-card-title">Registered Guardians</h6>
                    <p class="management-card-subtitle">
                        View and manage guardian records.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ number_format($guardians->total()) }} Records
            </span>
        </div>

        {{-- SEARCH AND FILTERS --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('guardians.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-6 col-md-6">
                    <label for="search" class="form-label">Search Guardian</label>
                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           placeholder="Search guardian name or contact number..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label for="status" class="form-label">Guardian Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="1" @selected(request('status') === '1')>
                            Active
                        </option>
                        <option value="0" @selected(request('status') === '0')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('guardians.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- GUARDIAN TABLE --}}
        <div class="table-responsive">
            <table class="table management-table align-middle">
                <thead>
                    <tr>
                        <th>Guardian Information</th>
                        <th>Contact Number</th>
                        <th>Linked Students</th>
                        <th>SMS Consent</th>
                        <th>Phone Verification</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($guardians as $guardian)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="management-avatar-placeholder">
                                        <i class="bi bi-person"></i>
                                    </div>

                                    <div>
                                        <div class="guardian-name">
                                            {{ $guardian->full_name }}
                                        </div>
                                        <div class="guardian-subtext">
                                            {{ $guardian->email ?: 'No email provided' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $guardian->contact_number }}
                                </div>

                                @if($guardian->secondary_contact_number)
                                    <div class="guardian-subtext">
                                        {{ $guardian->secondary_contact_number }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border px-2 py-2">
                                    <i class="bi bi-mortarboard me-1"></i>
                                    {{ $guardian->students->count() }}
                                </span>
                            </td>

                            <td>
                                @if($guardian->sms_consent)
                                    <span class="management-status bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Allowed
                                    </span>
                                @else
                                    <span class="management-status bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Not Allowed
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($guardian->phone_verified)
                                    <span class="management-status bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-patch-check-fill"></i>
                                        Verified
                                    </span>
                                @else
                                    <span class="management-status bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        Unverified
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($guardian->is_active)
                                    <span class="management-status bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="management-status bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-pause-circle-fill"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="management-actions">
                                    <a href="{{ route('guardians.show', $guardian) }}"
                                       class="btn btn-outline-secondary"
                                       title="View Guardian">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('guardians.edit', $guardian) }}"
                                       class="btn btn-outline-primary"
                                       title="Edit Guardian">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('guardians.destroy', $guardian) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Archive this guardian record?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger"
                                                title="Archive Guardian">
                                            <i class="bi bi-archive"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="management-empty">
                                <i class="bi bi-people d-block mb-3"></i>
                                <div class="management-empty-title">
                                    No Guardian Records Found
                                </div>
                                <p class="management-empty-text">
                                    No guardians match your search criteria.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($guardians->hasPages())
            <div class="management-pagination">
                {{ $guardians->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
