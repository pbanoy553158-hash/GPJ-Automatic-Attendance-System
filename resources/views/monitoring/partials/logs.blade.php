
@forelse ($logs as $log)

    @php
        $metadata = $log->metadata ?? [];

        $attendanceRecorded = (bool) (
            $metadata['attendance_recorded'] ?? false
        );

        $attendanceAction = $metadata['action'] ?? null;

        $studentName = $log->student
            ? trim(
                $log->student->first_name . ' ' .
                ($log->student->middle_name ? $log->student->middle_name . ' ' : '') .
                $log->student->last_name
            )
            : 'Unknown Student';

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
    @endphp

    <tr>

        {{-- Date and time --}}
        <td>
            @if ($log->event_at)
                <div class="fw-semibold text-dark">
                    {{ $log->event_at->format('M d, Y') }}
                </div>
                <div class="text-muted small">
                    {{ $log->event_at->format('h:i:s A') }}
                </div>
            @else
                <span class="text-muted">—</span>
            @endif
        </td>

        {{-- Student --}}
        <td>
            @if ($log->student)
                <div class="fw-semibold text-dark">
                    {{ $studentName }}
                </div>
                <div class="text-muted small">
                    {{ $log->student->student_id }}
                </div>
            @else
                <span class="text-muted">Unknown Student</span>
            @endif
        </td>

        {{-- Device --}}
        <td>
            @if ($log->device)
                <div class="fw-semibold">
                    {{ $log->device->name }}
                </div>
                <div class="text-muted small">
                    {{ $log->device->device_id }}
                </div>
            @else
                <span class="text-muted">Unknown Device</span>
            @endif
        </td>

        {{-- RFID --}}
        <td>
            <code>
                {{ $log->rfid_uid ?: '—' }}
            </code>
        </td>

        {{-- Fingerprint --}}
        <td>
            {{ $log->fingerprint_template_id ?? '—' }}
        </td>

        {{-- Identity result --}}
        <td>
            @if ($log->result === 'verified')
                <span class="monitoring-badge badge-verified">
                    <i class="bi bi-check-circle me-1"></i>
                    Verified
                </span>
            @else
                <span class="monitoring-badge badge-rejected">
                    <i class="bi bi-x-circle me-1"></i>
                    Rejected
                </span>
            @endif
        </td>

        {{-- Attendance outcome --}}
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

        {{-- Message --}}
        <td style="min-width: 200px; max-width: 300px;">
            <span class="text-muted">
                {{ $log->message ?: 'No message available.' }}
            </span>
        </td>

    </tr>

@empty

    <tr>
        <td colspan="8">
            <div class="monitoring-empty">
                <i class="bi bi-clipboard-data"></i>

                <h6>No Attendance Events Found</h6>

                <p>
                    No matching verification events are available.
                    Events will appear here when the attendance device sends data.
                </p>
            </div>
        </td>
    </tr>

@endforelse
