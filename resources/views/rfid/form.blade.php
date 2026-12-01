
@extends('layouts.app')

@section('title', isset($isEdit) && $isEdit ? 'Edit RFID Card' : 'Register RFID Card')
@section('page-heading', isset($isEdit) && $isEdit ? 'Edit RFID Card' : 'Register RFID Card')

@section('content')

@php
    $editing = isset($isEdit) && $isEdit;

    $selectedStudent = old(
        'student_id',
        $editing ? $card->student_id : request('student_id')
    );
@endphp

<style>
.rfid-page {
    max-width: 1100px;
    margin: 0 auto;
}

.rfid-card {
    background: var(--bs-body-bg);
    border: 1px solid #ececec;
    border-radius: 15px;
    margin-bottom: 22px;
    overflow: hidden;
}

.rfid-card-header {
    padding: 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 13px;
}

.rfid-card-body {
    padding: 24px;
}

.rfid-icon {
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

.rfid-card-title {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 4px;
}

.rfid-subtitle, .rfid-hint {
    font-size: 13px;
    color: #888;
}

.rfid-page .form-label {
    font-size: 13px;
    font-weight: 650;
}

.rfid-page .form-control,
.rfid-page .form-select {
    min-height: 42px;
    border-radius: 9px;
    font-size: 13px;
}

.rfid-scanner-panel {
    border: 1px solid #eee;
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
    background: #eee;
    color: #6c757d;
}

.rfid-scanner-status.connected {
    background: #e6f5ed;
    color: #198754;
}

.rfid-scanner-status.scanning {
    background: #fff0e4;
    color: #e87924;
}

.rfid-scanner-status.error {
    background: #fce8e8;
    color: #dc3545;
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
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 20px;
    border: 1px dashed #dedede;
    border-radius: 12px;
    background: #fafafa;
    margin-top: 17px;
}

.rfid-scanner-display i {
    font-size: 30px;
    color: #e87924;
    margin-bottom: 8px;
}

.scan-display-text {
    font-size: 13px;
    font-weight: 600;
    color: #555;
}

.scan-display-subtext {
    font-size: 12px;
    color: #888;
    margin-top: 5px;
}

.rfid-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.rfid-controls button {
    min-height: 42px;
    padding: 0 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.rfid-primary {
    background: #e87924;
    color: white;
    border: 1px solid #e87924;
}

.rfid-danger {
    background: #dc3545;
    color: white;
    border: 1px solid #dc3545;
}

.rfid-controls button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.rfid-uid {
    font-size: 21px;
    font-weight: 750;
    letter-spacing: 2px;
    color: #198754;
    word-break: break-all;
}

.rfid-actions {
    padding: 18px 22px;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.rfid-actions .btn {
    min-height: 42px;
    border-radius: 9px;
    padding: 0 20px;
    font-size: 13px;
    font-weight: 600;
}

.rfid-submit {
    background: #e87924;
    border-color: #e87924;
    color: white;
}

.rfid-submit:hover {
    background: #d96b18;
    color: white;
}

@media(max-width: 600px) {
    .rfid-card-body {
        padding: 17px;
    }

    .rfid-controls button {
        flex: 1;
    }

    .rfid-actions {
        flex-direction: column-reverse;
    }
}
</style>

<div class="rfid-page">

    <div class="mb-4">
        <h3 class="fw-bold">
            {{ $editing ? 'Edit RFID Card' : 'Register RFID Card' }}
        </h3>

        <p class="text-muted small">
            Automatically capture a student's RFID card using the ESP32 USB connection.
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
        action="{{ $editing ? route('rfid.update', $card) : route('rfid.store') }}"
        id="rfid-registration-form"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <div class="rfid-card">

            <div class="rfid-card-header">
                <div class="rfid-icon">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>

                <div>
                    <div class="rfid-card-title">RFID Registration Details</div>
                    <div class="rfid-subtitle">
                        Select a student and capture their RFID card.
                    </div>
                </div>
            </div>

            <div class="rfid-card-body">

                <div class="mb-4">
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
                                @selected((string)$selectedStudent === (string)$student->id)
                            >
                                {{ $student->full_name }} — {{ $student->student_id }}
                            </option>
                        @endforeach
                    </select>

                    <div class="rfid-hint mt-2">
                        Select the student before scanning their RFID card.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        RFID Card UID <span class="text-danger">*</span>
                    </label>

                    <input
                        type="hidden"
                        name="uid"
                        id="rfid_uid"
                        value="{{ old('uid', $editing ? $card->uid : '') }}"
                        required
                    >

                    <div class="rfid-scanner-panel">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <strong style="font-size:13px;">
                                    RFID Scanner Connection
                                </strong>

                                <div class="rfid-hint">
                                    Connect the ESP32 through USB.
                                </div>
                            </div>

                            <span
                                id="rfid-connection-status"
                                class="rfid-scanner-status disconnected"
                            >
                                <span class="rfid-scanner-dot"></span>
                                Disconnected
                            </span>
                        </div>

                        <div class="rfid-scanner-display">
                            <i class="bi bi-credit-card" id="rfid-display-icon"></i>

                            <div class="scan-display-text" id="rfid-display-text">
                                Scanner not connected
                            </div>

                            <div class="scan-display-subtext" id="rfid-display-subtext">
                                Connect the ESP32 to begin.
                            </div>
                        </div>

                        <div class="rfid-controls">

                            <button
                                type="button"
                                class="rfid-primary"
                                id="rfid-connect-btn"
                            >
                                <i class="bi bi-usb"></i>
                                Connect ESP32
                            </button>

                            <button
                                type="button"
                                class="rfid-primary"
                                id="rfid-start-btn"
                                disabled
                            >
                                <i class="bi bi-broadcast"></i>
                                Start Scanning
                            </button>

                            <button
                                type="button"
                                class="rfid-danger"
                                id="rfid-stop-btn"
                                disabled
                            >
                                <i class="bi bi-stop-circle"></i>
                                Stop Scanning
                            </button>

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                id="rfid-disconnect-btn"
                                disabled
                            >
                                <i class="bi bi-plug"></i>
                                Disconnect
                            </button>

                        </div>

                        <div class="mt-4">
                            <label class="form-label">Captured UID</label>

                            <div class="border rounded-3 p-3 bg-light">
                                <div
                                    id="rfid-captured-display"
                                    class="rfid-uid text-muted"
                                    style="font-size:16px;"
                                >
                                    Awaiting scan
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="rfid-hint mt-2">
                        The UID is captured automatically. Manual entry is disabled.
                    </div>
                </div>

                @if($editing)
                    <div class="mb-3">
                        <label class="form-label">Card Status</label>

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
                    </div>
                @endif

            </div>
        </div>

        <div class="rfid-card">

            <div class="rfid-card-header">
                <div class="rfid-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <div class="rfid-card-title">RFID Scanning Instructions</div>
                    <div class="rfid-subtitle">
                        Follow these steps to register the card.
                    </div>
                </div>
            </div>

            <div class="rfid-card-body">
                <ol class="small text-muted mb-0">
                    <li class="mb-2">Select the student.</li>
                    <li class="mb-2">Connect the ESP32 using USB.</li>
                    <li class="mb-2">Select USB Serial (COM5) in the browser popup.</li>
                    <li class="mb-2">Click Start Scanning.</li>
                    <li class="mb-2">Tap the RFID card on the MFRC522 reader.</li>
                    <li class="mb-2">Wait for the UID to appear.</li>
                    <li>Click Register RFID Card.</li>
                </ol>
            </div>

            <div class="rfid-actions">
                <a href="{{ route('rfid.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn rfid-submit"
                    id="rfid-submit-btn"
                >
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
    let scanning = false;
    let textBuffer = '';
    let readTask = null;

    function setStatus(message, state) {
        statusElement.className = 'rfid-scanner-status ' + state;
        statusElement.innerHTML =
            '<span class="rfid-scanner-dot"></span>' + message;
    }

    function setDisplay(icon, title, subtitle) {
        displayIcon.className = 'bi ' + icon;
        displayText.textContent = title;
        displaySubtext.textContent = subtitle;
    }

    function updateButtons() {
        connectButton.disabled = connected;
        startButton.disabled = !connected || scanning;
        stopButton.disabled = !connected || !scanning;
        disconnectButton.disabled = !connected;
    }

    function normalizeUID(value) {
        return value.replace(/[^a-fA-F0-9]/g, '').toUpperCase();
    }

    function isValidUID(uid) {
        return [8, 14, 20].includes(uid.length);
    }

    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    async function sendCommand(command) {
        if (!connected || !serialPort || !serialPort.writable) {
            throw new Error('ESP32 is not connected.');
        }

        const writer = serialPort.writable.getWriter();

        try {
            await writer.write(
                new TextEncoder().encode(command + '\n')
            );

            console.log('Command sent:', command);
        } finally {
            writer.releaseLock();
        }
    }

    function clearUID() {
        uidInput.value = '';
        capturedDisplay.textContent = 'Awaiting scan';
        capturedDisplay.classList.remove('text-success');
        capturedDisplay.classList.add('text-muted');
    }

    function processLine(line) {
        line = line.trim();

        if (!line || !scanning) return;

        console.log('ESP32:', line);

        // Supported examples:
        // RFID_UID:04A1B2C3
        // UID:04A1B2C3
        // RFID:04A1B2C3

        const match = line.match(
            /^(?:RFID_UID|UID|RFID)\s*[:=]\s*([a-fA-F0-9:\-\s]+)$/i
        );

        if (!match) return;

        const uid = normalizeUID(match[1]);

        if (!isValidUID(uid)) return;

        if (!studentSelect.value) {
            scanning = false;
            sendCommand('RFID_SCAN_STOP').catch(console.error);

            setStatus('Student not selected', 'error');
            setDisplay(
                'bi-person-x',
                'Select a student first',
                'Choose a student before scanning.'
            );

            updateButtons();
            return;
        }

        uidInput.value = uid;

        capturedDisplay.textContent = uid;
        capturedDisplay.classList.remove('text-muted');
        capturedDisplay.classList.add('text-success');

        scanning = false;

        sendCommand('RFID_SCAN_STOP').catch(console.error);

        setStatus('Card captured', 'connected');

        setDisplay(
            'bi-check-circle-fill',
            'RFID card detected',
            'UID successfully captured: ' + uid
        );

        updateButtons();
    }

    async function readSerialLoop() {
        if (!serialPort || !serialPort.readable) return;

        const decoder = new TextDecoder();

        try {
            reader = serialPort.readable.getReader();

            while (connected) {
                const result = await reader.read();

                if (result.done) break;

                if (result.value) {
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
            }
        } catch (error) {
            if (connected) {
                console.error('Serial read error:', error);

                setStatus('Serial error', 'error');

                setDisplay(
                    'bi-exclamation-triangle',
                    'Serial communication error',
                    error.message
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
                'Select a student',
                'Choose a student before connecting.'
            );

            studentSelect.focus();
            return;
        }

        try {
            connectButton.disabled = true;

            setDisplay(
                'bi-usb',
                'Select ESP32 serial port',
                'Choose USB Serial (COM5) in the browser popup.'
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
                'Waiting for the board to initialize...'
            );

            updateButtons();

            // Start listening immediately.
            readTask = readSerialLoop();

            // Opening the serial port can reset the ESP32.
            await delay(2000);

            if (connected) {
                setDisplay(
                    'bi-check-circle',
                    'ESP32 ready',
                    'Click Start Scanning to capture an RFID card.'
                );
            }

        } catch (error) {
            console.error(error);

            connected = false;

            setStatus('Connection failed', 'error');

            setDisplay(
                'bi-exclamation-circle',
                'Unable to connect',
                error.message || 'Check the USB cable and COM port.'
            );

            if (serialPort) {
                try {
                    await serialPort.close();
                } catch (closeError) {
                    console.warn(closeError);
                }
            }

            serialPort = null;
            updateButtons();
        }
    }

    async function startScanning() {
        if (!connected) return;

        if (!studentSelect.value) {
            alert('Please select a student first.');
            studentSelect.focus();
            return;
        }

        try {
            clearUID();

            setDisplay(
                'bi-hourglass-split',
                'Starting scanner...',
                'Sending scan command to the ESP32.'
            );

            // This command must exist in your ESP32 firmware.
            await sendCommand('RFID_SCAN_START');

            scanning = true;

            setStatus('Scanning', 'scanning');

            setDisplay(
                'bi-credit-card',
                'Ready to scan',
                'Tap your RFID card on the MFRC522 reader.'
            );

            updateButtons();

        } catch (error) {
            console.error(error);

            scanning = false;

            setStatus('Command failed', 'error');

            setDisplay(
                'bi-exclamation-triangle',
                'Could not start scanning',
                error.message
            );

            updateButtons();
        }
    }

    async function stopScanning() {
        if (!connected) return;

        scanning = false;

        try {
            await sendCommand('RFID_SCAN_STOP');
        } catch (error) {
            console.warn(error);
        }

        setStatus('Connected', 'connected');

        setDisplay(
            'bi-stop-circle',
            'Scanning stopped',
            'Click Start Scanning to scan another card.'
        );

        updateButtons();
    }

    async function disconnectESP32() {
        scanning = false;

        if (connected) {
            try {
                await sendCommand('RFID_SCAN_STOP');
            } catch (error) {
                console.warn(error);
            }
        }

        connected = false;

        if (reader) {
            try {
                await reader.cancel();
            } catch (error) {
                console.warn(error);
            }
        }

        if (readTask) {
            try {
                await readTask;
            } catch (error) {
                console.warn(error);
            }
        }

        if (serialPort) {
            try {
                await serialPort.close();
            } catch (error) {
                console.warn(error);
            }
        }

        serialPort = null;
        reader = null;
        readTask = null;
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

        clearUID();

        setDisplay(
            connected ? 'bi-credit-card' : 'bi-usb',
            connected ? 'Ready to scan' : 'Scanner not connected',
            connected
                ? 'Click Start Scanning to capture a card.'
                : 'Connect the ESP32 to begin.'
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
            'Scan another card to replace the existing UID.'
        );
    @endif

});
</script>
@endpush
