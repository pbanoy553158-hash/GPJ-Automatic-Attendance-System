
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit Fingerprint' : 'Register Fingerprint')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit Fingerprint' : 'Register Fingerprint')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    $selectedStudent = old(
        'student_id',
        $editing ? $fingerprint->student_id : request('student_id')
    );
@endphp

<style>
.fingerprint-page {
    max-width: 1100px;
    margin: 0 auto;
}

.fingerprint-card {
    background: var(--bs-body-bg);
    border: 1px solid #ececec;
    border-radius: 15px;
    margin-bottom: 22px;
    overflow: hidden;
}

.fingerprint-card-header {
    padding: 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 13px;
}

.fingerprint-card-body {
    padding: 24px;
}

.fingerprint-icon {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(232,121,36,.1);
    color: #e87924;
    font-size: 20px;
}

.fingerprint-card-title {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 4px;
}

.fingerprint-subtitle,
.fingerprint-hint {
    font-size: 13px;
    color: #888;
}

.fingerprint-page .form-label {
    font-size: 13px;
    font-weight: 650;
}

.fingerprint-page .form-control,
.fingerprint-page .form-select {
    min-height: 42px;
    border-radius: 9px;
    font-size: 13px;
}

.fingerprint-scanner-panel {
    border: 1px solid #eee;
    border-radius: 13px;
    padding: 20px;
}

.fingerprint-scanner-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.fingerprint-scanner-status.disconnected {
    background: #eee;
    color: #6c757d;
}

.fingerprint-scanner-status.connected {
    background: #e6f5ed;
    color: #198754;
}

.fingerprint-scanner-status.scanning {
    background: #fff0e4;
    color: #e87924;
}

.fingerprint-scanner-status.error {
    background: #fce8e8;
    color: #dc3545;
}

.fingerprint-scanner-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.fingerprint-scanner-display {
    min-height: 155px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 20px;
    border: 1px dashed #dedede;
    border-radius: 12px;
    background: #fafafa;
    margin-top: 17px;
}

.fingerprint-scanner-display i {
    font-size: 48px;
    color: #e87924;
    margin-bottom: 8px;
}

.scan-display-text {
    font-size: 15px;
    font-weight: 700;
    color: #555;
}

.scan-display-subtext {
    font-size: 12px;
    color: #888;
    margin-top: 5px;
}

.fingerprint-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.fingerprint-controls button {
    min-height: 42px;
    padding: 0 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.fingerprint-primary {
    background: #e87924;
    color: white;
    border: 1px solid #e87924;
}

.fingerprint-secondary {
    background: #6c757d;
    color: white;
    border: 1px solid #6c757d;
}

.fingerprint-controls button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.fingerprint-template {
    font-size: 21px;
    font-weight: 750;
    letter-spacing: 2px;
    color: #198754;
    word-break: break-all;
}

.fingerprint-actions {
    padding: 18px 22px;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.fingerprint-actions .btn {
    min-height: 42px;
    border-radius: 9px;
    padding: 0 20px;
    font-size: 13px;
    font-weight: 600;
}

.fingerprint-submit {
    background: #e87924;
    border-color: #e87924;
    color: white;
}

.fingerprint-submit:hover {
    background: #d96b18;
    color: white;
}

.fingerprint-submit:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.fingerprint-instructions {
    font-size: 13px;
    line-height: 1.8;
    color: #777;
}

@media(max-width: 600px) {
    .fingerprint-card-body {
        padding: 17px;
    }

    .fingerprint-controls button {
        flex: 1;
    }

    .fingerprint-actions {
        flex-direction: column-reverse;
    }
}
</style>

<div class="fingerprint-page">

    <div class="mb-4">
        <h3 class="fw-bold">
            {{ $editing ? 'Edit Fingerprint' : 'Register Fingerprint' }}
        </h3>

        <p class="text-muted small">
            Register a student's fingerprint using the ESP32 and AS608 biometric sensor.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $editing ? route('fingerprints.update', $fingerprint) : route('fingerprints.store') }}"
        id="fingerprint-registration-form"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        {{-- REGISTRATION DETAILS --}}
        <div class="fingerprint-card">

            <div class="fingerprint-card-header">
                <div class="fingerprint-icon">
                    <i class="bi bi-fingerprint"></i>
                </div>

                <div>
                    <div class="fingerprint-card-title">
                        Fingerprint Registration Details
                    </div>

                    <div class="fingerprint-subtitle">
                        Select a student and register their fingerprint.
                    </div>
                </div>
            </div>

            <div class="fingerprint-card-body">

                {{-- STUDENT --}}
                <div class="mb-4">
                    <label class="form-label">
                        Student <span class="text-danger">*</span>
                    </label>

                    <select
                        name="student_id"
                        id="fingerprint-student"
                        class="form-select"
                        required
                    >
                        <option value="">Select student</option>

                        @foreach($students as $student)
                            <option
                                value="{{ $student->id }}"
                                @selected((string)$selectedStudent === (string)$student->id)
                            >
                                {{ $student->full_name }} — {{ $student->student_id }}
                            </option>
                        @endforeach
                    </select>

                    <div class="fingerprint-hint mt-2">
                        Select the student whose fingerprint will be registered.
                    </div>
                </div>

                {{-- ESP32 DEVICE --}}
                <div class="mb-4">
                    <label class="form-label">
                        ESP32 Device <span class="text-danger">*</span>
                    </label>

                    <select
                        name="device_id"
                        id="fingerprint-device"
                        class="form-select"
                        required
                    >
                        <option value="">Select device</option>

                        @foreach($devices as $device)
                            <option
                                value="{{ $device->device_id }}"
                                @selected(
                                    old(
                                        'device_id',
                                        $editing ? $fingerprint->device_id : ''
                                    ) === $device->device_id
                                )
                            >
                                {{ $device->name }} ({{ $device->device_id }})
                            </option>
                        @endforeach
                    </select>

                    <div class="fingerprint-hint mt-2">
                        Select the ESP32 connected to the AS608 fingerprint sensor.
                    </div>
                </div>

                {{-- TEMPLATE ID --}}
                <div class="mb-4">
                    <label class="form-label">
                        AS608 Template Slot ID
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="number"
                        name="template_id"
                        id="fingerprint-template-id"
                        class="form-control"
                        min="1"
                        max="200"
                        step="1"
                        placeholder="Automatically assigned after enrollment"
                        value="{{ old('template_id', $editing ? $fingerprint->template_id : '') }}"
                        readonly
                        required
                    >

                    <div class="fingerprint-hint mt-2">
                        The ESP32 automatically assigns an available template slot after successful enrollment.
                    </div>
                </div>

                {{-- FINGERPRINT SCANNER --}}
                <div class="mb-2">

                    <label class="form-label">
                        Fingerprint Scanner
                    </label>

                    <div class="fingerprint-scanner-panel">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div>
                                <strong style="font-size:13px;">
                                    AS608 Scanner Connection
                                </strong>

                                <div class="fingerprint-hint">
                                    Connect the ESP32 through USB.
                                </div>
                            </div>

                            <span
                                class="fingerprint-scanner-status disconnected"
                                id="scanner-status"
                            >
                                <span class="fingerprint-scanner-dot"></span>
                                Disconnected
                            </span>

                        </div>

                        {{-- SCAN INDICATOR --}}
                        <div class="fingerprint-scanner-display">

                            <i class="bi bi-fingerprint" id="scanner-icon"></i>

                            <div
                                class="scan-display-text"
                                id="scanner-message"
                            >
                                Scanner not connected
                            </div>

                            <div
                                class="scan-display-subtext"
                                id="scanner-description"
                            >
                                Connect the ESP32 to begin fingerprint registration.
                            </div>

                            <div class="mt-3">
                                <span
                                    class="badge rounded-pill text-bg-secondary px-3 py-2"
                                    id="scanner-badge"
                                >
                                    Waiting for Connection
                                </span>
                            </div>

                        </div>

                        {{-- BUTTONS --}}
                        <div class="fingerprint-controls">

                            <button
                                type="button"
                                class="fingerprint-primary"
                                id="connect-esp32"
                            >
                                <i class="bi bi-usb"></i>
                                Connect ESP32
                            </button>

                            <button
                                type="button"
                                class="fingerprint-primary"
                                id="start-enrollment"
                                disabled
                            >
                                <i class="bi bi-fingerprint"></i>
                                Start Enrollment
                            </button>

                            <button
                                type="button"
                                class="fingerprint-secondary"
                                id="disconnect-esp32"
                                disabled
                            >
                                <i class="bi bi-plug"></i>
                                Disconnect
                            </button>

                        </div>

                        {{-- CAPTURED TEMPLATE --}}
                        <div class="mt-4">

                            <label class="form-label">
                                Captured Template ID
                            </label>

                            <div class="border rounded-3 p-3 bg-light">
                                <div
                                    class="fingerprint-template text-muted"
                                    id="captured-template"
                                    style="font-size:16px;"
                                >
                                    Awaiting enrollment
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="fingerprint-hint mt-2">
                        The same finger must be scanned twice to complete enrollment.
                    </div>

                </div>

            </div>
        </div>

        {{-- INSTRUCTIONS --}}
        <div class="fingerprint-card">

            <div class="fingerprint-card-header">

                <div class="fingerprint-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <div class="fingerprint-card-title">
                        Fingerprint Enrollment Instructions
                    </div>

                    <div class="fingerprint-subtitle">
                        Follow these steps to register a fingerprint.
                    </div>
                </div>

            </div>

            <div class="fingerprint-card-body">

                <ol class="fingerprint-instructions mb-0 ps-3">

                    <li class="mb-2">
                        Select the student who owns the fingerprint.
                    </li>

                    <li class="mb-2">
                        Select the ESP32 device connected to the AS608 sensor.
                    </li>

                    <li class="mb-2">
                        Connect the ESP32 to the computer using USB.
                    </li>

                    <li class="mb-2">
                        Click <strong>Connect ESP32</strong> and select the correct COM port.
                    </li>

                    <li class="mb-2">
                        Click <strong>Start Enrollment</strong>.
                    </li>

                    <li class="mb-2">
                        Place the student's finger on the AS608 sensor when prompted.
                    </li>

                    <li class="mb-2">
                        Remove the finger, then place the same finger again when prompted.
                    </li>

                    <li class="mb-2">
                        Wait for the successful enrollment message and automatically assigned template ID.
                    </li>

                    <li>
                        Click <strong>Register Fingerprint</strong> to save the record.
                    </li>

                </ol>

            </div>

            <div class="fingerprint-actions">

                <a
                    href="{{ route('fingerprints.index') }}"
                    class="btn btn-outline-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn fingerprint-submit"
                    id="save-fingerprint"
                    disabled
                >
                    <i class="bi bi-check-circle"></i>
                    {{ $editing ? 'Save Changes' : 'Register Fingerprint' }}
                </button>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ============================================
    // ELEMENTS
    // ============================================

    const connectButton = document.getElementById('connect-esp32');
    const startButton = document.getElementById('start-enrollment');
    const disconnectButton = document.getElementById('disconnect-esp32');

    const studentSelect = document.getElementById('fingerprint-student');
    const deviceSelect = document.getElementById('fingerprint-device');

    const templateInput = document.getElementById('fingerprint-template-id');
    const capturedTemplate = document.getElementById('captured-template');

    const scannerStatus = document.getElementById('scanner-status');
    const scannerMessage = document.getElementById('scanner-message');
    const scannerDescription = document.getElementById('scanner-description');
    const scannerBadge = document.getElementById('scanner-badge');
    const scannerIcon = document.getElementById('scanner-icon');

    const saveButton = document.getElementById('save-fingerprint');
    const registrationForm = document.getElementById('fingerprint-registration-form');

    // ============================================
    // SERIAL VARIABLES
    // ============================================

    let serialPort = null;
    let serialReader = null;
    let readerTask = null;

    let keepReading = false;
    let enrolling = false;
    let enrollmentComplete = {{ $editing ? 'true' : 'false' }};

    let serialBuffer = '';

    const isEditing = {{ $editing ? 'true' : 'false' }};

    // ============================================
    // SCANNER UI
    // ============================================

    function setScannerState(type, title, description, badgeText) {

        scannerStatus.className = 'fingerprint-scanner-status ' + type;

        const statusText = {
            connected: 'Connected',
            scanning: 'Enrolling',
            error: 'Error',
            disconnected: 'Disconnected'
        };

        scannerStatus.innerHTML =
            '<span class="fingerprint-scanner-dot"></span>' +
            (statusText[type] || 'Disconnected');

        scannerMessage.textContent = title;
        scannerDescription.textContent = description;
        scannerBadge.textContent = badgeText;

        scannerBadge.className =
            'badge rounded-pill px-3 py-2 ' +
            (
                type === 'connected' ? 'text-bg-success' :
                type === 'scanning' ? 'text-bg-warning' :
                type === 'error' ? 'text-bg-danger' :
                'text-bg-secondary'
            );

        scannerIcon.style.color =
            type === 'connected' ? '#198754' :
            type === 'scanning' ? '#e87924' :
            type === 'error' ? '#dc3545' : '#aaa';
    }

    // ============================================
    // BUTTON STATES
    // ============================================

    function updateButtons() {

        const connected = serialPort !== null;

        connectButton.disabled = connected;

        startButton.disabled =
            !connected ||
            enrolling ||
            enrollmentComplete;

        disconnectButton.disabled =
            !connected ||
            enrolling;
    }

    function updateSaveButton() {

        const id = Number(templateInput.value);

        const validTemplate =
            Number.isInteger(id) &&
            id >= 1 &&
            id <= 200;

        saveButton.disabled =
            !studentSelect.value ||
            !deviceSelect.value ||
            !validTemplate;
    }

    studentSelect.addEventListener('change', updateSaveButton);
    deviceSelect.addEventListener('change', updateSaveButton);

    // ============================================
    // SEND COMMAND TO ESP32
    // ============================================

    async function sendCommand(command) {

        if (!serialPort || !serialPort.writable) {
            throw new Error('ESP32 is not connected.');
        }

        const writer = serialPort.writable.getWriter();

        try {
            await writer.write(
                new TextEncoder().encode(command + '\n')
            );
        } finally {
            writer.releaseLock();
        }
    }

    // ============================================
    // PROCESS ESP32 OUTPUT
    // ============================================

    function processSerialLine(line) {

        line = line.trim();

        if (!line) return;

        console.log('ESP32:', line);

        if (!enrolling) return;

        // First scan
        if (
            line.includes('Place your finger') ||
            line.includes('Place finger')
        ) {
            setScannerState(
                'scanning',
                'Place Your Finger on the Scanner',
                'Keep your finger on the AS608 sensor until the first scan is complete.',
                'First Scan'
            );
            return;
        }

        // Remove finger
        if (line.includes('Remove your finger')) {
            setScannerState(
                'scanning',
                'Remove Your Finger',
                'Remove your finger from the sensor and wait for the next instruction.',
                'Remove Finger'
            );
            return;
        }

        // Second scan
        if (
            line.includes('Place the same finger') ||
            line.includes('same finger again')
        ) {
            setScannerState(
                'scanning',
                'Scan the Same Finger Again',
                'Place the same finger on the AS608 sensor for the second scan.',
                'Second Scan'
            );
            return;
        }

        // Template ID
        if (line.startsWith('TEMPLATE_ID:')) {

            const id = parseInt(
                line.substring('TEMPLATE_ID:'.length).trim(),
                10
            );

            if (Number.isInteger(id) && id >= 1 && id <= 200) {
                capturedTemplate.textContent = 'Slot #' + id;
                capturedTemplate.classList.remove('text-muted');
                capturedTemplate.classList.add('text-success');
            }

            return;
        }

        // Enrollment successful
        if (line.startsWith('ENROLL_OK:')) {

            const id = parseInt(
                line.substring('ENROLL_OK:'.length).trim(),
                10
            );

            if (!Number.isInteger(id) || id < 1 || id > 200) {
                return;
            }

            enrolling = false;
            enrollmentComplete = true;

            templateInput.value = id;

            capturedTemplate.textContent = 'Slot #' + id;
            capturedTemplate.classList.remove('text-muted');
            capturedTemplate.classList.add('text-success');

            setScannerState(
                'connected',
                'Fingerprint Registered Successfully!',
                'The fingerprint has been stored inside the AS608 sensor.',
                'Enrollment Successful'
            );

            updateButtons();
            updateSaveButton();

            return;
        }

        // Enrollment error
        if (line.startsWith('ENROLL_ERROR:')) {

            const reason = line.substring('ENROLL_ERROR:'.length).trim();

            enrolling = false;
            enrollmentComplete = false;

            templateInput.value = '';

            capturedTemplate.textContent = 'Enrollment Failed';
            capturedTemplate.classList.remove('text-success');
            capturedTemplate.classList.add('text-muted');

            setScannerState(
                'error',
                'Fingerprint Enrollment Failed',
                'Reason: ' + reason + '. Please try again.',
                'Scan Failed'
            );

            updateButtons();
            updateSaveButton();
        }
    }

    // ============================================
    // READ SERIAL OUTPUT
    // ============================================

    async function readSerial() {

        if (!serialPort || !serialPort.readable) {
            return;
        }

        keepReading = true;

        const decoder = new TextDecoder();

        try {

            serialReader = serialPort.readable.getReader();

            while (keepReading) {

                const { value, done } = await serialReader.read();

                if (done) break;

                if (value) {

                    serialBuffer += decoder.decode(value, {
                        stream: true
                    });

                    const lines = serialBuffer.split(/\r?\n/);

                    serialBuffer = lines.pop() || '';

                    lines.forEach(processSerialLine);
                }
            }

        } catch (error) {

            if (keepReading) {

                console.error('Serial reading error:', error);

                setScannerState(
                    'error',
                    'Serial Connection Error',
                    error.message,
                    'Connection Error'
                );
            }

        } finally {

            if (serialReader) {

                try {
                    serialReader.releaseLock();
                } catch (error) {
                    console.warn(error);
                }

                serialReader = null;
            }
        }
    }

    // ============================================
    // CONNECT ESP32
    // ============================================

    connectButton.addEventListener('click', async function () {

        if (!('serial' in navigator)) {

            alert(
                'Web Serial is not supported in this browser. ' +
                'Please use Google Chrome or Microsoft Edge on your computer.'
            );

            return;
        }

        if (!studentSelect.value) {
            alert('Please select a student first.');
            studentSelect.focus();
            return;
        }

        if (!deviceSelect.value) {
            alert('Please select an ESP32 device first.');
            deviceSelect.focus();
            return;
        }

        try {

            connectButton.disabled = true;

            setScannerState(
                'scanning',
                'Select Your ESP32 Port',
                'Choose the COM port connected to your ESP32.',
                'Connecting'
            );

            serialPort = await navigator.serial.requestPort();

            await serialPort.open({
                baudRate: 115200
            });

            // Start serial reading.
            readerTask = readSerial();

            // ESP32 may restart when serial opens.
            await new Promise(resolve => setTimeout(resolve, 2500));

            setScannerState(
                'connected',
                'ESP32 Connected Successfully',
                'Your ESP32 is connected. You can now start fingerprint enrollment.',
                'Ready to Enroll'
            );

            updateButtons();

        } catch (error) {

            console.error('ESP32 connection error:', error);

            serialPort = null;

            setScannerState(
                'error',
                'Connection Failed',
                error.message || 'Unable to connect to the ESP32.',
                'Connection Failed'
            );

            updateButtons();
        }
    });

    // ============================================
    // START ENROLLMENT
    // ============================================

    startButton.addEventListener('click', async function () {

        if (!serialPort) {
            alert('Please connect the ESP32 first.');
            return;
        }

        if (!studentSelect.value || !deviceSelect.value) {
            alert('Please select a student and ESP32 device first.');
            return;
        }

        if (enrolling) return;

        const confirmed = confirm(
            'Start fingerprint enrollment?\n\n' +
            'The student must scan the same finger twice.'
        );

        if (!confirmed) return;

        try {

            enrolling = true;
            enrollmentComplete = false;

            templateInput.value = '';

            capturedTemplate.textContent = 'Enrollment in progress...';
            capturedTemplate.classList.remove('text-success');
            capturedTemplate.classList.add('text-muted');

            setScannerState(
                'scanning',
                'Preparing Fingerprint Scanner',
                'Wait for the ESP32 to prepare the AS608 sensor.',
                'Starting Enrollment'
            );

            updateButtons();
            updateSaveButton();

            // This command matches the ESP32 firmware.
            await sendCommand('ENROLL');

            setScannerState(
                'scanning',
                'Place Your Finger on the Scanner',
                'Place the student’s finger on the AS608 sensor.',
                'Waiting for First Scan'
            );

        } catch (error) {

            console.error(error);

            enrolling = false;

            setScannerState(
                'error',
                'Unable to Start Enrollment',
                error.message,
                'Enrollment Error'
            );

            updateButtons();
        }
    });

    // ============================================
    // DISCONNECT ESP32
    // ============================================

    disconnectButton.addEventListener('click', async function () {

        if (enrolling) {

            alert(
                'Fingerprint enrollment is still running. ' +
                'Wait until it finishes before disconnecting.'
            );

            return;
        }

        await disconnectESP32();
    });

    async function disconnectESP32() {

        keepReading = false;

        try {

            if (serialReader) {
                await serialReader.cancel();
            }

            if (readerTask) {
                await readerTask;
            }

            if (serialPort) {
                await serialPort.close();
            }

        } catch (error) {
            console.warn('Disconnect error:', error);
        }

        serialPort = null;
        serialReader = null;
        readerTask = null;

        setScannerState(
            'disconnected',
            'Scanner Disconnected',
            'Connect the ESP32 again to perform fingerprint enrollment.',
            'Disconnected'
        );

        updateButtons();
    }

    // ============================================
    // HANDLE PHYSICAL DISCONNECTION
    // ============================================

    if ('serial' in navigator) {

        navigator.serial.addEventListener('disconnect', function (event) {

            if (serialPort && event.target === serialPort) {

                keepReading = false;
                serialPort = null;
                serialReader = null;
                readerTask = null;

                enrolling = false;

                setScannerState(
                    'error',
                    'ESP32 Disconnected',
                    'The USB connection was interrupted. Reconnect the ESP32.',
                    'Disconnected'
                );

                updateButtons();
            }
        });
    }

    // ============================================
    // FORM VALIDATION
    // ============================================

    registrationForm.addEventListener('submit', function (event) {

        const id = Number(templateInput.value);

        const validTemplate =
            Number.isInteger(id) &&
            id >= 1 &&
            id <= 200;

        if (
            !studentSelect.value ||
            !deviceSelect.value ||
            !validTemplate ||
            (!enrollmentComplete && !isEditing)
        ) {

            event.preventDefault();

            alert(
                'Please select a student and device, then successfully enroll a fingerprint before saving.'
            );
        }
    });

    // ============================================
    // INITIAL STATE
    // ============================================

    if (!('serial' in navigator)) {

        setScannerState(
            'error',
            'Web Serial Not Supported',
            'Use Google Chrome or Microsoft Edge on your computer.',
            'Unsupported Browser'
        );

    } else {

        setScannerState(
            'disconnected',
            'Scanner Not Connected',
            'Connect the ESP32 to begin fingerprint registration.',
            'Waiting for Connection'
        );
    }

    updateButtons();
    updateSaveButton();

});
</script>
@endpush
