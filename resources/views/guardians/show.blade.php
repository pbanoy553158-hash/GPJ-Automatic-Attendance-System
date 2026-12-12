
@extends('layouts.app')

@section('title', 'Guardian Details')
@section('page-heading', 'Guardian Details')

@section('content')

@php
    $linkedStudents = $guardian->students;

    $studentCount = $linkedStudents->count();
@endphp

<div class="guardian-details-page">

    {{-- PAGE HEADER --}}
    <div class="guardian-details-hero">

        <div class="guardian-hero-content">

            <div class="guardian-hero-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <div>
                <h3>Guardian Details</h3>
                <p>
                    View guardian contact information, notification preferences,
                    and linked student records.
                </p>
            </div>

        </div>

        <a href="{{ route('guardians.edit', $guardian) }}"
           class="guardian-hero-button">
            <i class="bi bi-pencil-square"></i>
            Edit Guardian
        </a>

    </div>

    {{-- BREADCRUMB: BELOW HEADER --}}
    <div class="guardian-breadcrumb">

        <a href="{{ route('guardians.index') }}">
            <i class="bi bi-people me-1"></i>
            Guardians
        </a>

        <i class="bi bi-chevron-right"></i>

        <span>Guardian Details</span>

    </div>

    {{-- GUARDIAN PROFILE --}}
    <div class="guardian-detail-card">

        <div class="guardian-profile-body">

            <div class="guardian-profile-avatar">
                <i class="bi bi-person"></i>
            </div>

            <div class="guardian-profile-info">

                <div class="guardian-profile-heading">

                    <div>
                        <h4>{{ $guardian->full_name }}</h4>

                        <p>
                            <i class="bi bi-person-badge me-1"></i>
                            Guardian Account
                        </p>
                    </div>

                    <span class="badge {{ $guardian->is_active ? 'bg-success' : 'bg-secondary' }} guardian-status-badge">
                        {{ $guardian->is_active ? 'Active' : 'Inactive' }}
                    </span>

                </div>

                <div class="guardian-profile-meta">

                    <span>
                        <i class="bi bi-telephone"></i>
                        {{ $guardian->contact_number ?? 'No contact number' }}
                    </span>

                    <span>
                        <i class="bi bi-envelope"></i>
                        {{ $guardian->email ?? 'No email address' }}
                    </span>

                    <span>
                        <i class="bi bi-people"></i>
                        {{ $studentCount }}
                        {{ $studentCount === 1 ? 'Linked Student' : 'Linked Students' }}
                    </span>

                </div>

            </div>

        </div>

    </div>

    {{-- INFORMATION SECTIONS --}}
    <div class="row g-4">

        {{-- CONTACT INFORMATION --}}
        <div class="col-lg-6">

            <div class="guardian-detail-card h-100">

                <div class="guardian-section-header">

                    <div class="guardian-section-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <div>
                        <h6>Contact Information</h6>
                        <p>Personal and contact details</p>
                    </div>

                </div>

                <div class="guardian-section-body">

                    <div class="guardian-info-row">
                        <span>Full Name</span>
                        <strong>{{ $guardian->full_name }}</strong>
                    </div>

                    <div class="guardian-info-row">
                        <span>Primary Contact</span>
                        <strong>{{ $guardian->contact_number ?? '—' }}</strong>
                    </div>

                    <div class="guardian-info-row">
                        <span>Secondary Contact</span>
                        <strong>{{ $guardian->secondary_contact_number ?? '—' }}</strong>
                    </div>

                    <div class="guardian-info-row">
                        <span>Email Address</span>
                        <strong>{{ $guardian->email ?? '—' }}</strong>
                    </div>

                    <div class="guardian-info-row">
                        <span>SMS Consent</span>

                        <span class="badge {{ $guardian->sms_consent ? 'bg-success' : 'bg-secondary' }}">
                            {{ $guardian->sms_consent ? 'Granted' : 'Not Granted' }}
                        </span>
                    </div>

                    <div class="guardian-info-row">
                        <span>Phone Verification</span>

                        <span class="badge {{ $guardian->phone_verified ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $guardian->phone_verified ? 'Verified' : 'Not Verified' }}
                        </span>
                    </div>

                    <div class="guardian-info-row">
                        <span>Account Status</span>

                        <span class="badge {{ $guardian->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $guardian->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                </div>

            </div>

        </div>

        {{-- LINKED STUDENTS --}}
        <div class="col-lg-6">

            <div class="guardian-detail-card h-100">

                <div class="guardian-section-header">

                    <div class="guardian-section-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <div>
                        <h6>Linked Students</h6>
                        <p>Students assigned to this guardian</p>
                    </div>

                    <span class="guardian-count">
                        {{ $studentCount }} {{ $studentCount === 1 ? 'linked' : 'linked' }}
                    </span>

                </div>

                <div class="guardian-section-body">

                    @forelse($linkedStudents as $student)

                        <div class="guardian-student-item">

                            <div class="guardian-student-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="guardian-student-content">

                                <div class="guardian-student-heading">

                                    <strong>{{ $student->full_name }}</strong>

                                    @if($student->pivot->is_primary)
                                        <span class="badge bg-success">
                                            Primary
                                        </span>
                                    @endif

                                </div>

                                <p>
                                    <i class="bi bi-person-badge me-1"></i>
                                    Student ID: {{ $student->student_id }}
                                </p>

                                <div class="guardian-student-meta">

                                    <span>
                                        <i class="bi bi-mortarboard"></i>
                                        {{ trim((string) $student->program) ?: 'Program not specified' }}
                                    </span>

                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        {{ $student->year_level ?? 'Year level not specified' }}
                                    </span>

                                    <span>
                                        <i class="bi bi-people"></i>
                                        {{ $student->section ?? 'No section' }}
                                    </span>

                                </div>

                                <div class="guardian-relationship">
                                    Relationship:
                                    <strong>
                                        {{ $student->pivot->relationship ?? 'Guardian' }}
                                    </strong>
                                </div>

                            </div>

                            <a href="{{ route('students.show', $student) }}"
                               class="guardian-view-student"
                               title="View Student Details"
                               aria-label="View {{ $student->full_name }} details">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        </div>

                    @empty

                        <div class="guardian-empty-state">
                            <i class="bi bi-people"></i>
                            <p>No students are linked to this guardian.</p>
                        </div>

                    @endforelse

                    <div class="guardian-section-action">

                        <a href="{{ route('guardians.edit', $guardian) }}"
                           class="guardian-outline-button">
                            <i class="bi bi-pencil-square"></i>
                            Manage Linked Students
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>
    .guardian-details-page {
        max-width: 1200px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    /* PAGE HEADER */

    .guardian-details-hero {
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

    .guardian-details-hero::after {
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

    .guardian-hero-content {
        display: flex;
        align-items: center;
        gap: 17px;
        position: relative;
        z-index: 1;
    }

    /* STANDALONE ORANGE HERO ICON */

    .guardian-hero-icon {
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

    .guardian-details-hero h3 {
        font-size: 21px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .guardian-details-hero p {
        font-size: 13px;
        color: rgba(255,255,255,.72);
        margin: 0;
        line-height: 1.6;
    }

    /* EDIT BUTTON */

    .guardian-hero-button {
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

    .guardian-hero-button:hover {
        background: #d96b18;
        color: #fff;
        transform: translateY(-1px);
    }

    /* BREADCRUMB */

    .guardian-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0 0 22px;
        font-size: 12px;
        color: var(--bs-secondary-color, #999);
    }

    .guardian-breadcrumb a {
        display: inline-flex;
        align-items: center;
        color: #e87924;
        text-decoration: none;
        font-weight: 600;
        transition: .2s ease;
    }

    .guardian-breadcrumb a:hover {
        color: #d96b18;
    }

    .guardian-breadcrumb i {
        font-size: 10px;
    }

    .guardian-breadcrumb span {
        color: var(--bs-body-color);
        font-weight: 600;
    }

    /* DETAIL CARDS */

    .guardian-detail-card {
        background: var(--bs-body-bg, #fff);
        border: 1px solid #ececec;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    /* GUARDIAN PROFILE */

    .guardian-profile-body {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px;
    }

    .guardian-profile-avatar {
        width: 94px;
        height: 94px;
        flex-shrink: 0;
        border-radius: 18px;
        overflow: hidden;
        background: #fff4eb;
        border: 1px solid #f2e2d6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e87924;
        font-size: 42px;
    }

    .guardian-profile-info {
        flex: 1;
        min-width: 0;
    }

    .guardian-profile-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .guardian-profile-heading h4 {
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .guardian-profile-heading p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .guardian-profile-heading p i {
        color: #e87924;
    }

    .guardian-status-badge {
        font-size: 11px;
        padding: 7px 10px;
        border-radius: 7px;
        white-space: nowrap;
    }

    .guardian-profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 20px;
        margin-top: 15px;
    }

    .guardian-profile-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        color: #777;
        overflow-wrap: anywhere;
    }

    .guardian-profile-meta i {
        color: #e87924;
    }

    /* SECTION HEADERS */

    .guardian-section-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
    }

    /* STANDALONE ORANGE SECTION ICONS */

    .guardian-section-icon {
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

    .guardian-section-header h6 {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .guardian-section-header p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .guardian-count {
        margin-left: auto;
        padding: 6px 9px;
        background: #f7f7f7;
        border-radius: 7px;
        color: #777;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .guardian-section-body {
        padding: 20px;
    }

    /* INFORMATION ROWS */

    .guardian-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f1f1;
        font-size: 13px;
    }

    .guardian-info-row:first-child {
        padding-top: 0;
    }

    .guardian-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .guardian-info-row > span:first-child {
        color: #888;
        flex-shrink: 0;
    }

    .guardian-info-row strong {
        color: var(--bs-body-color);
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .guardian-info-row .badge {
        font-size: 10px;
        padding: 5px 8px;
        white-space: nowrap;
    }

    /* LINKED STUDENT ITEMS */

    .guardian-student-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f1f1;
    }

    .guardian-student-item:first-child {
        padding-top: 0;
    }

    .guardian-student-item:last-child {
        border-bottom: 0;
    }

    /* MATCHES STUDENT RELATED ICON STYLE */

    .guardian-student-icon {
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

    .guardian-student-content {
        flex: 1;
        min-width: 0;
    }

    .guardian-student-heading {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .guardian-student-heading strong {
        font-size: 13px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .guardian-student-heading .badge {
        font-size: 10px;
        padding: 5px 7px;
    }

    .guardian-student-content > p {
        font-size: 12px;
        color: #888;
        margin: 4px 0 0;
    }

    .guardian-student-content > p i {
        color: #e87924;
    }

    .guardian-student-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 15px;
        margin-top: 8px;
    }

    .guardian-student-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #888;
        font-size: 11px;
    }

    .guardian-student-meta i {
        color: #e87924;
    }

    .guardian-relationship {
        margin-top: 8px;
        font-size: 12px;
        color: #888;
    }

    .guardian-relationship strong {
        color: var(--bs-body-color);
        font-weight: 600;
    }

    /* VIEW STUDENT BUTTON */

    .guardian-view-student {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #eee;
        border-radius: 9px;
        color: #777;
        text-decoration: none;
        transition: .2s ease;
    }

    .guardian-view-student:hover {
        color: #e87924;
        border-color: #e87924;
        background: #fff7f0;
    }

    /* EMPTY STATE */

    .guardian-empty-state {
        padding: 25px 10px;
        text-align: center;
        color: #999;
    }

    .guardian-empty-state i {
        font-size: 28px;
        display: block;
        margin-bottom: 9px;
        color: #e87924;
    }

    .guardian-empty-state p {
        font-size: 13px;
        margin: 0;
    }

    /* SECTION ACTION */

    .guardian-section-action {
        padding-top: 16px;
    }

    .guardian-outline-button {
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

    .guardian-outline-button:hover {
        background: #fff7f0;
        color: #d96b18;
        border-color: #d96b18;
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {

        .guardian-details-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 22px;
        }

        .guardian-hero-button {
            width: 100%;
        }

        .guardian-profile-body {
            align-items: flex-start;
            padding: 18px;
        }

        .guardian-profile-avatar {
            width: 76px;
            height: 76px;
            font-size: 35px;
        }

        .guardian-profile-heading {
            flex-direction: column;
        }

        .guardian-profile-heading h4 {
            font-size: 16px;
        }

        .guardian-section-header {
            padding: 16px 18px;
        }

        .guardian-section-body {
            padding: 18px;
        }

    }

    @media (max-width: 400px) {

        .guardian-profile-body {
            flex-direction: column;
        }

        .guardian-profile-avatar {
            width: 85px;
            height: 85px;
        }

        .guardian-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .guardian-info-row strong {
            text-align: left;
        }

        .guardian-section-header {
            flex-wrap: wrap;
        }

        .guardian-count {
            margin-left: auto;
        }

        .guardian-student-item {
            align-items: flex-start;
        }

    }
</style>

@endsection
