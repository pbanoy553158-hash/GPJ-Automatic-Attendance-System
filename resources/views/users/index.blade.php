@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')
<div class="container-fluid px-0">
    <div class="management-hero d-flex flex-wrap align-items-center justify-content-between gap-3 p-4 mb-4 rounded-4 text-white"
         style="background:linear-gradient(120deg,#172033,#263b59)">
        <div>
            <div class="d-flex align-items-center gap-3 mb-2">
                <i class="bi bi-person-gear fs-2 text-warning"></i>
                <h2 class="h4 mb-0 fw-bold">User Management</h2>
            </div>
            <p class="mb-0 text-white-50">Create staff and administrator accounts, update access, and deactivate accounts when needed.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-warning fw-semibold">
            <i class="bi bi-person-plus me-1"></i> Add User
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <span class="text-secondary small">Total accounts</span><div class="fs-3 fw-bold">{{ $summary['total'] }}</div>
        </div></div></div>
        <div class="col-12 col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <span class="text-secondary small">Active accounts</span><div class="fs-3 fw-bold text-success">{{ $summary['active'] }}</div>
        </div></div></div>
        <div class="col-12 col-md-4"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <span class="text-secondary small">Active administrators</span><div class="fs-3 fw-bold text-primary">{{ $summary['admins'] }}</div>
        </div></div></div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 p-3">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-7">
                    <label class="form-label small fw-semibold" for="user-search">Search users</label>
                    <input id="user-search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or email">
                </div>
                <div class="col-8 col-md-3">
                    <label class="form-label small fw-semibold" for="user-status">Account status</label>
                    <select id="user-status" name="status" class="form-select">
                        <option value="">All accounts</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-4 col-md-2 d-flex gap-2">
                    <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}" aria-label="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th class="px-3">User</th><th>Role</th><th>Status</th><th class="text-end px-3">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="px-3">
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <small class="text-secondary">{{ $user->email }}</small>
                            </td>
                            <td><span class="badge {{ $user->isAdmin() ? 'text-bg-primary' : 'text-bg-light' }}">{{ ucfirst($user->role) }}</span></td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end px-3">
                                <div class="d-inline-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary" type="submit"
                                            @disabled(auth()->id() === $user->id)>
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-5">No users match this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0">{{ $users->links() }}</div>
    </div>
</div>
@endsection
