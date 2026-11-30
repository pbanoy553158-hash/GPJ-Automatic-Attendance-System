
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit RFID Card' : 'Register RFID Card')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit RFID Card' : 'Register RFID Card')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    $selectedStudent = old(
        'student_id',
        $card->student_id ?: request('student_id')
    );
@endphp

<style>
    .rfid-page {
        max-width: 1100px;
        margin: 0 auto;
        color: var(--bs-body-color);
    }

    .rfid-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 25px;
    }

    .rfid-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 35px solid rgba(255,255,255,.055);
        border-radius: 50%;
        right: -55px;
        top: -100px;
        pointer-events: none;
    }

    .rfid-hero-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.13);
        font-size: 27px;
        flex-shrink: 0;
    }

    .rfid-hero-description {
        font-size: 13px;
        color: rgba(255,255,255,.65);
        margin: 0;
    }

    .rfid-breadcrumb {
        font-size: 12px;
        color: var(--bs-secondary-color);
    }

    .rfid-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .rfid-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .rfid-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .rfid-section-icon.orange {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .rfid-section-icon.green {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .rfid-section-icon.gray {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .rfid-card-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .rfid-card-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .rfid-card-body {
        padding: 24px;
    }

    .rfid-page .form-label {
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #555;
    }

    .rfid-page .form-control,
    .rfid-page .form-select {
        height: 42px;
        min-height: 42px;
        border-radius: 9px;
        font-size: 13px;
        border-color: #dedede;
        box-shadow: none;
    }

    .rfid-page .form-control:focus,
    .rfid-page .form-select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.10);
    }

    .rfid-page .form-control::placeholder {
        color: #a0a0a0;
        font-size: 13px;
    }

    .rfid-hint {
        color: #888;
        font-size: 13px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .rfid-info {
        border: 1px solid rgba(232,121,36,.20);
        background: rgba(232,121,36,.055);
        border-radius: 12px;
        padding: 17px;
    }

    .rfid-scan-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(232,121,36,.10);
        color: #e87924;
        border-radius: 13px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .rfid-page .alert {
        font-size: 13px;
    }

    .rfid-page .alert ul {
        line-height: 1.7;
    }

    .rfid-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #eeeeee;
        background: var(--bs-body-bg);
    }

    .rfid-form-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s ease;
    }

    .rfid-page .btn-cancel {
        color: #555;
        background: #fff;
        border: 1px solid #dedede;
    }

    .rfid-page .btn-cancel:hover {
        background: #f7f7f7;
        color: #333;
        border-color: #ccc;
    }

    .rfid-page .btn-submit {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .rfid-page .btn-submit:hover {
        color: #fff;
        background: #d96b18;
        border-color: #d96b18;
    }

    .rfid-scan-btn {
        min-height: 42px;
        padding: 0 18px;
        border-radius: 9px;
        border: 1px solid #e87924;
        background: #e87924;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
    }

    .rfid-scan-btn:hover {
        background: #d96b18;
        border-color: #d96b18;
        color: #fff;
    }

    .rfid-scan-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .rfid-scan-btn.stop {
        background: #dc3545;
        border-color: #dc3545;
    }

    .rfid-scan-btn.stop:hover {
        background: #bb2d3b;
        border-color: #bb2d3b;
    }

    .rfid-scanner-panel {
        border: 1px solid #eeeeee;
        border-radius: 13px;
        padding: 20px;
    }

    .rfid-scanner-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .rfid-scanner-status.disconnected {
        background: rgba(108,117,125,.10);
        color: #6c757d;
    }

    .rfid-scanner-status.connected {
        background: rgba(25,135,84,.10);
        color: #198754;
    }

    .rfid-scanner-status.scanning {
        background: rgba(232,121,36,.10);
        color: #e87924;
    }

    .rfid-scanner-status.error {
        background: rgba(220,53,69,.10);
        color: #dc3545;
    }

    .rfid-scanner-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .rfid-scanner-display {
        min-height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        padding: 20px;
        border: 1px dashed #dedede;
        border-radius: 12px;
        background: #fafafa;
        margin-top: 17px;
    }

    .rfid-scanner-display .scan-display-icon {
        font-size: 30px;
        color: #e87924;
        margin-bottom: 8px;
    }

    .rfid-scanner-display .scan-display-text {
        font-size: 13px;
        font-weight: 600;
        color: #555;
    }

    .rfid-scanner-display .scan-display-subtext {
        font-size: 12px;
        color: #888;
        margin-top: 5px;
    }

    .rfid-uid-display {
        font-size: 22px;
        font-weight: 750;
        letter-spacing: 2px;
        color: #198754;
        word-break: break-all;
    }

    .rfid-scanner-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 17px;
    }

    @media (max-width: 767px) {
        .rfid-hero {
            padding: 21px;
        }

        .rfid-card-body {
            padding: 18px;
        }

        .rfid-card-header {
            padding: 16px 18px;
        }

        .rfid-form-actions {
            padding: 16px 18px;
        }

        .rfid-form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }

        .rfid-scanner-controls > button {
            flex: 1;
        }
    }

    @media (max-width: 400px) {
        .rfid-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .rfid-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="rfid-page">

    {{-- PAGE HEADER --}}
    <div class="rfid-hero">

        <div class="d-flex align-items-center gap-3 position-relative" style="z-index:1;">

            <div class="rfid-hero-icon">
                <i class="bi bi-credit-card-2-front"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $editing ? 'Edit RFID Card' : 'Register RFID Card' }}
                </h3>

                <p class="rfid-hero-description">
                    {{ $editing
                        ? 'Update the student assignment or card status.'
                        : 'Automatically capture an RFID card using the ESP32 USB connection.' }}
                </p>
            </div>

        </div>

    </div>

    {{-- BREADCRUMB --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">

        <div class="rfid-breadcrumb">

            <a href="{{ route('rfid.index') }}" class="text-decoration-none">
                RFID Cards
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span class="fw-semibold text-body">
                {{ $editing ? 'Edit Registration' : 'New Registration' }}
            </span>

        </div>

        <span class="badge rounded-pill bg-light text-dark border px-3 py-2"
              style="font-size:12px;">

            <i class="bi bi-usb me-1" style="color:#e87924;"></i>
            USB RFID Scanner

        </span>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())

        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">

            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle me-2"></i>
                Please review the following errors.
            </div>

            <ul class="mb-0 ps-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    <form
        method="POST"
        action="{{ $editing
            ? route('rfid.update', $card)
            : route('rfid.store') }}"
        id="rfid-registration-form"
    >

        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- RFID REGISTRATION DETAILS --}}
        <div class="rfid-card">

            <div class="rfid-card-header">

                <div class="rfid-section-icon orange">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>

                <div>
                    <h6 class="rfid-card-title">
                        RFID Registration Details
                    </h6>

                    <p class="rfid-card-subtitle">
                        Select a student and automatically capture their RFID card.
                    </p>
                </div>

            </div>

            <div class="rfid-card-body">

                <div class="row g-4">

                    {{-- STUDENT --}}
                    <div class="col-12">

                        <label class="form-label">
                            Student <span class="text-danger">*</span>
                        </label>

                        <select
                            name="student_id"
                            id="rfid-student"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select student
                            </option>

                            @foreach($students as $student)

                                <option
                                    value="{{ $student->id }}"
                                    @selected((string) $selectedStudent === (string) $student->id)
                                >
                                    {{ $student->full_name }} — {{ $student->student_id }}
                                </option>

                            @endforeach

                        </select>

                        @error('student_id')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="rfid-hint">
                            Select the student before scanning their RFID card.
                        </div>

                    </div>

                    {{-- RFID UID: AUTOMATIC CAPTURE ONLY --}}
                    <div class="col-12">

                        <label class="form-label">
                            RFID Card UID <span class="text-danger">*</span>
                        </label>

                        <input
                            type="hidden"
                            name="uid"
                            id="rfid_uid"
                            value="{{ old('uid', $card->uid) }}"
                            required
                        >

                        <div class="rfid-scanner-panel">

                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">
                                        RFID Scanner Connection
                                    </div>

                                    <div class="rfid-hint mt-1">
                                        Connect the ESP32 through USB to capture the UID.
                                    </div>
                                </div>

                                <span id="rfid-connection-status"
                                      class="rfid-scanner-status disconnected">
                                    <span class="rfid-scanner-dot"></span>
                                    Disconnected
                                </span>

                            </div>

                            {{-- SCANNER DISPLAY --}}
                            <div class="rfid-scanner-display" id="rfid-scanner-display">

                                <i class="bi bi-credit-card scan-display-icon"
                                   id="rfid-display-icon"></i>

                                <div class="scan-display-text" id="rfid-display-text">
                                    Scanner not connected
                                </div>

                                <div class="scan-display-subtext" id="rfid-display-subtext">
                                    Connect the ESP32 to begin RFID registration.
                                </div>

                            </div>

                            {{-- SCANNER CONTROLS --}}
                            <div class="rfid-scanner-controls">

                                <button
                                    type="button"
                                    class="rfid-scan-btn"
                                    id="rfid-connect-btn"
                                >
                                    <i class="bi bi-usb me-1"></i>
                                    Connect ESP32
                                </button>

                                <button
                                    type="button"
                                    class="rfid-scan-btn"
                                    id="rfid-start-btn"
                                    disabled
                                >
                                    <i class="bi bi-broadcast me-1"></i>
                                    Start Scanning
                                </button>

                                <button
                                    type="button"
                                    class="rfid-scan-btn stop"
                                    id="rfid-stop-btn"
                                    disabled
                                >
                                    <i class="bi bi-stop-circle me-1"></i>
                                    Stop Scanning
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    id="rfid-disconnect-btn"
                                    style="min-height:42px;border-radius:9px;font-size:13px;"
                                    disabled
                                >
                                    <i class="bi bi-plug me-1"></i>
                                    Disconnect
                                </button>

                            </div>

                            {{-- CAPTURED UID --}}
                            <div class="mt-4">

                                <label class="form-label">
                                    Captured UID
                                </label>

                                <div class="border rounded-3 p-3 bg-light">

                                    <div id="rfid-captured-display"
                                         class="rfid-uid-display text-muted"
                                         style="font-size:16px;letter-spacing:1px;">
                                        Awaiting scan
                                    </div>

                                </div>

                            </div>

                        </div>

                        @error('uid')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="rfid-hint">
                            The UID is captured automatically. Manual UID entry is disabled.
                        </div>

                    </div>

                    {{-- STATUS --}}
                    @if($editing)

                        <div class="col-md-6">

                            <label class="form-label">
                                Card Status <span class="text-danger">*</span>
                            </label>

                            <select
                                name="status"
                                class="form-select"
                                required
                            >

                                <option
                                    value="active"
                                    @selected(old('status', $card->status) === 'active')
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    @selected(old('status', $card->status) === 'inactive')
                                >
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="rfid-hint">
                                Inactive cards must not be accepted for attendance verification.
                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- SCANNING GUIDE --}}
        <div class="rfid-card">

            <div class="rfid-card-header">

                <div class="rfid-section-icon green">
                    <i class="bi bi-broadcast"></i>
                </div>

                <div>
                    <h6 class="rfid-card-title">
                        RFID Scanning Instructions
                    </h6>

                    <p class="rfid-card-subtitle">
                        Follow these steps to register a student's RFID card.
                    </p>
                </div>

            </div>

            <div class="rfid-card-body">

                <div class="rfid-info">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rfid-scan-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>

                        <div>
                            <div class="fw-bold" style="font-size:13px;color:#e87924;">
                                Automatic RFID Registration
                            </div>

                            <div class="text-muted" style="font-size:13px;">
                                The card UID will automatically appear when the card is scanned.
                            </div>
                        </div>

                    </div>

                    <hr class="my-3" style="border-color:rgba(232,121,36,.25);">

                    <div style="font-size:13px;">

                        <div class="fw-semibold mb-3">
                            Registration Steps
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-1-circle-fill text-success me-2"></i>
                            Select the student.
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-2-circle-fill text-success me-2"></i>
                            Connect the ESP32 using USB.
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-3-circle-fill text-success me-2"></i>
                            Start scanning.
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-4-circle-fill text-success me-2"></i>
                            Tap the RFID card on the MFRC522.
                        </div>

                        <div class="mb-2">
                            <i class="bi bi-5-circle-fill text-success me-2"></i>
                            Wait for the UID to appear automatically.
                        </div>

                        <div>
                            <i class="bi bi-6-circle-fill text-success me-2"></i>
                            Register the card.
                        </div>

                    </div>

                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="rfid-form-actions">

                <a
                    href="{{ route('rfid.index') }}"
                    class="btn btn-cancel"
                >
                    <i class="bi bi-x-circle"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit" id="rfid-submit-btn">

                    <i class="bi bi-check-circle"></i>

                    {{ $editing ? 'Save Changes' : 'Register RFID Card' }}

                </button>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const connectButton = document.getElementById('rfid-connect-btn');
    const startButton = document.getElementById('rfid-start-btn');
    const stopButton = document.getElementById('rfid-stop-btn');
    const disconnectButton = document.getElementById('rfid-disconnect-btn');

    const statusElement = document.getElementById('rfid-connection-status');
    const displayElement = document.getElementById('rfid-scanner-display');
    const displayIcon = document.getElementById('rfid-display-icon');
    const displayText = document.getElementById('rfid-display-text');
    const displaySubtext = document.getElementById('rfid-display-subtext');

    const capturedDisplay = document.getElementById('rfid-captured-display');
    const uidInput = document.getElementById('rfid_uid');
    const studentSelect = document.getElementById('rfid-student');
    const registrationForm = document.getElementById('rfid-registration-form');

    let serialPort = null;
    let reader = null;
    let scanning = false;
    let connected = false;
    let readLoopRunning = false;
    let textBuffer = '';

    function setStatus(text, state) {
        statusElement.className = 'rfid-scanner-status ' + state;
        statusElement.innerHTML =
            '<span class="rfid-scanner-dot"></span>' + text;
    }

    function setDisplay(icon, text, subtext) {
        displayIcon.className = 'bi ' + icon + ' scan-display-icon';
        displayText.textContent = text;
        displaySubtext.textContent = subtext;
    }

    function updateButtons() {
        connectButton.disabled = connected;
        startButton.disabled = !connected || scanning;
        stopButton.disabled = !scanning;
        disconnectButton.disabled = !connected;
    }

    function normalizeUID(uid) {
        return uid
            .replace(/[^a-fA-F0-9]/g, '')
            .toUpperCase();
    }

    function isValidUID(uid) {
        // MFRC522 cards typically have 4, 7 or 10-byte UIDs.
        return [8, 14, 20].includes(uid.length);
    }

    function processLine(line) {

        line = line.trim();

        if (!line) return;

        // Expected firmware messages:
        // RFID_UID:04A1B2C3
        // UID:04A1B2C3
        // RFID:04A1B2C3
        // Or a raw hexadecimal UID on its own line.

        let extractedUID = null;

        const match = line.match(
            /^(?:RFID_UID|UID|RFID)\s*[:=]\s*([a-fA-F0-9:\-\s]+)$/i
        );

        if (match) {
            extractedUID = match[1];
        } else if (/^[a-fA-F0-9:\-\s]+$/.test(line)) {
            extractedUID = line;
        } else {
            // Ignore other serial messages.
            return;
        }

        const uid = normalizeUID(extractedUID);

        if (!isValidUID(uid)) {
            setDisplay(
                'bi-exclamation-circle',
                'Invalid RFID UID',
                'The received UID format is not recognized.'
            );

            setStatus('Invalid UID received', 'error');
            return;
        }

        if (!studentSelect.value) {
            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose the student before registering their RFID card.'
            );

            setStatus('Student not selected', 'error');
            return;
        }

        uidInput.value = uid;

        capturedDisplay.textContent = uid;
        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        setDisplay(
            'bi-check-circle-fill',
            'RFID card detected',
            'UID successfully captured: ' + uid
        );

        setStatus('Card captured', 'connected');

        // Stop scanning after one successful capture.
        scanning = false;

        updateButtons();
    }

    async function readSerialLoop() {

        if (!serialPort || !serialPort.readable || readLoopRunning) {
            return;
        }

        readLoopRunning = true;

        const decoder = new TextDecoder();

        try {
            reader = serialPort.readable.getReader();

            while (connected) {

                const { value, done } = await reader.read();

                if (done) break;

                if (value) {

                    textBuffer += decoder.decode(value, {
                        stream: true
                    });

                    let newlineIndex;

                    while ((newlineIndex = textBuffer.indexOf('\n')) !== -1) {

                        const line = textBuffer
                            .slice(0, newlineIndex)
                            .replace(/\r/g, '')
                            .trim();

                        textBuffer = textBuffer.slice(newlineIndex + 1);

                        if (scanning) {
                            processLine(line);
                        }
                    }
                }
            }

        } catch (error) {

            if (connected) {
                console.error('Serial read error:', error);

                setStatus('Serial error', 'error');

                setDisplay(
                    'bi-exclamation-triangle',
                    'Serial communication error',
                    error.message || 'Unable to read the ESP32.'
                );
            }

        } finally {

            if (reader) {
                try {
                    reader.releaseLock();
                } catch (error) {
                    console.warn(error);
                }

                reader = null;
            }

            readLoopRunning = false;
        }
    }

    async function connectESP32() {

        if (!('serial' in navigator)) {

            setStatus('Unsupported browser', 'error');

            setDisplay(
                'bi-exclamation-triangle',
                'Web Serial is unavailable',
                'Use Google Chrome or Microsoft Edge on your computer.'
            );

            return;
        }

        if (!studentSelect.value) {

            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose the student before connecting and scanning.'
            );

            setStatus('Student not selected', 'error');

            studentSelect.focus();

            return;
        }

        try {

            setDisplay(
                'bi-usb',
                'Select ESP32 serial port',
                'Choose the USB serial device in the browser dialog.'
            );

            serialPort = await navigator.serial.requestPort();

            await serialPort.open({
                baudRate: 115200
            });

            connected = true;
            scanning = false;
            textBuffer = '';

            setStatus('Connected', 'connected');

            setDisplay(
                'bi-usb',
                'ESP32 connected',
                'Click Start Scanning and tap the RFID card.'
            );

            updateButtons();

            readSerialLoop();

        } catch (error) {

            console.error(error);

            connected = false;

            setStatus('Disconnected', 'disconnected');

            setDisplay(
                'bi-exclamation-circle',
                'Connection failed',
                error.message || 'Unable to connect to the ESP32.'
            );

            updateButtons();
        }
    }

    function startScanning() {

        if (!connected) return;

        if (!studentSelect.value) {

            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before scanning.'
            );

            setStatus('Student not selected', 'error');

            studentSelect.focus();

            return;
        }

        uidInput.value = '';

        capturedDisplay.textContent = 'Awaiting scan';
        capturedDisplay.classList.remove('text-success');
        capturedDisplay.classList.add('text-muted');

        scanning = true;

        setStatus('Scanning', 'scanning');

        setDisplay(
            'bi-credit-card',
            'Ready to scan',
            'Tap the RFID card on the MFRC522 reader.'
        );

        updateButtons();
    }

    function stopScanning() {

        scanning = false;

        setStatus(
            connected ? 'Connected' : 'Disconnected',
            connected ? 'connected' : 'disconnected'
        );

        setDisplay(
            'bi-stop-circle',
            'Scanning stopped',
            'Click Start Scanning to scan another card.'
        );

        updateButtons();
    }

    async function disconnectESP32() {

        scanning = false;
        connected = false;

        try {

            if (reader) {
                await reader.cancel();
            }

        } catch (error) {
            console.warn(error);
        }

        try {

            if (serialPort && serialPort.readable) {
                // The read loop releases its reader lock.
            }

            if (serialPort) {
                await serialPort.close();
            }

        } catch (error) {

            console.warn('Serial close:', error);
        }

        serialPort = null;

        setStatus('Disconnected', 'disconnected');

        setDisplay(
            'bi-usb',
            'Scanner disconnected',
            'Connect the ESP32 again to continue.'
        );

        updateButtons();
    }

    connectButton.addEventListener('click', connectESP32);
    startButton.addEventListener('click', startScanning);
    stopButton.addEventListener('click', stopScanning);
    disconnectButton.addEventListener('click', disconnectESP32);

    studentSelect.addEventListener('change', function () {

        if (scanning) {
            stopScanning();
        }

        uidInput.value = '';

        capturedDisplay.textContent = 'Awaiting scan';
        capturedDisplay.classList.remove('text-success');
        capturedDisplay.classList.add('text-muted');

        setDisplay(
            connected ? 'bi-credit-card' : 'bi-usb',
            connected ? 'Ready to scan' : 'Scanner not connected',
            connected
                ? 'Click Start Scanning to capture the card.'
                : 'Connect the ESP32 to begin RFID registration.'
        );
    });

    registrationForm.addEventListener('submit', function (event) {

        if (!studentSelect.value) {

            event.preventDefault();

            alert('Please select a student.');

            studentSelect.focus();

            return;
        }

        if (!uidInput.value || !isValidUID(uidInput.value)) {

            event.preventDefault();

            alert('Please scan an RFID card before submitting.');

            return;
        }

        scanning = false;
    });

    updateButtons();

    @if($editing && $card->uid)
        capturedDisplay.textContent = @json($card->uid);
        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        setDisplay(
            'bi-credit-card',
            'Existing RFID UID',
            'Connect and scan another card to replace the existing UID.'
        );
    @endif

});
</script>
@endpush
