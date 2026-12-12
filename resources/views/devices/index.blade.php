@extends('layouts.app')

@section('title', 'Device Management')
@section('page-heading', 'Device Management')

@section('content')
<div class="container-fluid px-0">
    <div class="management-hero d-flex flex-wrap align-items-center justify-content-between gap-3 p-4 mb-4 rounded-4 text-white"
         style="background:linear-gradient(120deg,#172033,#263b59)">
        <div>
            <div class="d-flex align-items-center gap-3 mb-2">
                <i class="bi bi-cpu fs-2 text-warning"></i>
                <h2 class="h4 mb-0 fw-bold">Device Management</h2>
            </div>
            <p class="mb-0 text-white-50">Register scanners, monitor heartbeat status, and manage device credentials.</p>
        </div>
        <a href="{{ route('admin.devices.create') }}" class="btn btn-warning fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Register Device
        </a>
    </div>

    @if(session('newDeviceCredentials'))
        <div class="alert alert-warning border-0 shadow-sm" role="alert">
            <h2 class="h6 fw-bold"><i class="bi bi-shield-lock me-2"></i>Save this device token now</h2>
            <p class="small mb-2">The token is shown only once. Store it securely and configure the device before it connects.</p>
            <div class="mb-2"><strong>Device ID:</strong> {{ session('newDeviceCredentials.device_id') }}</div>
            <div class="input-group">
                <input id="device-token" class="form-control font-monospace" value="{{ session('newDeviceCredentials.device_token') }}" readonly>
                <button class="btn btn-outline-dark" type="button" onclick="navigator.clipboard.writeText(document.getElementById('device-token').value)">
                    <i class="bi bi-clipboard me-1"></i> Copy token
                </button>
            </div>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <span class="text-secondary small">Registered devices</span>
                <div class="fs-3 fw-bold">{{ $summary['total'] }}</div>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <span class="text-secondary small">Active devices</span>
                <div class="fs-3 fw-bold text-primary">{{ $summary['active'] }}</div>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <span class="text-secondary small">Online now</span>
                <div class="fs-3 fw-bold text-success">{{ $summary['online'] }}</div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 p-3">
            <form method="GET" action="{{ route('admin.devices.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold" for="device-search">Search devices</label>
                    <input id="device-search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, device ID, or location">
                </div>
                <div class="col-8 col-md-3">
                    <label class="form-label small fw-semibold" for="device-status">Status</label>
                    <select id="device-status" name="status" class="form-select">
                        <option value="">All devices</option>
                        <option value="online" @selected(request('status') === 'online')>Online</option>
                        <option value="offline" @selected(request('status') === 'offline')>Offline</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-4 col-md-3 d-flex gap-2">
                    <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.devices.index') }}">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">Device</th>
                        <th>Location</th>
                        <th>Connection</th>
                        <th>Last heartbeat</th>
                        <th class="text-end px-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devices as $device)
                        @php
                            $isOnline = $device->is_active
                                && $device->last_heartbeat_at
                                && $device->last_heartbeat_at->greaterThanOrEqualTo(now()->subMinutes(2));
                        @endphp
                        <tr>
                            <td class="px-3">
                                <div class="fw-semibold">{{ $device->name }}</div>
                                <small class="text-secondary">{{ $device->device_id }}{{ $device->model ? ' · '.$device->model : '' }}</small>
                            </td>
                            <td>{{ $device->location ?: '—' }}</td>
                            <td>
                                @if(!$device->is_active)
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @elseif($isOnline)
                                    <span class="badge text-bg-success">Online</span>
                                @else
                                    <span class="badge text-bg-danger">Offline</span>
                                @endif
                            </td>
                            <td>{{ $device->last_heartbeat_at?->diffForHumans() ?? 'Never' }}</td>
                            <td class="text-end px-3">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.devices.edit', $device) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.devices.toggle-active', $device) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">
                                            {{ $device->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.devices.rotate-token', $device) }}"
                                          onsubmit="return confirm('The current device token will stop working. Continue?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Rotate token</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">No devices match this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0">{{ $devices->links() }}</div>
    </div>
</div>
@endsection
