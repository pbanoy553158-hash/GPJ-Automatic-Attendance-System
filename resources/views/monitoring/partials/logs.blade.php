
@forelse ($logs as $log)

    @php
        $metadata = is_array($log->metadata)
            ? $log->metadata
            : [];

        $metadataStudent = is_array($metadata['student'] ?? null)
            ? $metadata['student']
            : [];

        $attendanceRecorded = (bool) (
            $metadata['attendance_recorded'] ?? false
        );

        $attendanceAction = $metadata['action'] ?? null;

        $studentName = $log->student
            ? trim(
                $log->student->first_name . ' ' .
                ($log->student->middle_name
                    ? $log->student->middle_name . ' '
                    : '') .
                $log->student->last_name
            )
            : ($metadataStudent['name'] ?? 'Unknown Student');

        $studentId = $log->student?->student_id
            ?? ($metadataStudent['student_id'] ?? '—');

        $attendanceLabel = 'Not Recorded';

        if ($attendanceRecorded) {
            $attendanceLabel = match ($attendanceAction) {
                'time_in' => 'Time In Recorded',
                'time_out' => 'Time Out Recorded',
                default => 'Recorded',
            };
        } elseif ($attendanceAction === 'already_timed_in') {
            $attendanceLabel = 'Already Timed In';
        } elseif ($attendanceAction === 'already_completed') {
            $attendanceLabel = 'Already Completed';
        }

        $identityVerified = strtolower($log->result ?? '') === 'verified';
    @endphp

    <tr>
        {{-- EVENT DATE AND TIME --}}
        <td>
            @if ($log->event_at)
                <div class="fw-semibold text-dark">
                    {{ $log->event_at->format('M d, Y') }}
                </div>

                <div class="text-muted small">
                    {{ $log->event_at->format('h:i:s A') }}
                </div>
            @else
                —
            @endif
        </td>

        {{-- STUDENT --}}
        <td>
            <div class="fw-semibold text-dark">
                {{ $studentName }}
            </div>

            <div class="text-muted small">
                {{ $studentId }}
            </div>
        </td>

        {{-- DEVICE --}}
        <td>
            @if ($log->device)
                <div class="fw-semibold">
                    {{ $log->device->name }}
                </div>

                <div class="text-muted small">
                    {{ $log->device->device_id }}
                </div>
            @else
                Unknown Device
            @endif
        </td>

        {{-- RFID UID --}}
        <td>
            <code>{{ $log->rfid_uid ?: '—' }}</code>
        </td>

        {{-- FINGERPRINT TEMPLATE ID --}}
        <td>
            {{ $log->fingerprint_template_id ?? '—' }}
        </td>

        {{-- IDENTITY VERIFICATION --}}
        <td>
            @if ($identityVerified)
                <span class="monitoring-badge badge-verified">
                    <i class="bi bi-check-circle"></i>
                    Verified
                </span>
            @else
                <span class="monitoring-badge badge-rejected">
                    <i class="bi bi-x-circle"></i>
                    Rejected
                </span>
            @endif
        </td>

        {{-- ATTENDANCE RESULT --}}
        <td>
            @if ($attendanceRecorded)
                <span class="monitoring-badge badge-recorded">
                    {{ $attendanceLabel }}
                </span>
            @else
                <span class="monitoring-badge badge-not-recorded">
                    {{ $attendanceLabel }}
                </span>
            @endif
        </td>

        {{-- MESSAGE --}}
        <td style="min-width: 200px; max-width: 300px; white-space: normal;">
            <span class="text-muted">
                {{ $log->message ?: 'No message available.' }}
            </span>
        </td>
    </tr>

@empty

    <tr>
        <td colspan="8">
            <div class="management-empty">
                <i class="bi bi-clipboard-data"></i>

                <h6 class="fw-bold mt-2">
                    No Verification Events Found
                </h6>

                <p class="text-muted mb-0">
                    Verification events will appear here when the attendance
                    device sends data to Laravel.
                </p>
            </div>
        </td>
    </tr>

@endforelse
