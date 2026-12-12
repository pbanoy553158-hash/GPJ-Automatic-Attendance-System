@extends('layouts.app')

@section('title', $isEdit ? 'Edit User' : 'Add User')
@section('page-heading', $isEdit ? 'Edit User' : 'Add User')

@section('content')
<div class="container-fluid px-0" style="max-width:900px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" aria-label="Back to users">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h2 class="h4 fw-bold mb-1">{{ $isEdit ? 'Edit account' : 'Create account' }}</h2>
            <p class="text-secondary mb-0">Manage account details, access level, and sign-in credentials.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-semibold">Full name <span class="text-danger">*</span></label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required maxlength="255" autocomplete="name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label fw-semibold">Email address <span class="text-danger">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required maxlength="255" autocomplete="email">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="staff" @selected(old('role', $user->role ?: 'staff') === 'staff')>Staff</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Administrators can manage devices, users, schedules, and system settings.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="is_active" class="form-label fw-semibold">Account status <span class="text-danger">*</span></label>
                        <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                            <option value="1" @selected((string) old('is_active', $user->is_active ? '1' : '0') === '1')>Active</option>
                            <option value="0" @selected((string) old('is_active', $user->is_active ? '1' : '0') === '0')>Inactive</option>
                        </select>
                        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-semibold">
                            Password @unless($isEdit)<span class="text-danger">*</span>@endunless
                        </label>
                        <input id="password" name="password" type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               @unless($isEdit) required @endunless minlength="8" autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($isEdit)<div class="form-text">Leave blank to keep the current password.</div>@endif
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Confirm password @unless($isEdit)<span class="text-danger">*</span>@endunless
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                               class="form-control" @unless($isEdit) required @endunless minlength="8" autocomplete="new-password">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Save changes' : 'Create user' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
