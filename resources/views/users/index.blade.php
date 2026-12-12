@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')

@php
    $totalCount = $summary['total'] ?? 0;
    $activeCount = $summary['active'] ?? 0;
    $adminCount = $summary['admins'] ?? 0;
@endphp

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    /* =========================================================
       PAGE HEADER
    ========================================================= */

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

    .management-hero h3 {
        font-size: 23px;
        font-weight: 750;
        margin-bottom: 4px;
        letter-spacing: -.35px;
    }

    .hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
        line-height: 1.6;
    }

    /* =========================================================
       ADD USER BUTTON
    ========================================================= */

    .btn-add-user {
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

    .btn-add-user:hover,
    .btn-add-user:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(232,121,36,.24);
    }

    .btn-add-user i {
        font-size: 16px;
        line-height: 1;
    }

    /* =========================================================
       BREADCRUMB
    ========================================================= */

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

    /* =========================================================
       SUMMARY CARDS
    ========================================================= */

    .summary-card {
        background: var(--bs-body-bg, #fff);
        border: 1px solid #ececec;
        border-radius: 16px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
        padding: 19px 20px;
        height: 100%;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20,30,50,.055);
    }

    .summary-label {
        color: #777;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #202b3c;
        font-size: 28px;
        font-weight: 750;
        line-height: 1.2;
    }

    .summary-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    /* =========================================================
       MANAGEMENT CARDS
    ========================================================= */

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
        line-height: 1.5;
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

    .management-card-body {
        padding: 24px;
    }

    /* =========================================================
       SEARCH AND FILTERS
    ========================================================= */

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
        border: 1px solid #dedede;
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

    /* =========================================================
       ACCOUNT TABLE
    ========================================================= */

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

    .user-name {
        font-size: 14px;
        font-weight: 650;
        color: #333;
    }

    .user-email {
        color: #888;
        font-size: 12px;
        margin-top: 4px;
    }

    /* =========================================================
       ROLE AND STATUS
    ========================================================= */

    .role-badge,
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

    .role-admin {
        background: #eff6ff;
        color: #2563eb;
    }

    .role-staff {
        background: #f2f4f7;
        color: #596579;
    }

    .status-active {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .status-inactive {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    /* =========================================================
       TABLE ACTIONS
    ========================================================= */

    .management-actions {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .management-actions form {
        margin: 0;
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

    .management-actions .btn:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .management-actions .btn-outline-primary {
        color: #5c9cf5 !important;
    }

    .management-actions .btn-outline-primary:hover:not(:disabled),
    .management-actions .btn-outline-primary:focus:not(:disabled) {
        color: #2f7ae5 !important;
        background: rgba(92,156,245,.16) !important;
    }

    .management-actions .btn-outline-secondary {
        color: #7c8b9e !important;
    }

    .management-actions .btn-outline-secondary:hover:not(:disabled),
    .management-actions .btn-outline-secondary:focus:not(:disabled) {
        color: #55657a !important;
        background: rgba(124,139,158,.15) !important;
    }

    .management-actions .btn-outline-success {
        color: #52be88 !important;
    }

    .management-actions .btn-outline-success:hover:not(:disabled),
    .management-actions .btn-outline-success:focus:not(:disabled) {
        color: #299e63 !important;
        background: rgba(82,190,136,.16) !important;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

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
        color: #333;
    }

    .management-empty-text {
        color: #888;
        font-size: 12px;
        margin: 0;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .management-pagination {
        padding: 16px 22px;
        border-top: 1px solid #eeeeee;
    }

    .management-pagination .pagination {
        margin-bottom: 0;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media(max-width: 767px) {
        .management-hero {
            padding: 21px;
        }

        .management-hero h3 {
            font-size: 20px;
        }

        .hero-icon {
            font-size: 27px;
        }

        .management-hero .btn-add-user {
            width: 100%;
        }

        .summary-card {
            padding: 16px;
        }

        .summary-value {
            font-size: 25px;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        .management-card-header {
            padding: 16px 18px;
        }

        .management-card-body {
            padding: 18px;
        }

        .management-filters {
            padding: 17px 18px;
        }

        .management-pagination {
            padding: 15px 18px;
        }

        .management-hero .btn-add-user {
            width: 100%;
        }
    }
</style>

<div class="management-page">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="management-hero">

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">

                <div class="hero-icon">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div>
                    <h3>User Management</h3>

                    <p class="hero-description">
                        Create staff and administrator accounts, manage access permissions,
                        and monitor account status.
                    </p>
                </div>

            </div>

            <a href="{{ route('admin.users.create') }}"
               class="btn-add-user">
                <i class="bi bi-person-plus"></i>
                Add User
            </a>

        </div>

    </div>

    {{-- =====================================================
         BREADCRUMB
    ====================================================== --}}

    <div class="management-breadcrumb mb-4">

        <i class="bi bi-house-door me-1"></i>

        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <i class="bi bi-chevron-right mx-2"></i>

        <span class="fw-semibold text-body">
            User Management
        </span>

    </div>

    {{-- =====================================================
         SUCCESS MESSAGE
    ====================================================== --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>

        </div>
    @endif

    {{-- =====================================================
         ERROR MESSAGE
    ====================================================== --}}

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3"
             role="alert">

            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>

        </div>
    @endif

    {{-- =====================================================
         SUMMARY CARDS
    ====================================================== --}}

    <div class="row g-3 mb-4">

        {{-- TOTAL ACCOUNTS --}}
        <div class="col-6 col-lg-4">

            <div class="summary-card">

                <div class="d-flex align-items-center justify-content-between gap-2">

                    <div>
                        <div class="summary-label">
                            Total Accounts
                        </div>

                        <div class="summary-value">
                            {{ number_format($totalCount) }}
                        </div>
                    </div>

                    <div class="summary-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>

                </div>

            </div>

        </div>

        {{-- ACTIVE ACCOUNTS --}}
        <div class="col-6 col-lg-4">

            <div class="summary-card">

                <div class="d-flex align-items-center justify-content-between gap-2">

                    <div>
                        <div class="summary-label">
                            Active Accounts
                        </div>

                        <div class="summary-value text-success">
                            {{ number_format($activeCount) }}
                        </div>
                    </div>

                    <div class="summary-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-person-check"></i>
                    </div>

                </div>

            </div>

        </div>

        {{-- ACTIVE ADMINISTRATORS --}}
        <div class="col-6 col-lg-4">

            <div class="summary-card">

                <div class="d-flex align-items-center justify-content-between gap-2">

                    <div>
                        <div class="summary-label">
                            Active Administrators
                        </div>

                        <div class="summary-value text-warning">
                            {{ number_format($adminCount) }}
                        </div>
                    </div>

                    <div class="summary-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-shield-check"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- =====================================================
         SEARCH AND FILTERS
    ====================================================== --}}

    <div class="management-card">

        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="section-icon">
                    <i class="bi bi-funnel"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Find User Accounts
                    </h6>

                    <p class="management-card-subtitle">
                        Search accounts and filter by account status.
                    </p>
                </div>

            </div>

        </div>

        <div class="management-filters">

            <form method="GET"
                  action="{{ route('admin.users.index') }}"
                  class="row g-3 align-items-end">

                {{-- SEARCH --}}
                <div class="col-lg-6 col-md-6">

                    <label for="user-search" class="form-label">
                        Search User
                    </label>

                    <input type="text"
                           name="search"
                           id="user-search"
                           class="form-control"
                           placeholder="Search name or email address..."
                           value="{{ request('search') }}">

                </div>

                {{-- STATUS --}}
                <div class="col-lg-3 col-md-3">

                    <label for="user-status" class="form-label">
                        Account Status
                    </label>

                    <select name="status"
                            id="user-status"
                            class="form-select">

                        <option value="">
                            All statuses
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

                {{-- FILTER BUTTONS --}}
                <div class="col-lg-3 col-md-3 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-filter flex-fill">

                        <i class="bi bi-search me-1"></i>
                        Search

                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-outline-secondary btn-reset">

                        Reset

                    </a>

                </div>

            </form>

        </div>

    </div>

    {{-- =====================================================
         REGISTERED USERS
    ====================================================== --}}

    <div class="management-card">

        {{-- CARD HEADER --}}
        <div class="management-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="section-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Registered Users
                    </h6>

                    <p class="management-card-subtitle">
                        Manage system accounts, roles, and account access.
                    </p>
                </div>

            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">

                {{ number_format($users->total()) }} Records

            </span>

        </div>

        {{-- USER TABLE --}}
        <div class="table-responsive">

            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            {{-- USER INFORMATION --}}
                            <td>

                                <div class="user-name">
                                    {{ $user->name }}
                                </div>

                                <div class="user-email">
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $user->email }}
                                </div>

                            </td>

                            {{-- ROLE --}}
                            <td>

                                <span class="role-badge {{ $user->isAdmin() ? 'role-admin' : 'role-staff' }}">

                                    <i class="bi {{ $user->isAdmin() ? 'bi-shield-check' : 'bi-person' }}"></i>

                                    {{ ucfirst($user->role) }}

                                </span>

                            </td>

                            {{-- STATUS --}}
                            <td>

                                @if($user->is_active)

                                    <span class="management-status status-active">

                                        <i class="bi bi-check-circle-fill"></i>
                                        Active

                                    </span>

                                @else

                                    <span class="management-status status-inactive">

                                        <i class="bi bi-pause-circle-fill"></i>
                                        Inactive

                                    </span>

                                @endif

                            </td>

                            {{-- ACTIONS --}}
                            <td class="text-end">

                                <div class="management-actions">

                                    {{-- EDIT USER --}}
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn btn-outline-primary"
                                       title="Edit User">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    {{-- ACTIVATE / DEACTIVATE --}}
                                    <form method="POST"
                                          action="{{ route('admin.users.toggle-active', $user) }}"
                                          onsubmit="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user account?')">

                                        @csrf
                                        @method('PATCH')

                                        @if($user->is_active)

                                            <button type="submit"
                                                    class="btn btn-outline-secondary"
                                                    title="{{ auth()->id() === $user->id ? 'You cannot deactivate your own account.' : 'Deactivate User' }}"
                                                    @disabled(auth()->id() === $user->id)>

                                                <i class="bi bi-person-dash"></i>

                                            </button>

                                        @else

                                            <button type="submit"
                                                    class="btn btn-outline-success"
                                                    title="Activate User">

                                                <i class="bi bi-person-check"></i>

                                            </button>

                                        @endif

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="management-empty">

                                <i class="bi bi-people d-block mb-3"></i>

                                <div class="management-empty-title">
                                    No User Accounts Found
                                </div>

                                <p class="management-empty-text mb-3">
                                    No user accounts match your search or selected filters.
                                    Try changing your search criteria or reset the filters.
                                </p>

                                <a href="{{ route('admin.users.create') }}"
                                   class="btn btn-filter btn-sm">

                                    <i class="bi bi-person-plus me-1"></i>
                                    Add User

                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- =================================================
             PAGINATION
        ================================================== --}}

        @if($users->hasPages())

            <div class="management-pagination">

                {{ $users->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
