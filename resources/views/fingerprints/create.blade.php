
@extends('layouts.app')

@section('title', 'Register Fingerprint')
@section('page-heading', 'Register Fingerprint')

@section('content')
    @php
        $fingerprint = $fingerprint ?? new \App\Models\FingerprintTemplate();

        $editing = false;
        $isEdit = false;
        $isAuthorized = false;

        $selectedStudentId = old(
            'student_id',
            $selectedStudentId ?? $selectedStudent ?? request('student_id')
        );

        $registrationDeviceId = old(
            'device_id',
            $registrationDeviceId ?? $registrationDevice?->device_id
        );

        $deviceAvailable = $deviceAvailable ?? false;
    @endphp

    @include('fingerprints.form')
@endsection
