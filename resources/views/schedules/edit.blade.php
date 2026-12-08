@extends('layouts.app')

@section('title', 'Edit Class Schedule')
@section('page-heading', 'Edit Class Schedule')

@section('content')
<div class="management-page" style="max-width:1200px;margin:auto;">
    <form method="POST" action="{{ route('schedules.update', $schedule) }}">
        @csrf
        @method('PUT')
        @include('schedules._form', ['schedule' => $schedule])
    </form>
</div>
@endsection