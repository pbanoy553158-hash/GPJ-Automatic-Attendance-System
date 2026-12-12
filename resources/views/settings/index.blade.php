@extends('layouts.app')

@section('title', 'System Settings')
@section('page-heading', 'System Settings')

@section('content')
<div class="container-fluid px-0" style="max-width:1100px">
    <div class="management-hero p-4 mb-4 rounded-4 text-white"
         style="background:linear-gradient(120deg,#172033,#263b59)">
        <div class="d-flex align-items-center gap-3 mb-2">
            <i class="bi bi-gear fs-2 text-warning"></i>
            <h2 class="h4 mb-0 fw-bold">System Settings</h2>
        </div>
        <p class="mb-0 text-white-50">Configure school identity, academic defaults, and SMS notification enablement.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h3 class="h6 fw-bold mb-1"><i class="bi bi-building me-2 text-primary"></i>School information</h3>
                <p class="small text-secondary mb-0">The school name appears in the application sidebar.</p>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="school_name" class="form-label fw-semibold">School name <span class="text-danger">*</span></label>
                        <input id="school_name" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? '') }}"
                               class="form-control @error('school_name') is-invalid @enderror" required maxlength="255">
                        @error('school_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="school_address" class="form-label fw-semibold">Address</label>
                        <textarea id="school_address" name="school_address" rows="2"
                                  class="form-control @error('school_address') is-invalid @enderror" maxlength="1000">{{ old('school_address', $settings['school_address'] ?? '') }}</textarea>
                        @error('school_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="school_phone" class="form-label fw-semibold">Contact phone</label>
                        <input id="school_phone" name="school_phone" value="{{ old('school_phone', $settings['school_phone'] ?? '') }}"
                               class="form-control @error('school_phone') is-invalid @enderror" maxlength="50">
                        @error('school_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="school_email" class="form-label fw-semibold">Contact email</label>
                        <input id="school_email" name="school_email" type="email" value="{{ old('school_email', $settings['school_email'] ?? '') }}"
                               class="form-control @error('school_email') is-invalid @enderror" maxlength="255">
                        @error('school_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h3 class="h6 fw-bold mb-1"><i class="bi bi-calendar-range me-2 text-primary"></i>Academic defaults</h3>
                <p class="small text-secondary mb-0">These values prefill new schedules; each schedule can still use its own dates and attendance window.</p>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="academic_year" class="form-label fw-semibold">Academic year <span class="text-danger">*</span></label>
                        <input id="academic_year" name="academic_year" value="{{ old('academic_year', $settings['academic_year'] ?? '') }}"
                               class="form-control @error('academic_year') is-invalid @enderror" required maxlength="50" placeholder="2026-2027">
                        @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="semester" class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                        @php($currentSemester = old('semester', $settings['semester'] ?? ''))
                        <select id="semester" name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                            <option value="">Select semester</option>
                            @foreach(collect(['1st Semester', '2nd Semester', 'Summer'])->merge($currentSemester !== '' ? [$currentSemester] : [])->unique()->values() as $semesterOption)
                                <option value="{{ $semesterOption }}" @selected($currentSemester === $semesterOption)>{{ $semesterOption }}</option>
                            @endforeach
                        </select>
                        @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h3 class="h6 fw-bold mb-1"><i class="bi bi-chat-dots me-2 text-primary"></i>SMS notifications</h3>
                <p class="small text-secondary mb-0">This setting works together with server-side gateway configuration.</p>
            </div>
            <div class="card-body p-4">
                <input type="hidden" name="sms_enabled" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="sms_enabled" name="sms_enabled" value="1"
                           @checked((string) old('sms_enabled', $settings['sms_enabled'] ?? '0') === '1')>
                    <label class="form-check-label fw-semibold" for="sms_enabled">Enable SMS notifications</label>
                </div>
                @error('sms_enabled')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                @if(!$smsEnvironmentEnabled || !$smsGatewayConfigured)
                    <div class="alert alert-info mt-3 mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>
                        SMS will not be sent until the server administrator enables SMS in the environment and configures the gateway credentials.
                    </div>
                @else
                    <div class="small text-success mt-3"><i class="bi bi-check-circle me-1"></i>Server-side SMS gateway configuration is present.</div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Save settings</button>
        </div>
    </form>
</div>
@endsection
