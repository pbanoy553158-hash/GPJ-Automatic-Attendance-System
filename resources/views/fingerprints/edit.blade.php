
@extends('layouts.app')

@section('title', 'Edit Fingerprint')
@section('page-heading', 'Edit Fingerprint')

@section('content')
    @php
        $editing = true;
        $isEdit = true;

        $isAuthorized = (bool) ($isAuthorized ?? false);

        $selectedStudentId = old(
            'student_id',
            $fingerprint->student_id
        );

        $registrationDeviceId = $fingerprint->device_id;

        $deviceAvailable = false;
    @endphp

    @include('fingerprints.form')
@endsection
