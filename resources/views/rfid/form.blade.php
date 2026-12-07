
@extends('layouts.app')

@section('title', ($isEdit ?? false) ? 'Edit RFID Card' : 'Register RFID Card')
@section('page-heading', ($isEdit ?? false) ? 'Edit RFID Card' : 'Register RFID Card')

@section('content')

@php
    $editing = (bool) ($isEdit ?? false);

    $card = $card ?? new \App\Models\RfidCard();
    $students = $students ?? collect();

    $selectedStudent = old(
        'student_id',
        $card->student_id ?? request('student_id')
    );

    $currentUid = old('uid', $card->uid ?? '');
@endphp

<style>
.rfid-page {
    max-width: 1100px;
    margin: 0 auto;
}

.rfid-hero {
    position: relative;
    overflow: hidden;
    padding: 25px;
    margin-bottom: 22px;
    border-radius: 16px;
    color: #fff;
    background: linear-gradient(120deg, #292929, #414141);
}

.rfid-hero::after {
    content: '';
    position: absolute;
    width: 190px;
    height: 190px;
    right: -55px;
    top: -85px;
    border-radius: 50%;
    background: rgba(232,121,36,.16);
}

.rfid-hero-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 13px;
    background: rgba(232,121,36,.18);
    color: #ff9a4d;
    font-size: 22px;
}

.rfid-hero h3 {
    font-size: 20px;
}

.rfid-hero-description {
    margin: 0;
    color: #d0d0d0;
    font-size: 13px;
}

.rfid-breadcrumb {
    font-size: 13px;
    color: #888;
}

.rfid-breadcrumb a {
    color: #e87924;
}

.rfid-card {
    overflow: hidden;
    margin-bottom: 22px;
    border: 1px solid #ececec;
    border-radius: 15px;
    background: var(--bs-body-bg);
}

.rfid-card-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.rfid-section-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 19px;
}

.rfid-section-icon.orange {
    color: #e87924;
    background: rgba(232,121,36,.10);
}

.rfid-section-icon.green {
    color: #198754;
    background: rgba(25,135,84,.10);
}

.rfid-card-title {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 700;
}

.rfid-card-subtitle {
    margin: 0;
    color: #888;
    font-size: 13px;
}

.rfid-card-body {
    padding: 24px;
}

.rfid-page .form-label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 650;
    color: var(--bs-body-color);
}

.rfid-page .form-control,
.rfid-page .form-select {
    min-height: 42px;
    border: 1px solid #dedede;
    border-radius: 9px;
    font-size: 13px;
    box-shadow: none;
}

.rfid-page .form-control:focus,
.rfid-page .form-select:focus {
    border-color: #e87924;
    box-shadow: 0 0 0 3px rgba(232,121,36,.10);
}

.rfid-hint {
    margin-top: 7px;
    color: #888;
    font-size: 12px;
    line-height: 1.5;
}

.rfid-scanner-panel {
    padding: 20px;
    border: 1px solid #eee;
    border-radius: 13px;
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
    color: #6c757d;
    background: rgba(108,117,125,.10);
}

.rfid-scanner-status.connected {
    color: #198754;
    background: rgba(25,135,84,.10);
}

.rfid-scanner-status.scanning {
    color: #e87924;
    background: rgba(232,121,36,.10);
}

.rfid-scanner-status.error {
    color: #dc3545;
    background: rgba(220,53,69,.10);
}

.rfid-scanner-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.rfid-scanner-display {
    min-height: 110px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    margin-top: 17px;
    border: 1px dashed #dedede;
    border-radius: 12px;
    background: #fafafa;
    text-align: center;
}

.rfid-scanner-display .scan-display-icon {
    margin-bottom: 8px;
    color: #e87924;
    font-size: 30px;
}

.scan-display-text {
    color: #555;
    font-size: 13px;
    font-weight: 600;
}

.scan-display-subtext {
    margin-top: 5px;
    color: #888;
    font-size: 12px;
}

.rfid-scanner-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.rfid-scanner-controls button {
    min-height: 42px;
    padding: 0 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.rfid-scan-btn,
.rfid-submit {
    color: #fff;
    background: #e87924;
    border: 1px solid #e87924;
}

.rfid-scan-btn:hover,
.rfid-submit:hover {
    color: #fff;
    background: #d96b18;
    border-color: #d96b18;
}

.rfid-scan-btn.stop {
    color: #fff;
    background: #dc3545;
    border-color: #dc3545;
}

.rfid-scan-btn.stop:hover {
    background: #bb2d3b;
    border-color: #bb2d3b;
}

.rfid-scanner-controls button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.rfid-uid-display {
    color: #198754;
    font-size: 20px;
    font-weight: 750;
    letter-spacing: 2px;
    word-break: break-all;
}

.rfid-info {
    padding: 20px;
    border: 1px solid rgba(232,121,36,.20);
    border-radius: 12px;
    background: rgba(232,121,36,.055);
}

.rfid-scan-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 11px;
    color: #e87924;
    background: rgba(232,121,36,.12);
    font-size: 19px;
}

.rfid-form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 22px;
    border-top: 1px solid #eee;
}

.rfid-form-actions .btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 20px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.rfid-page .btn-cancel {
    color: #555;
    background: #fff;
    border: 1px solid #dedede;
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

@media (max-width: 767px) {
    .rfid-hero {
        padding: 20px;
    }

    .rfid-card-header {
        padding: 16px 18px;
    }

    .rfid-card-body {
        padding: 18px;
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
        action="{{ $editing ? route('rfid.update', $card) : route('rfid.store') }}"
        id="rfid-registration-form"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <div class="rfid-card">

            <div class="rfid-card-header">
                <div class="rfid-section-icon orange">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>

                <div>
                    <h6 class="rfid-card-title">RFID Registration Details</h6>
                    <p class="rfid-card-subtitle">
                        Select a student and automatically capture their RFID card.
                    </p>
                </div>
            </div>

            <div class="rfid-card-body">

                <div class="row g-4">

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
                            <option value="">Select student</option>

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
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <div class="rfid-hint">
                            Select the student before scanning their RFID card.
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            RFID Card UID <span class="text-danger">*</span>
                        </label>

                        <input
                            type="hidden"
                            name="uid"
                            id="rfid_uid"
                            value="{{ $currentUid }}"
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

                            <div class="rfid-scanner-controls">

                                <button type="button"
                                        class="rfid-scan-btn"
                                        id="rfid-connect-btn">
                                    <i class="bi bi-usb me-1"></i>
                                    Connect ESP32
                                </button>

                                <button type="button"
                                        class="rfid-scan-btn"
                                        id="rfid-start-btn"
                                        disabled>
                                    <i class="bi bi-broadcast me-1"></i>
                                    Start Scanning
                                </button>

                                <button type="button"
                                        class="rfid-scan-btn stop"
                                        id="rfid-stop-btn"
                                        disabled>
                                    <i class="bi bi-stop-circle me-1"></i>
                                    Stop Scanning
                                </button>

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="rfid-disconnect-btn"
                                        style="min-height:42px;border-radius:9px;font-size:13px;"
                                        disabled>
                                    <i class="bi bi-plug me-1"></i>
                                    Disconnect
                                </button>

                            </div>

                            <div class="mt-4">
                                <label class="form-label">Captured UID</label>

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
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <div class="rfid-hint">
                            The UID is captured automatically. Manual UID entry is disabled.
                        </div>
                    </div>

                    @if($editing)
                        <div class="col-md-6">
                            <label class="form-label">
                                Card Status <span class="text-danger">*</span>
                            </label>

                            <select name="status" class="form-select" required>
                                <option value="active"
                                    @selected(old('status', $card->status) === 'active')>
                                    Active
                                </option>

                                <option value="inactive"
                                    @selected(old('status', $card->status) === 'inactive')>
                                    Inactive
                                </option>
                            </select>

                            @error('status')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            <div class="rfid-hint">
                                Inactive cards must not be accepted for attendance verification.
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <div class="rfid-card">

            <div class="rfid-card-header">
                <div class="rfid-section-icon green">
                    <i class="bi bi-broadcast"></i>
                </div>

                <div>
                    <h6 class="rfid-card-title">RFID Scanning Instructions</h6>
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
                            <div class="fw-bold mb-1" style="font-size:13px;color:#e87924;">
                                Automatic RFID Registration
                            </div>

                            <div class="text-muted" style="font-size:13px;">
                                The card UID will automatically appear when the card is scanned.
                            </div>
                        </div>
                    </div>

                    <hr class="my-3" style="border-color:rgba(232,121,36,.25);">

                    <div style="font-size:13px;">
                        <div class="fw-semibold mb-3">Registration Steps</div>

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
                            Wait until the ESP32 is ready, then start scanning.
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

            <div class="rfid-form-actions">
                <a href="{{ route('rfid.index') }}" class="btn btn-cancel">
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
    const displayIcon = document.getElementById('rfid-display-icon');
    const displayText = document.getElementById('rfid-display-text');
    const displaySubtext = document.getElementById('rfid-display-subtext');

    const capturedDisplay = document.getElementById('rfid-captured-display');
    const uidInput = document.getElementById('rfid_uid');
    const studentSelect = document.getElementById('rfid-student');
    const registrationForm = document.getElementById('rfid-registration-form');

    let serialPort = null;
    let reader = null;

    let connected = false;
    let scannerReady = false;
    let scanning = false;
    let readLoopRunning = false;

    let textBuffer = '';

    let readyTimeout = null;
    let scanReadyTimeout = null;

    function setStatus(message, state) {
        statusElement.className = 'rfid-scanner-status ' + state;

        const dot = document.createElement('span');
        dot.className = 'rfid-scanner-dot';

        statusElement.replaceChildren(
            dot,
            document.createTextNode(message)
        );
    }

    function setDisplay(icon, title, subtitle) {
        displayIcon.className = 'bi ' + icon;
        displayText.textContent = title;
        displaySubtext.textContent = subtitle || '';
    }

    function updateButtons() {
        connectButton.disabled = connected;

        startButton.disabled =
            !connected || !scannerReady || scanning;

        stopButton.disabled =
            !connected || !scanning;

        disconnectButton.disabled = !connected;
    }

    function normalizeUID(uid) {
        return String(uid)
            .replace(/[^a-fA-F0-9]/g, '')
            .toUpperCase();
    }

    function isValidUID(uid) {
        return [8, 14, 20].includes(uid.length);
    }

    async function sendCommand(command) {
        if (!connected || !serialPort || !serialPort.writable) {
            throw new Error('ESP32 serial connection is not writable.');
        }

        const writer = serialPort.writable.getWriter();

        try {
            await writer.write(
                new TextEncoder().encode(command + '\n')
            );
        } finally {
            writer.releaseLock();
        }

        console.log('[ESP32 TX]', command);
    }

    function clearCapturedUID() {
        uidInput.value = '';

        capturedDisplay.textContent = 'Awaiting scan';
        capturedDisplay.classList.remove('text-success');
        capturedDisplay.classList.add('text-muted');
    }

    function captureUID(rawUID) {
        if (!scanning) {
            return;
        }

        const uid = normalizeUID(rawUID);

        if (!isValidUID(uid)) {
            setDisplay(
                'bi-exclamation-circle',
                'Invalid RFID UID',
                'The ESP32 returned an unrecognized UID format.'
            );

            setStatus('Invalid UID', 'error');
            return;
        }

        if (!studentSelect.value) {
            scanning = false;

            sendCommand('RFID_SCAN_STOP').catch(console.error);

            setStatus('Student not selected', 'error');

            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before registering the card.'
            );

            updateButtons();
            return;
        }

        uidInput.value = uid;

        capturedDisplay.textContent = uid;
        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        scanning = false;

        clearTimeout(scanReadyTimeout);

        setStatus('Card captured', 'connected');

        setDisplay(
            'bi-check-circle-fill',
            'RFID card detected',
            'UID successfully captured: ' + uid
        );

        updateButtons();

        sendCommand('RFID_SCAN_STOP').catch(function (error) {
            console.error('Unable to stop RFID registration mode:', error);
        });
    }

    function processLine(line) {
        line = String(line).trim();

        if (!line) {
            return;
        }

        console.log('[ESP32 RX]', line);

        // ESP32 startup and STATUS confirmation.
        if (
            line === 'SYSTEM_READY' ||
            line === 'SYSTEM READY' ||
            line === 'ESP32_STATUS'
        ) {
            scannerReady = true;

            clearTimeout(readyTimeout);

            setStatus('Connected and ready', 'connected');

            setDisplay(
                'bi-check-circle-fill',
                'ESP32 ready',
                'The scanner is ready. Click Start Scanning.'
            );

            updateButtons();
            return;
        }

        // RFID scanning mode confirmation.
        if (line === 'RFID_SCAN_READY') {
            clearTimeout(scanReadyTimeout);

            if (!scanning) {
                return;
            }

            setStatus('Scanning', 'scanning');

            setDisplay(
                'bi-credit-card',
                'Ready to scan',
                'RFID registration mode is active. Tap your card.'
            );

            updateButtons();
            return;
        }

        if (line === 'RFID_SCAN_STOPPED') {
            return;
        }

        // Ignore informational status lines.
        if (
            line.startsWith('WIFI:') ||
            line.startsWith('FINGERPRINT:') ||
            line.startsWith('SESSION:') ||
            line.startsWith('MODE:') ||
            line.startsWith('FINGERPRINT_CAPACITY:') ||
            line.startsWith('FINGERPRINT_COUNT:') ||
            line.startsWith('SESSION_STATUS_KNOWN:')
        ) {
            return;
        }

        // Accept the common RFID UID response formats.
        const match = line.match(
            /^(?:RFID_UID|UID|RFID)\s*[:=]\s*([a-fA-F0-9:\-\s]+)$/i
        );

        if (match && scanning) {
            captureUID(match[1]);
        }
    }

    async function readSerialLoop() {
        if (
            !serialPort ||
            !serialPort.readable ||
            readLoopRunning
        ) {
            return;
        }

        readLoopRunning = true;

        const decoder = new TextDecoder();

        try {
            reader = serialPort.readable.getReader();

            while (connected) {
                const result = await reader.read();

                if (result.done) {
                    break;
                }

                if (!result.value) {
                    continue;
                }

                textBuffer += decoder.decode(result.value, {
                    stream: true
                });

                let newlineIndex;

                while ((newlineIndex = textBuffer.indexOf('\n')) !== -1) {
                    const line = textBuffer
                        .slice(0, newlineIndex)
                        .replace(/\r/g, '')
                        .trim();

                    textBuffer = textBuffer.slice(newlineIndex + 1);

                    processLine(line);
                }
            }
        } catch (error) {
            if (connected) {
                console.error('Serial read error:', error);

                scannerReady = false;
                scanning = false;

                clearTimeout(readyTimeout);
                clearTimeout(scanReadyTimeout);

                setStatus('Serial error', 'error');

                setDisplay(
                    'bi-exclamation-triangle',
                    'Serial communication error',
                    error.message || 'Unable to read from the ESP32.'
                );

                updateButtons();
            }
        } finally {
            if (reader) {
                try {
                    reader.releaseLock();
                } catch (error) {
                    console.warn('Reader release:', error);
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
                'Web Serial unavailable',
                'Use Google Chrome or Microsoft Edge.'
            );

            return;
        }

        if (!studentSelect.value) {
            setStatus('Select a student first', 'error');

            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before connecting and scanning.'
            );

            studentSelect.focus();
            return;
        }

        try {
            connectButton.disabled = true;

            setDisplay(
                'bi-usb',
                'Select ESP32 serial port',
                'Choose your ESP32 USB serial device in the browser dialog.'
            );

            serialPort = await navigator.serial.requestPort();

            await serialPort.open({
                baudRate: 115200
            });

            connected = true;
            scannerReady = false;
            scanning = false;
            textBuffer = '';

            setStatus('Connected - initializing', 'scanning');

            setDisplay(
                'bi-hourglass-split',
                'Initializing ESP32',
                'Waiting for the ESP32 startup confirmation.'
            );

            updateButtons();

            // Start receiving serial data before sending STATUS.
            readSerialLoop();

            // USB serial opening may reset the ESP32.
            await new Promise(resolve => setTimeout(resolve, 1500));

            if (!connected) {
                return;
            }

            await sendCommand('STATUS');

            clearTimeout(readyTimeout);

            readyTimeout = setTimeout(function () {
                if (!scannerReady && connected) {
                    setStatus('Device not responding', 'error');

                    setDisplay(
                        'bi-exclamation-triangle',
                        'ESP32 did not respond',
                        'Check the firmware, USB cable, baud rate, and serial connection.'
                    );

                    updateButtons();
                }
            }, 15000);

        } catch (error) {
            console.error('ESP32 connection error:', error);

            clearTimeout(readyTimeout);

            connected = false;
            scannerReady = false;
            scanning = false;

            if (reader) {
                try {
                    await reader.cancel();
                } catch (cancelError) {
                    console.warn('Reader cancellation:', cancelError);
                }
            }

            if (serialPort) {
                try {
                    await serialPort.close();
                } catch (closeError) {
                    console.warn('Port close error:', closeError);
                }
            }

            serialPort = null;

            setStatus('Connection failed', 'error');

            setDisplay(
                'bi-exclamation-circle',
                'Unable to connect',
                error.message || 'Check the USB cable and COM port.'
            );

            updateButtons();
        }
    }

    async function startScanning() {
        if (!connected || !serialPort || !scannerReady || scanning) {
            return;
        }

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

        clearCapturedUID();

        scanning = true;

        setStatus('Starting scanner', 'scanning');

        setDisplay(
            'bi-hourglass-split',
            'Activating RFID scanner',
            'Waiting for the ESP32 to confirm RFID registration mode.'
        );

        updateButtons();

        try {
            await sendCommand('RFID_SCAN_START');

            clearTimeout(scanReadyTimeout);

            scanReadyTimeout = setTimeout(function () {
                if (scanning) {
                    scanning = false;

                    setStatus('Scanner timeout', 'error');

                    setDisplay(
                        'bi-exclamation-triangle',
                        'ESP32 did not confirm scanning',
                        'No RFID_SCAN_READY response was received. Check the ESP32 firmware.'
                    );

                    updateButtons();
                }
            }, 10000);

        } catch (error) {
            console.error('Unable to start RFID scanning:', error);

            clearTimeout(scanReadyTimeout);

            scanning = false;

            setStatus('Command failed', 'error');

            setDisplay(
                'bi-exclamation-triangle',
                'Unable to start scanner',
                error.message || 'Could not send RFID_SCAN_START.'
            );

            updateButtons();
        }
    }

    async function stopScanning() {
        if (!connected) {
            return;
        }

        scanning = false;

        clearTimeout(scanReadyTimeout);

        try {
            await sendCommand('RFID_SCAN_STOP');
        } catch (error) {
            console.error('Unable to stop scanner:', error);
        }

        setStatus('Connected and ready', 'connected');

        setDisplay(
            'bi-stop-circle',
            'Scanning stopped',
            'Click Start Scanning to scan another card.'
        );

        updateButtons();
    }

    async function disconnectESP32() {
        if (!connected && !serialPort) {
            return;
        }

        scanning = false;
        scannerReady = false;

        clearTimeout(readyTimeout);
        clearTimeout(scanReadyTimeout);

        const portToClose = serialPort;

        setStatus('Disconnecting', 'disconnected');

        updateButtons();

        if (connected && portToClose) {
            try {
                await sendCommand('RFID_SCAN_STOP');
            } catch (error) {
                console.warn('Could not send stop command:', error);
            }
        }

        connected = false;

        try {
            if (reader) {
                await reader.cancel();
            }
        } catch (error) {
            console.warn('Reader cancellation:', error);
        }

        // Allow the read loop to release its reader lock.
        for (let attempt = 0; attempt < 30 && readLoopRunning; attempt++) {
            await new Promise(resolve => setTimeout(resolve, 100));
        }

        try {
            if (portToClose) {
                await portToClose.close();
            }
        } catch (error) {
            console.warn('Serial port close:', error);
        }

        serialPort = null;
        reader = null;
        textBuffer = '';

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

        clearCapturedUID();

        setDisplay(
            connected
                ? (scannerReady ? 'bi-credit-card' : 'bi-hourglass-split')
                : 'bi-usb',
            connected
                ? (scannerReady ? 'Ready to scan' : 'ESP32 initializing')
                : 'Scanner not connected',
            connected
                ? 'Select a student and click Start Scanning.'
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

        const uid = normalizeUID(uidInput.value);

        if (!uid || !isValidUID(uid)) {
            event.preventDefault();
            alert('Please scan an RFID card before submitting.');
            return;
        }

        // Store the normalized UID before submitting.
        uidInput.value = uid;

        scanning = false;

        clearTimeout(readyTimeout);
        clearTimeout(scanReadyTimeout);

        // Do not delay form submission.
        if (connected) {
            sendCommand('RFID_SCAN_STOP').catch(function (error) {
                console.warn('Could not stop RFID scanner:', error);
            });
        }
    });

    // Initial page state.
    updateButtons();

    const existingUID = @json($currentUid);

    if (existingUID) {
        capturedDisplay.textContent = existingUID;

        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        setDisplay(
            'bi-credit-card',
            'Existing RFID UID',
            'Scan another card to replace the existing UID.'
        );
    }

});
</script>
@endpush
