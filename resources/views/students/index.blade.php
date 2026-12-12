 @extends('layouts.app')

@section('title', 'Student Management')
@section('page-heading', 'Student Management')

@section('content')
@php
    $showArchived = $showArchived ?? request()->boolean('archived');
    $activeCount = $activeCount ?? 0;
    $archivedCount = $archivedCount ?? 0;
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

    .management-tabs {
        display: flex;
        gap: 8px;
        padding: 17px 22px 0;
        border-bottom: 1px solid #eeeeee;
        flex-wrap: wrap;
    }

    .management-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 15px;
        color: #777;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        border-bottom: 3px solid transparent;
        margin-bottom: -1px;
        transition: .15s ease;
    }

    .management-tab:hover {
        color: #e87924;
    }

    .management-tab.active {
        color: #e87924;
        border-bottom-color: #e87924;
    }

    .management-tab-count {
        padding: 3px 8px;
        border-radius: 20px;
        background: #f1f1f1;
        color: #666;
        font-size: 11px;
        font-weight: 700;
    }

    .management-tab.active .management-tab-count {
        background: rgba(232,121,36,.12);
        color: #e87924;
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

    /* REGISTER STUDENT BUTTON - SLIGHTLY SMALLER */
    .btn-register-student {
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
        transition: all .2s ease;
        box-shadow: 0 3px 9px rgba(232,121,36,.18);
    }

    .btn-register-student:hover,
    .btn-register-student:focus {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 13px rgba(232,121,36,.25);
    }

    .btn-register-student i {
        font-size: 16px;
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

    .management-avatar,
    .management-avatar-placeholder {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .management-avatar {
        object-fit: cover;
    }

    .management-avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff3e9;
        color: #e87924;
        font-size: 19px;
    }

    .student-name {
        font-size: 13px;
        font-weight: 650;
        color: #333;
    }

    .student-subtext {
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

    .management-actions .btn:hover,
    .management-actions .btn:focus {
        transform: translateY(-1px);
    }

    .management-actions .btn-outline-secondary { color: #7c8b9e !important; }

    .management-actions .btn-outline-secondary:hover,
    .management-actions .btn-outline-secondary:focus {
        color: #55657a !important;
        background: rgba(124,139,158,.15) !important;
    }

    .management-actions .btn-outline-primary { color: #5c9cf5 !important; }

    .management-actions .btn-outline-primary:hover,
    .management-actions .btn-outline-primary:focus {
        color: #2f7ae5 !important;
        background: rgba(92,156,245,.16) !important;
    }

    .management-actions .btn-outline-danger { color: #eb737d !important; }

    .management-actions .btn-outline-danger:hover,
    .management-actions .btn-outline-danger:focus {
        color: #d64552 !important;
        background: rgba(235,115,125,.16) !important;
    }

    .management-actions .btn-outline-success { color: #52be88 !important; }

    .management-actions .btn-outline-success:hover,
    .management-actions .btn-outline-success:focus {
        color: #299e63 !important;
        background: rgba(82,190,136,.16) !important;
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

    .archive-date {
        color: #888;
        font-size: 12px;
        margin-top: 4px;
    }

    @media(max-width:767px) {
        .management-hero { padding: 21px; }
        .management-card-header { padding: 16px 18px; }
        .management-tabs { padding-left: 18px; padding-right: 18px; }
        .management-filters { padding: 17px 18px; }
        .management-pagination { padding: 15px 18px; }
        .management-hero .btn-register-student { width: 100%; }
    }
</style>

<div class="management-page">

    {{-- PAGE HERO --}}
    <div class="management-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative"
             style="z-index:1;">

            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-1">Student Management</h3>
                    <p class="mb-0 text-white-50" style="font-size:13px;">
                        Manage student information and enrollment records.
                    </p>
                </div>
            </div>

            @unless($showArchived)
                <a href="{{ route('students.create') }}"
                   class="btn-register-student">
                    <i class="bi bi-person-plus-fill"></i>
                    Register Student
                </a>
            @endunless

        </div>
    </div>

    {{-- BREADCRUMB --}}
    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Student Management</span>

        @if($showArchived)
            <i class="bi bi-chevron-right mx-2"></i>
            <span class="fw-semibold text-body">Archived Students</span>
        @endif
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="management-card">

        {{-- CARD HEADER --}}
        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    @if($showArchived)
                        <i class="bi bi-archive"></i>
                    @else
                        <i class="bi bi-people"></i>
                    @endif
                </div>

                <div>
                    <h6 class="management-card-title">
                        {{ $showArchived ? 'Archived Students' : 'Registered Students' }}
                    </h6>

                    <p class="management-card-subtitle">
                        @if($showArchived)
                            View and restore previously archived student records.
                        @else
                            View and manage active student records.
                        @endif
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $students->total() }} Records
            </span>
        </div>

        {{-- ACTIVE / ARCHIVED TABS --}}
        <div class="management-tabs">
            <a href="{{ route('students.index') }}"
               class="management-tab {{ !$showArchived ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                Active Students
                <span class="management-tab-count">{{ $activeCount }}</span>
            </a>

            <a href="{{ route('students.index', ['archived' => 1]) }}"
               class="management-tab {{ $showArchived ? 'active' : '' }}">
                <i class="bi bi-archive"></i>
                Archived
                <span class="management-tab-count">{{ $archivedCount }}</span>
            </a>
        </div>

        {{-- FILTERS --}}
        <div class="management-filters">
            <form method="GET"
                  action="{{ route('students.index') }}"
                  class="row g-3 align-items-end">

                @if($showArchived)
                    <input type="hidden" name="archived" value="1">
                @endif

                <div class="col-lg-6 col-md-6">
                    <label class="form-label">Search Student</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Student ID, name, or program..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="form-label">Enrollment Status</label>
                    <select name="status" class="form-select">
                        <option value="">All enrollment statuses</option>
                        @foreach(['active', 'inactive', 'graduated', 'transferred'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-filter flex-fill">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('students.index', $showArchived ? ['archived' => 1] : []) }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- STUDENT TABLE --}}
        <div class="table-responsive">
            <table class="table management-table align-middle">
                <thead>
                    <tr>
                        <th>Student Information</th>
                        <th>Student ID</th>
                        <th>Program / Year</th>
                        <th>Guardians</th>
                        <th>RFID Cards</th>

                        @if($showArchived)
                            <th>Archived Date</th>
                        @else
                            <th>Status</th>
                        @endif

                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr>
                            {{-- STUDENT INFORMATION --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($student->photo_path)
                                        <img src="{{ asset('storage/' . $student->photo_path) }}"
                                             class="management-avatar"
                                             alt="Student photo">
                                    @else
                                        <div class="management-avatar-placeholder">
                                            <i class="bi bi-person"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="student-name">
                                            {{ $student->full_name }}
                                        </div>
                                        <div class="student-subtext">
                                            {{ $student->email ?: 'No email provided' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- STUDENT ID --}}
                            <td class="fw-semibold">
                                {{ $student->student_id }}
                            </td>

                            {{-- PROGRAM / YEAR --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ $student->program ?: '—' }}
                                </div>
                                <div class="student-subtext">
                                    {{ $student->year_level ?: '' }}
                                    {{ $student->section ? ' / ' . $student->section : '' }}
                                </div>
                            </td>

                            {{-- GUARDIANS --}}
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-2">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $student->guardians->count() }}
                                </span>
                            </td>

                            {{-- RFID CARDS --}}
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-2">
                                    <i class="bi bi-credit-card me-1"></i>
                                    {{ $student->rfidCards->where('status', 'active')->count() }}
                                </span>
                            </td>

                            {{-- STATUS / ARCHIVED DATE --}}
                            <td>
                                @if($showArchived)
                                    <span class="management-status bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-archive-fill"></i>
                                        Archived
                                    </span>
                                    <div class="archive-date">
                                        {{ $student->deleted_at?->format('M d, Y h:i A') ?? '—' }}
                                    </div>
                                @else
                                    @if($student->enrollment_status === 'active')
                                        <span class="management-status bg-success bg-opacity-10 text-success">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Active
                                        </span>
                                    @elseif($student->enrollment_status === 'inactive')
                                        <span class="management-status bg-secondary bg-opacity-10 text-secondary">
                                            <i class="bi bi-pause-circle-fill"></i>
                                            Inactive
                                        </span>
                                    @elseif($student->enrollment_status === 'graduated')
                                        <span class="management-status bg-primary bg-opacity-10 text-primary">
                                            <i class="bi bi-mortarboard-fill"></i>
                                            Graduated
                                        </span>
                                    @else
                                        <span class="management-status bg-warning bg-opacity-10 text-warning">
                                            {{ ucfirst($student->enrollment_status) }}
                                        </span>
                                    @endif
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="text-end">
                                <div class="management-actions">
                                    @if($showArchived)
                                        <form action="{{ route('students.restore', $student->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Restore this student record?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-outline-success"
                                                    title="Restore">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                <span class="d-none d-xl-inline ms-1">Restore</span>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('students.show', $student) }}"
                                           class="btn btn-outline-secondary"
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('students.edit', $student) }}"
                                           class="btn btn-outline-primary"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('students.destroy', $student) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Archive this student record? It will no longer appear in active student records.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger"
                                                    title="Archive">
                                                <i class="bi bi-archive"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="management-empty">
                                @if($showArchived)
                                    <i class="bi bi-archive d-block mb-3"></i>
                                    <div class="management-empty-title">
                                        No Archived Students
                                    </div>
                                    <p class="management-empty-text">
                                        Archived student records will appear here.
                                    </p>
                                @else
                                    <i class="bi bi-people d-block mb-3"></i>
                                    <div class="management-empty-title">
                                        No Student Records Found
                                    </div>
                                    <p class="management-empty-text">
                                        No students match your search criteria.
                                    </p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($students->hasPages())
            <div class="management-pagination">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection