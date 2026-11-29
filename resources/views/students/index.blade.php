
@extends('layouts.app')

@section('title', 'Student Management')
@section('page-heading', 'Student Management')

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
        gap: 5px;
    }

    .management-actions .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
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
    }
</style>

<div class="management-page">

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

            <a href="{{ route('students.create') }}" class="btn btn-light px-3 py-2">
                <i class="bi bi-person-plus me-1"></i>
                Add Student
            </a>

        </div>
    </div>

    <div class="management-breadcrumb mb-4">
        <i class="bi bi-house-door me-1"></i>
        Dashboard
        <i class="bi bi-chevron-right mx-2"></i>
        <span class="fw-semibold text-body">Student Management</span>
    </div>

    <div class="management-card">

        <div class="management-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h6 class="management-card-title">
                        Registered Students
                    </h6>

                    <p class="management-card-subtitle">
                        View and manage student records.
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
                  style="font-size:12px;">
                {{ $students->total() }} Records
            </span>
        </div>

        <div class="management-filters">
            <form method="GET"
                  action="{{ route('students.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-lg-6 col-md-6">
                    <label class="form-label">Search Student</label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Student ID, name, or course..."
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

                    <a href="{{ route('students.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        <div class="table-responsive">
            <table class="table management-table align-middle">

                <thead>
                    <tr>
                        <th>Student Information</th>
                        <th>Student ID</th>
                        <th>Course / Year</th>
                        <th>Guardians</th>
                        <th>RFID Cards</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)

                        <tr>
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

                            <td class="fw-semibold">
                                {{ $student->student_id }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $student->course ?: '—' }}
                                </div>

                                <div class="student-subtext">
                                    {{ $student->year_level ?: '' }}
                                    {{ $student->section ? ' / ' . $student->section : '' }}
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border px-2 py-2">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $student->guardians->count() }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border px-2 py-2">
                                    <i class="bi bi-credit-card me-1"></i>
                                    {{ $student->rfidCards->where('status', 'active')->count() }}
                                </span>
                            </td>

                            <td>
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
                            </td>

                            <td class="text-end">
                                <div class="management-actions">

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
                                          onsubmit="return confirm('Archive this student record?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger"
                                                title="Archive">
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
                                    No Student Records Found
                                </div>

                                <p class="management-empty-text">
                                    No students match your search criteria.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        @if($students->hasPages())
            <div class="management-pagination">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
