
@extends('layouts.app')

@section('title', 'Student Details')
@section('page-heading', 'Student Details')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $photoExists = $student->photo_path
        && Storage::disk('public')->exists($student->photo_path);

    $status = strtolower($student->enrollment_status ?? '');

    $statusClass = match ($status) {
        'active', 'enrolled' => 'success',
        'inactive', 'dropped', 'withdrawn' => 'secondary',
        'graduated' => 'primary',
        default => 'warning',
    };
@endphp

<div class="student-details-page">

    {{-- PAGE HEADER --}}
    <div class="student-details-hero">

        <div class="student-hero-content">

            <div class="student-hero-icon">
                <i class="bi bi-person-vcard"></i>
            </div>

            <div>
                <h3>Student Details</h3>
                <p>
                    View student information, assigned guardians,
                    registered RFID cards, and attendance records.
                </p>
            </div>

        </div>

        {{-- Keep Edit button in its current position --}}
        <a href="{{ route('students.edit', $student) }}"
           class="student-hero-button">
            <i class="bi bi-pencil-square"></i>
            Edit Student
        </a>

    </div>

    {{-- BREADCRUMB: BELOW HEADER, OUTSIDE HERO --}}
    <div class="student-breadcrumb">
        <a href="{{ route('students.index') }}">
            <i class="bi bi-people me-1"></i>
            Students
        </a>

        <i class="bi bi-chevron-right"></i>

        <span>Student Details</span>
    </div>

    {{-- STUDENT PROFILE --}}
    <div class="student-detail-card">

        <div class="student-profile-body">

            <div class="student-profile-photo">

                @if($photoExists)

                    <img
                        src="{{ Storage::disk('public')->url($student->photo_path) }}"
                        alt="{{ $student->full_name }}"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >

                    <div class="student-photo-fallback" style="display:none;">
                        <i class="bi bi-person"></i>
                    </div>

                @else

                    <div class="student-photo-fallback">
                        <i class="bi bi-person"></i>
                    </div>

                @endif

            </div>

            <div class="student-profile-info">

                <div class="student-profile-heading">

                    <div>
                        <h4>{{ $student->full_name }}</h4>

                        <p>
                            <i class="bi bi-person-badge me-1"></i>
                            Student ID: {{ $student->student_id }}
                        </p>
                    </div>

                    <span class="badge bg-{{ $statusClass }} student-status-badge">
                        {{ ucfirst($student->enrollment_status ?? 'Not specified') }}
                    </span>

                </div>

                <div class="student-profile-meta">

                    <span>
                        <i class="bi bi-mortarboard"></i>
                        {{ $student->course ?? 'Course not specified' }}
                    </span>

                    <span>
                        <i class="bi bi-calendar3"></i>
                        {{ $student->year_level ?? 'Year level not specified' }}
                    </span>

                    <span>
                        <i class="bi bi-people"></i>
                        {{ $student->section ?? 'Section not specified' }}
                    </span>

                </div>

            </div>

        </div>

    </div>

    {{-- INFORMATION SECTIONS --}}
    <div class="row g-4">

        {{-- STUDENT INFORMATION --}}
        <div class="col-lg-6">

            <div class="student-detail-card h-100">

                <div class="student-section-header">

                    <div class="student-section-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <div>
                        <h6>Student Information</h6>
                        <p>Personal and academic details</p>
                    </div>

                </div>

                <div class="student-section-body">

                    <div class="student-info-row">
                        <span>Full Name</span>
                        <strong>{{ $student->full_name }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Student ID</span>
                        <strong>{{ $student->student_id }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Gender</span>
                        <strong>{{ $student->gender ?? '—' }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Date of Birth</span>
                        <strong>
                            {{ $student->date_of_birth?->format('F d, Y') ?? '—' }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Email Address</span>
                        <strong>{{ $student->email ?? '—' }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Contact Number</span>
                        <strong>{{ $student->contact_number ?? '—' }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Course</span>
                        <strong>{{ $student->course ?? '—' }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Year Level</span>
                        <strong>{{ $student->year_level ?? '—' }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Section</span>
                        <strong>{{ $student->section ?? '—' }}</strong>
                    </div>

                    <div class="student-info-row">
                        <span>Registration Date</span>
                        <strong>
                            {{ $student->registration_date?->format('F d, Y') ?? '—' }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        {{-- ASSIGNED GUARDIANS --}}
        <div class="col-lg-6">

            <div class="student-detail-card h-100">

                <div class="student-section-header">

                    <div class="student-section-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <div>
                        <h6>Assigned Guardians</h6>
                        <p>Parents and guardian contact information</p>
                    </div>

                    <span class="student-count">
                        {{ $student->guardians->count() }} assigned
                    </span>

                </div>

                <div class="student-section-body">

                    @forelse($student->guardians as $guardian)

                        <div class="student-related-item">

                            <div class="student-related-icon">
                                <i class="bi bi-person-heart"></i>
                            </div>

                            <div class="student-related-content">

                                <div class="student-related-title">

                                    <strong>{{ $guardian->full_name }}</strong>

                                    @if($guardian->pivot->is_primary)
                                        <span class="badge bg-success">Primary</span>
                                    @endif

                                </div>

                                <p>
                                    {{ $guardian->pivot->relationship ?? 'Guardian' }}
                                    <span class="mx-1">·</span>
                                    {{ $guardian->contact_number ?? 'No contact number' }}
                                </p>

                            </div>

                        </div>

                    @empty

                        <div class="student-empty-state">
                            <i class="bi bi-people"></i>
                            <p>No guardian has been assigned.</p>
                        </div>

                    @endforelse

                    <div class="student-section-action">

                        <a href="{{ route('guardians.create') }}"
                           class="student-outline-button">
                            <i class="bi bi-plus-lg"></i>
                            Add Guardian
                        </a>

                    </div>

                </div>

            </div>

        </div>

        {{-- RFID CARDS --}}
        <div class="col-lg-6">

            <div class="student-detail-card h-100">

                <div class="student-section-header">

                    <div class="student-section-icon">
                        <i class="bi bi-credit-card-2-front"></i>
                    </div>

                    <div>
                        <h6>RFID Cards</h6>
                        <p>Registered student identification cards</p>
                    </div>

                    <span class="student-count">
                        {{ $student->rfidCards->count() }} registered
                    </span>

                </div>

                <div class="student-section-body">

                    @forelse($student->rfidCards as $card)

                        <div class="student-related-item">

                            <div class="student-related-icon">
                                <i class="bi bi-upc-scan"></i>
                            </div>

                            <div class="student-related-content">

                                <strong class="student-rfid-uid">
                                    {{ $card->uid }}
                                </strong>

                                <p>RFID Card UID</p>

                            </div>

                            <span class="badge {{ $card->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($card->status) }}
                            </span>

                        </div>

                    @empty

                        <div class="student-empty-state">
                            <i class="bi bi-credit-card"></i>
                            <p>No RFID card registered.</p>
                        </div>

                    @endforelse

                    <div class="student-section-action">

                        <a href="{{ route('rfid.create', ['student_id' => $student->id]) }}"
                           class="student-outline-button">
                            <i class="bi bi-plus-lg"></i>
                            Register RFID Card
                        </a>

                    </div>

                </div>

            </div>

        </div>

        {{-- RECENT ATTENDANCE --}}
        <div class="col-lg-6">

            <div class="student-detail-card h-100">

                <div class="student-section-header">

                    <div class="student-section-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <h6>Recent Attendance</h6>
                        <p>Student attendance history</p>
                    </div>

                    <span class="student-count">
                        {{ $student->attendance->count() }} records
                    </span>

                </div>

                <div class="student-section-body">

                    @forelse($student->attendance as $record)

                        <div class="student-related-item">

                            <div class="student-related-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>

                            <div class="student-related-content">

                                <strong>
                                    {{ $record->attendance_date?->format('M d, Y') ?? '—' }}
                                </strong>

                                <p>
                                    Time In:
                                    {{ $record->time_in ?? '—' }}
                                </p>

                            </div>

                            @php
                                $attendanceStatus = strtolower($record->status ?? '');

                                $attendanceBadge = match ($attendanceStatus) {
                                    'present' => 'success',
                                    'late' => 'warning',
                                    'absent' => 'danger',
                                    'excused' => 'info',
                                    'time_out' => 'primary',
                                    default => 'secondary',
                                };
                            @endphp

                            <span class="badge bg-{{ $attendanceBadge }}">
                                {{ ucfirst(str_replace('_', ' ', $record->status ?? 'Unknown')) }}
                            </span>

                        </div>

                    @empty

                        <div class="student-empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <p>No attendance records available.</p>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

<style>
    .student-details-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    /* PAGE HEADER */
    .student-details-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 28px;
        margin-bottom: 17px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(120deg, #172033, #263b59);
    }

    .student-details-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        border: 35px solid rgba(255,255,255,.045);
        right: -55px;
        top: -105px;
        pointer-events: none;
    }

    .student-hero-content {
        display: flex;
        align-items: center;
        gap: 17px;
        position: relative;
        z-index: 1;
    }

    /* STANDALONE ORANGE HERO ICON */
    .student-hero-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #f4a259;
        font-size: 30px;
        flex-shrink: 0;
    }

    .student-details-hero h3 {
        font-size: 21px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .student-details-hero p {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
        line-height: 1.6;
    }

    /* EDIT BUTTON */
    .student-hero-button {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 18px;
        border-radius: 9px;
        background: #e87924;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .student-hero-button:hover {
        background: #d96b18;
        color: #fff;
        transform: translateY(-1px);
    }

    /* BREADCRUMB OUTSIDE HEADER */
    .student-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0 0 22px;
        font-size: 12px;
        color: var(--bs-secondary-color, #999);
    }

    .student-breadcrumb a {
        display: inline-flex;
        align-items: center;
        color: #e87924;
        text-decoration: none;
        font-weight: 600;
        transition: .2s ease;
    }

    .student-breadcrumb a:hover {
        color: #d96b18;
    }

    .student-breadcrumb i {
        font-size: 10px;
    }

    .student-breadcrumb span {
        color: var(--bs-body-color);
        font-weight: 600;
    }

    /* DETAIL CARDS */
    .student-detail-card {
        background: var(--bs-body-bg, #fff);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    /* STUDENT PROFILE */
    .student-profile-body {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px;
    }

    .student-profile-photo {
        width: 94px;
        height: 94px;
        flex-shrink: 0;
        border-radius: 18px;
        overflow: hidden;
        background: #fff4eb;
        border: 1px solid #f2e2d6;
    }

    .student-profile-photo img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .student-photo-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff4eb;
        color: #e87924;
        font-size: 42px;
    }

    .student-profile-info {
        flex: 1;
        min-width: 0;
    }

    .student-profile-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .student-profile-heading h4 {
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .student-profile-heading p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .student-profile-heading p i {
        color: #e87924;
    }

    .student-status-badge {
        font-size: 11px;
        padding: 7px 10px;
        border-radius: 7px;
        white-space: nowrap;
    }

    .student-profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 20px;
        margin-top: 15px;
    }

    .student-profile-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        color: #777;
    }

    .student-profile-meta i {
        color: #e87924;
    }

    /* SECTION HEADERS */
    .student-section-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
    }

    /* STANDALONE ORANGE SECTION ICONS */
    .student-section-icon {
        width: auto;
        height: auto;
        padding: 0;
        border: 0;
        border-radius: 0;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: #e87924;
        font-size: 24px;
    }

    .student-section-header h6 {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .student-section-header p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .student-count {
        margin-left: auto;
        padding: 6px 9px;
        background: #f7f7f7;
        border-radius: 7px;
        color: #777;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .student-section-body {
        padding: 20px;
    }

    /* STUDENT INFORMATION ROWS */
    .student-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f1f1;
        font-size: 13px;
    }

    .student-info-row:first-child {
        padding-top: 0;
    }

    .student-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .student-info-row span {
        color: #888;
        flex-shrink: 0;
    }

    .student-info-row strong {
        color: var(--bs-body-color);
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* RELATED ITEMS */
    .student-related-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f1f1;
    }

    .student-related-item:first-child {
        padding-top: 0;
    }

    /* STANDALONE ORANGE RELATED ICONS */
    .student-related-icon {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #e87924;
        font-size: 21px;
    }

    .student-related-content {
        flex: 1;
        min-width: 0;
    }

    .student-related-content strong {
        font-size: 13px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .student-related-content p {
        font-size: 12px;
        color: #888;
        margin: 4px 0 0;
    }

    .student-related-title {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .student-related-title .badge,
    .student-related-item > .badge {
        font-size: 10px;
        padding: 5px 7px;
    }

    .student-rfid-uid {
        font-family: monospace;
        letter-spacing: .4px;
    }

    /* EMPTY STATE */
    .student-empty-state {
        padding: 25px 10px;
        text-align: center;
        color: #999;
    }

    .student-empty-state i {
        font-size: 28px;
        display: block;
        margin-bottom: 9px;
        color: #e87924;
    }

    .student-empty-state p {
        font-size: 13px;
        margin: 0;
    }

    /* SECTION ACTIONS */
    .student-section-action {
        padding-top: 16px;
    }

    .student-outline-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 14px;
        border: 1px solid #e87924;
        border-radius: 9px;
        color: #e87924;
        background: var(--bs-body-bg, #fff);
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }

    .student-outline-button:hover {
        background: #fff7f0;
        color: #d96b18;
        border-color: #d96b18;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {

        .student-details-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 22px;
        }

        .student-hero-button {
            width: 100%;
        }

        .student-profile-body {
            align-items: flex-start;
            padding: 18px;
        }

        .student-profile-photo {
            width: 76px;
            height: 76px;
        }

        .student-profile-heading {
            flex-direction: column;
        }

        .student-profile-heading h4 {
            font-size: 16px;
        }

        .student-section-header {
            padding: 16px 18px;
        }

        .student-section-body {
            padding: 18px;
        }
    }

    @media (max-width: 400px) {

        .student-profile-body {
            flex-direction: column;
        }

        .student-profile-photo {
            width: 85px;
            height: 85px;
        }

        .student-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .student-info-row strong {
            text-align: left;
        }

        .student-section-header {
            flex-wrap: wrap;
        }

        .student-count {
            margin-left: auto;
        }

    }
</style>

@endsection
