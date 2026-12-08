@extends('layouts.app')

@section('title', 'Create Class Schedule')
@section('page-heading', 'Create Class Schedule')

@section('content')
<div class="management-page" style="max-width:1200px;margin:auto;">
    <form method="POST" action="{{ route('schedules.store') }}">
        @csrf
        @include('schedules._form', ['schedule' => $schedule ?? new \App\Models\Schedule()])
    </form>
</div>
@endsection