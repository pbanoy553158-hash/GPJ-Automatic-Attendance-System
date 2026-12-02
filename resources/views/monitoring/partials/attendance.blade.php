
@forelse ($attendances as $attendance)

    @php
        $student = $attendance->student;

        $studentName = $student
            ? trim(
                $student->first_name . ' ' .
                ($student->middle_name
                    ? $student->middle_name . ' '
                    : '') .
                $student->last_name
            )
            : 'Unknown Student';

        $duration = $attendance->duration_minutes;

        $durationText = $duration !== null
            ? floor($duration / 60) . ' hr ' . ($duration % 60) . ' min'
            : '—';

        $status = strtolower($attendance->status ?? 'unknown');

        $statusClass = match ($status) {
            'present' => 'badge-present',
            'late' => 'badge-late',
            'absent' => 'badge-absent',
            default => 'badge-neutral',
        };

        $method = str_replace(
            '_',
            ' + ',
            $attendance->verification_method ?? '—'
        );
    @endphp

    <tr>
        {{-- STUDENT --}}
        <td>
            <div class="fw-semibold text-dark">
                {{ $studentName }}
            </div>
        </td>

        {{-- STUDENT ID --}}
        <td>
            {{ $student?->student_id ?? '—' }}
        </td>

        {{-- COURSE / YEAR / SECTION --}}
        <td>
            @if ($student)
                <div>{{ $student->course ?: '—' }}</div>

                <div class="text-muted small">
                    {{ $student->year_level ?: '—' }}
                    / {{ $student->section ?: '—' }}
                </div>
            @else
                —
            @endif
        </td>

        {{-- SCHEDULE --}}
        <td>
            {{ $attendance->schedule?->name ?? 'No Schedule' }}
        </td>

        {{-- DATE --}}
        <td>
            {{ $attendance->attendance_date
                ? $attendance->attendance_date->format('M d, Y')
                : '—' }}
        </td>

        {{-- TIME IN --}}
        <td>
            @if ($attendance->time_in)
                <span class="fw-semibold text-success">
                    {{ $attendance->time_in->format('h:i:s A') }}
                </span>
            @else
                —
            @endif
        </td>

        {{-- TIME OUT --}}
        <td>
            @if ($attendance->time_out)
                <span class="fw-semibold text-primary">
                    {{ $attendance->time_out->format('h:i:s A') }}
                </span>
            @else
                <span class="text-muted">Still inside</span>
            @endif
        </td>

        {{-- DURATION --}}
        <td>
            {{ $durationText }}
        </td>

        {{-- STATUS --}}
        <td>
            <span class="monitoring-badge {{ $statusClass }}">
                {{ ucfirst($status) }}
            </span>
        </td>

        {{-- VERIFICATION METHOD --}}
        <td>
            <span class="monitoring-badge badge-neutral">
                {{ $method }}
            </span>
        </td>

        {{-- DEVICE --}}
        <td>
            {{ $attendance->device?->name ?? '—' }}
        </td>
    </tr>

@empty

    <tr>
        <td colspan="11">
            <div class="management-empty">
                <i class="bi bi-calendar-x"></i>

                <h6 class="fw-bold mt-2">
                    No Classroom Attendance Records
                </h6>

                <p class="text-muted mb-0">
                    No official attendance records were found for the selected date.
                    Records will appear here after successful attendance processing.
                </p>
            </div>
        </td>
    </tr>

@endforelse
