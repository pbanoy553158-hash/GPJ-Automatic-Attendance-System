@extends('layouts.app')

@section('title', $isEdit ? 'Edit Device' : 'Register Device')
@section('page-heading', $isEdit ? 'Edit Device' : 'Register Device')

@section('content')
<div class="container-fluid px-0" style="max-width:900px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-secondary" aria-label="Back to devices">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h2 class="h4 fw-bold mb-1">{{ $isEdit ? 'Edit device details' : 'Register an attendance device' }}</h2>
            <p class="text-secondary mb-0">{{ $isEdit ? 'Device ID and credentials cannot be changed here.' : 'A secure token will be generated and displayed once after registration.' }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ $isEdit ? route('admin.devices.update', $device) : route('admin.devices.store') }}">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                @unless($isEdit)
                    <div class="mb-3">
                        <label for="device_id" class="form-label fw-semibold">Device ID <span class="text-danger">*</span></label>
                        <input id="device_id" name="device_id" value="{{ old('device_id', $device->device_id) }}"
                               class="form-control @error('device_id') is-invalid @enderror" required maxlength="255">
                        @error('device_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">This must match the device ID configured in the ESP32 firmware.</div>
                    </div>
                @else
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Device ID</label>
                        <input class="form-control" value="{{ $device->device_id }}" readonly>
                    </div>
                @endunless

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Device name <span class="text-danger">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $device->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required maxlength="255">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="model" class="form-label fw-semibold">Model</label>
                        <input id="model" name="model" value="{{ old('model', $device->model) }}"
                               class="form-control @error('model') is-invalid @enderror" maxlength="255">
                        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="location" class="form-label fw-semibold">Location</label>
                        <input id="location" name="location" value="{{ old('location', $device->location) }}"
                               class="form-control @error('location') is-invalid @enderror" maxlength="255">
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Save changes' : 'Register device' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
