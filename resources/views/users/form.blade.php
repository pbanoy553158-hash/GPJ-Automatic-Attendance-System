@extends('layouts.app')

@section('title', $isEdit ? 'Edit User' : 'Add User')
@section('page-heading', $isEdit ? 'Edit User' : 'Add User')

@section('content')

@php
    $editing = (bool) $isEdit;
@endphp

<style>
    .user-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    /* HERO */
    .user-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 22px;
    }

    .user-hero::after {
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

    .user-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .user-hero-icon,
    .user-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: transparent;
    }

    /* UPDATED HERO ICON COLOR */
    .user-hero-icon {
        color: #f4c99f;
        font-size: 30px;
    }

    .user-hero h3 {
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 4px;
        letter-spacing: -.35px;
    }

    .user-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
        line-height: 1.6;
    }

    /* BREADCRUMB */
    .user-breadcrumb {
        font-size: 13px;
        color: var(--bs-secondary-color);
    }

    .user-breadcrumb a {
        color: #e87924;
        text-decoration: none;
    }

    .user-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* CARD */
    .user-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .user-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    /* UPDATED SECTION ICON COLOR */
    .user-section-icon {
        color: #e9b98f;
        font-size: 25px;
    }

    .user-card-title {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
        color: var(--bs-body-color);
    }

    .user-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
        line-height: 1.5;
    }

    .user-card-body {
        padding: 24px;
    }

    /* FORM */
    .user-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: var(--bs-body-color);
    }

    .user-page .form-control,
    .user-page .form-select {
        width: 100%;
        height: 44px;
        min-height: 44px;
        border-radius: 9px;
        font-size: 14px;
        border: 1px solid #dedede;
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
        box-shadow: none;
    }

    .user-page .form-control {
        padding: 0 12px;
    }

    .user-page .form-select {
        padding: 0 36px 0 12px;
    }

    .user-page .form-control:focus,
    .user-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.12);
    }

    .user-page .form-control::placeholder {
        color: #9aa0a6;
        font-size: 13px;
    }

    .user-page .form-control.is-invalid,
    .user-page .form-select.is-invalid {
        border-color: #dc3545;
    }

    .user-page .invalid-feedback {
        font-size: 12px;
    }

    .required-mark {
        color: #dc3545;
    }

    .form-help {
        display: block;
        font-size: 12px;
        color: #888;
        margin-top: 7px;
        line-height: 1.5;
    }

    /* ACCOUNT NOTE */
    .account-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 15px;
        border: 1px solid #fed7aa;
        background: #fffaf5;
        border-radius: 10px;
        margin-top: 24px;
    }

    .account-note i {
        color: #e87924;
        font-size: 17px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .account-note strong {
        display: block;
        font-size: 13px;
        color: #9a4b12;
        margin-bottom: 3px;
    }

    .account-note p {
        font-size: 12px;
        color: #9a6b48;
        line-height: 1.6;
        margin: 0;
    }

    /* VALIDATION */
    .user-page .alert {
        font-size: 13px;
        border-radius: 10px;
    }

    .user-page .alert ul {
        line-height: 1.7;
    }

    /* FOOTER */
    .user-card-footer {
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .user-footer-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }

    .btn-user-orange,
    .btn-user-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        padding: 0 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s ease;
    }

    .btn-user-orange {
        color: #fff;
        background: #e87924;
    }

    .btn-user-orange:hover {
        background: #d96b18;
        color: #fff;
    }

    .btn-user-light {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-user-light:hover {
        color: #334155;
        background: #e2e8f0;
    }

    /* RESPONSIVE */
    @media(max-width: 767px) {
        .user-hero {
            padding: 22px;
        }

        .user-hero-icon {
            font-size: 26px;
        }

        .user-hero h3 {
            font-size: 19px;
        }

        .user-card-header {
            padding: 17px 18px;
        }

        .user-card-body {
            padding: 18px;
        }

        .user-card-footer {
            padding: 16px 18px;
            align-items: stretch;
            flex-direction: column;
        }

        .user-footer-actions {
            width: 100%;
        }

        .user-footer-actions > * {
            flex: 1;
        }
    }

    @media(max-width: 400px) {
        .user-footer-actions {
            flex-direction: column;
        }

        .user-footer-actions > * {
            width: 100%;
        }
    }
</style>

<div class="user-page">

    {{-- PAGE HEADER --}}
    <div class="user-hero">
        <div class="user-hero-content">

            <div class="user-hero-icon">
                <i class="bi bi-person-gear"></i>
            </div>

            <div>
                <h3>{{ $editing ? 'Edit User' : 'Add User' }}</h3>

                <p class="user-hero-description">
                    {{ $editing
                        ? 'Update account information, access permissions, and sign-in credentials.'
                        : 'Create a new system account and configure its access permissions.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">

        <div class="user-breadcrumb">
            <a href="{{ route('admin.users.index') }}">
                User Management
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit User' : 'New Registration' }}
            </span>
        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">
            <i class="bi bi-shield-check me-1" style="color:#e87924;"></i>
            Account Administration
        </span>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle me-2"></i>
                Please review the following errors.
            </div>

            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $editing
            ? route('admin.users.update', $user)
            : route('admin.users.store') }}"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- ACCOUNT INFORMATION --}}
        <div class="user-card">

            <div class="user-card-header">

                <div class="user-section-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h4 class="user-card-title">Account Information</h4>
                    <p class="user-card-subtitle">
                        Enter the user's personal details and system access settings.
                    </p>
                </div>

            </div>

            <div class="user-card-body">

                <div class="row g-4">

                    {{-- FULL NAME --}}
                    <div class="col-md-6">
                        <label for="name" class="form-label">
                            Full Name <span class="required-mark">*</span>
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                            maxlength="255"
                            autocomplete="name"
                            placeholder="Enter full name"
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6">
                        <label for="email" class="form-label">
                            Email Address <span class="required-mark">*</span>
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                            maxlength="255"
                            autocomplete="email"
                            placeholder="Enter email address"
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-6">
                        <label for="role" class="form-label">
                            Account Role <span class="required-mark">*</span>
                        </label>

                        <select
                            id="role"
                            name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required
                        >
                            <option value="staff"
                                @selected(old('role', $user->role ?: 'staff') === 'staff')>
                                Staff
                            </option>

                            <option value="admin"
                                @selected(old('role', $user->role) === 'admin')>
                                Administrator
                            </option>
                        </select>

                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <span class="form-help">
                            Administrators can manage users, devices, schedules, and system settings.
                        </span>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label for="is_active" class="form-label">
                            Account Status <span class="required-mark">*</span>
                        </label>

                        <select
                            id="is_active"
                            name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror"
                            required
                        >
                            <option value="1"
                                @selected((string) old('is_active', $user->is_active ? '1' : '0') === '1')>
                                Active
                            </option>

                            <option value="0"
                                @selected((string) old('is_active', $user->is_active ? '1' : '0') === '0')>
                                Inactive
                            </option>
                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <span class="form-help">
                            Inactive accounts should not be allowed to sign in.
                        </span>
                    </div>

                </div>

            </div>
        </div>

        {{-- SIGN-IN CREDENTIALS --}}
        <div class="user-card">

            <div class="user-card-header">

                <div class="user-section-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h4 class="user-card-title">Sign-in Credentials</h4>
                    <p class="user-card-subtitle">
                        {{ $editing
                            ? 'Update the password only if you want to change the existing one.'
                            : 'Set a secure password for the new account.' }}
                    </p>
                </div>

            </div>

            <div class="user-card-body">

                <div class="row g-4">

                    {{-- PASSWORD --}}
                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            Password
                            @unless($editing)
                                <span class="required-mark">*</span>
                            @endunless
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            @unless($editing) required @endunless
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="{{ $editing ? 'Leave blank to keep current password' : 'Enter password' }}"
                        >

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <span class="form-help">
                            {{ $editing
                                ? 'Leave blank to keep the current password.'
                                : 'Use at least 8 characters.' }}
                        </span>
                    </div>

                    {{-- PASSWORD CONFIRMATION --}}
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">
                            Confirm Password
                            @unless($editing)
                                <span class="required-mark">*</span>
                            @endunless
                        </label>

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="form-control"
                            @unless($editing) required @endunless
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Re-enter password"
                        >

                        <span class="form-help">
                            Enter the same password to confirm.
                        </span>
                    </div>

                </div>

                {{-- ACCOUNT NOTE --}}
                <div class="account-note">
                    <i class="bi bi-info-circle"></i>

                    <div>
                        <strong>Account Access Information</strong>

                        <p>
                            Staff accounts have limited system access.
                            Administrator accounts have additional management permissions.
                            Make sure the selected role is appropriate for the user.
                        </p>
                    </div>
                </div>

            </div>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="user-card">

            <div class="user-card-footer">

                <a href="{{ route('admin.users.index') }}" class="btn-user-light">
                    <i class="bi bi-arrow-left"></i>
                    Back to Users
                </a>

                <div class="user-footer-actions">

                    <a href="{{ route('admin.users.index') }}" class="btn-user-light">
                        Cancel
                    </a>

                    <button type="submit" class="btn-user-orange">
                        <i class="bi {{ $editing ? 'bi-check-lg' : 'bi-person-plus' }}"></i>
                        {{ $editing ? 'Save Changes' : 'Create User' }}
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
