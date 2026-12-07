
@extends('layouts.app')

@section('title', 'Edit Class Schedule')
@section('page-heading', 'Edit Class Schedule')

@section('content')

<div class="container-fluid px-0">

    <div class="management-page">

        {{-- Page Header --}}
        <div class="management-hero mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <span class="hero-label">SCHEDULE MANAGEMENT</span>

                    <h3 class="mb-1 text-white">
                        Edit Class Schedule
                    </h3>

                    <p class="mb-0 text-white-50">
                        Update the class schedule and attendance time settings.
                    </p>
                </div>

                <a href="{{ route('schedules.index') }}"
                   class="btn btn-light rounded-pill px-4">

                    <i class="bi bi-arrow-left me-1"></i>
                    Back to Schedules

                </a>

            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4">

                <strong>
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Please correct the following errors:
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        {{-- Edit Schedule Form --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body p-4">

                <form
                    action="{{ route('schedules.update', $schedule->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    {{-- Correct shared form filename --}}
                    @include('schedules._form', [
                        'schedule' => $schedule,
                        'submitLabel' => 'Update Schedule',
                    ])

                    {{-- Form Actions --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">

                        <a href="{{ route('schedules.index') }}"
                           class="btn btn-light rounded-pill px-4">

                            Cancel

                        </a>

                        <button type="submit"
                                class="btn rounded-pill px-4 text-white"
                                style="background:#e87924;border-color:#e87924;">

                            <i class="bi bi-check-circle me-1"></i>
                            Update Schedule

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<style>
    .management-page {
        max-width: 1500px;
        margin: auto;
    }

    .management-hero {
        padding: 26px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
    }

    .hero-label {
        display: inline-block;
        color: #f6a45e;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
    }
</style>

@endsection
