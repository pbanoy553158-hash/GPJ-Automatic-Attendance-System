
@extends('layouts.app')

@section('title', 'Create Schedule')
@section('page-heading', 'Create Schedule')

@section('content')
<div class="management-page" style="max-width:1100px;margin:auto;">

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Create Class Schedule</h4>
            <p class="text-muted mb-0" style="font-size:13px;">
                Configure the class information, attendance times, and school days.
            </p>
        </div>

        <a href="{{ route('schedules.index') }}"
           class="btn btn-outline-secondary btn-sm px-3 py-2">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Schedules
        </a>
    </div>

    <form method="POST" action="{{ route('schedules.store') }}">
        @csrf

        @include('schedules._form')

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('schedules.index') }}"
               class="btn btn-outline-secondary px-4 py-2">
                Cancel
            </a>

            <button type="submit" class="btn btn-orange px-4 py-2"
                    style="background:#e87924;border-color:#e87924;color:#fff;">
                <i class="bi bi-check-lg me-1"></i>
                Save Schedule
            </button>
        </div>
    </form>
</div>
@endsection
