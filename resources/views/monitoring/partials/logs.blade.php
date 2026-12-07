
@php
    $scheduleGroups = $scheduleGroups ?? collect();

    $getValue = function ($item, $key, $default = null) {
        if (is_array($item)) {
            return $item[$key] ?? $default;
        }

        if (is_object($item)) {
            return data_get($item, $key, $default);
        }

        return $default;
    };

    /*
    |--------------------------------------------------------------------------
    | REMOVE INACTIVE SCHEDULES
    |--------------------------------------------------------------------------
    */
    $scheduleGroups = collect($scheduleGroups)
        ->filter(function ($group) use ($getValue) {
            $schedule = $getValue($group, 'schedule', []);

            $isActive = $getValue($schedule, 'is_active', false);

            return in_array($isActive, [true, 1, '1'], true);
        })
        ->values();

    $normalizeStatus = function ($status) {
        return strtolower(str_replace(
            ['_', '-'],
            ' ',
            trim((string) $status)
        ));
    };

    $getStudentName = function ($student) use ($getValue) {
        $name = $getValue($student, 'full_name')
            ?: $getValue($student, 'name');

        if ($name) {
            return $name;
        }

        return trim(implode(' ', array_filter([
            $getValue($student, 'first_name'),
            $getValue($student, 'middle_name'),
            $getValue($student, 'last_name'),
            $getValue($student, 'suffix'),
        ]))) ?: 'Unknown Student';
    };

    $getPhotoUrl = function ($student) use ($getValue) {
        $photo = $getValue($student, 'profile_photo_url')
            ?: $getValue($student, 'photo_url')
            ?: $getValue($student, 'avatar_url')
            ?: $getValue($student, 'profile_picture_url')
            ?: $getValue($student, 'profile_photo')
            ?: $getValue($student, 'profile_picture')
            ?: $getValue($student, 'profile_image')
            ?: $getValue($student, 'photo_path')
            ?: $getValue($student, 'photo')
            ?: $getValue($student, 'avatar');

        if (!$photo || !is_string($photo)) {
            return null;
        }

        $photo = trim($photo);

        if (preg_match('/^(https?:\/\/|data:image\/)/i', $photo)) {
            return $photo;
        }

        if (str_starts_with($photo, '/')) {
            return $photo;
        }

        $photo = preg_replace(
            '#^(public/|storage/)#',
            '',
            ltrim($photo, '/')
        );

        return asset('storage/' . $photo);
    };

    $getStatusClass = function ($status) use ($normalizeStatus) {
        return match ($normalizeStatus($status)) {
            'present' => 'attendance-status-present',
            'late' => 'attendance-status-late',
            'absent' => 'attendance-status-absent',
            'excused' => 'attendance-status-excused',
            default => 'attendance-status-pending',
        };
    };

    $getStatusIcon = function ($status) use ($normalizeStatus) {
        return match ($normalizeStatus($status)) {
            'present' => 'bi-check-circle-fill',
            'late' => 'bi-clock-fill',
            'absent' => 'bi-x-circle-fill',
            'excused' => 'bi-file-earmark-check-fill',
            default => 'bi-hourglass-split',
        };
    };

    $getStatusLabel = function ($status) use ($normalizeStatus) {
        return match ($normalizeStatus($status)) {
            '', 'not scanned', 'not yet scanned' => 'Not Yet Scanned',
            'present' => 'Present',
            'late' => 'Late',
            'absent' => 'Absent',
            'excused' => 'Excused',
            default => ucfirst((string) $status),
        };
    };

    $getStudents = function ($group) use ($getValue) {
        $students = $getValue($group, 'students', []);

        return $students instanceof \Illuminate\Support\Collection
            ? $students
            : collect($students);
    };

    $formatTime = function ($time) {
        if (!$time) {
            return '—';
        }

        try {
            return \Carbon\Carbon::parse($time)->format('h:i A');
        } catch (\Throwable $e) {
            return (string) $time;
        }
    };
@endphp

<style>
    .attendance-roster {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .attendance-class-card {
        background: var(--bs-body-bg);
        border: 1px solid #ececec;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0,0,0,.025);
    }

    .attendance-class-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        background: #fff;
    }

    .attendance-class-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .attendance-class-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: rgba(232,121,36,.10);
        color: #e87924;
        font-size: 18px;
    }

    .attendance-class-title {
        font-size: 14px;
        font-weight: 750;
        color: #273449;
        margin: 1px 0 5px;
    }

    .attendance-class-subtitle {
        color: #858585;
        font-size: 12px;
        margin: 0;
        line-height: 1.6;
    }

    .attendance-class-time {
        color: #666;
        font-size: 11px;
        margin-top: 5px;
    }

    .attendance-class-time i {
        color: #e87924;
    }

    .attendance-class-meta {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .attendance-meta-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 7px;
        background: #f7f7f7;
        border: 1px solid #ededed;
        color: #666;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .attendance-meta-badge.active {
        background: #eaf7ef;
        border-color: #d5eddd;
        color: #198754;
    }

    .attendance-table {
        width: 100%;
        margin: 0;
        white-space: nowrap;
    }

    .attendance-table thead th {
        background: #fafafa;
        color: #777;
        padding: 12px 15px;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .035em;
        font-weight: 750;
        border-bottom: 1px solid #eeeeee;
    }

    .attendance-table tbody td {
        padding: 12px 15px;
        font-size: 12px;
        vertical-align: middle;
        border-color: #eeeeee;
    }

    .attendance-table tbody tr:hover {
        background: #fffaf5;
    }

    .attendance-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .attendance-student-cell {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 210px;
    }

    .attendance-avatar {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid #eeeeee;
        background: #fff3e8;
    }

    .attendance-avatar-placeholder {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fff3e8;
        color: #e87924;
        font-size: 17px;
    }

    .attendance-student-name {
        font-size: 12px;
        font-weight: 700;
        color: #303b4c;
        overflow-wrap: anywhere;
    }

    .attendance-student-subtitle {
        color: #999;
        font-size: 10px;
        margin-top: 3px;
    }

    .attendance-student-number {
        font-weight: 650;
        color: #454545;
    }

    .attendance-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .attendance-status-present {
        background: #e8f7ee;
        color: #198754;
    }

    .attendance-status-late {
        background: #fff4df;
        color: #b77908;
    }

    .attendance-status-absent {
        background: #fdecec;
        color: #dc3545;
    }

    .attendance-status-excused {
        background: #f0eaff;
        color: #7653c6;
    }

    .attendance-status-pending {
        background: #f1f1f1;
        color: #777;
    }

    .attendance-time {
        color: #555;
        font-size: 11px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .attendance-table-empty {
        text-align: center;
        padding: 38px 20px !important;
        white-space: normal;
    }

    .attendance-table-empty i {
        color: #b5b5b5;
        font-size: 32px;
    }

    .attendance-empty-title {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #444;
    }

    .attendance-empty-text {
        color: #888;
        font-size: 11px;
        margin: 0;
    }

    .attendance-class-footer {
        padding: 10px 17px;
        border-top: 1px solid #eeeeee;
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .attendance-class-footer span {
        color: #888;
        font-size: 10px;
    }

    .attendance-roster-empty {
        text-align: center;
        padding: 55px 20px;
        border: 1px dashed #dedede;
        border-radius: 14px;
        background: #fff;
    }

    .attendance-roster-empty > i {
        display: block;
        color: #b5b5b5;
        font-size: 38px;
        margin-bottom: 13px;
    }

    .attendance-roster-empty-title {
        font-size: 14px;
        font-weight: 750;
        color: #444;
        margin-bottom: 5px;
    }

    .attendance-roster-empty-text {
        color: #888;
        font-size: 12px;
        margin: 0;
    }

    @media(max-width:767px) {
        .attendance-class-header {
            padding: 15px;
        }

        .attendance-class-meta {
            justify-content: flex-start;
            padding-left: 54px;
            width: 100%;
        }

        .attendance-class-footer {
            padding: 10px 13px;
        }
    }
</style>

@if($scheduleGroups->isNotEmpty())
    <div class="attendance-roster">
        @foreach($scheduleGroups as $group)
            @php
                $schedule = $getValue($group, 'schedule', []);
                $students = $getStudents($group);

                $scheduleName = $getValue($schedule, 'name', 'Class Schedule');
                $course = $getValue($schedule, 'course', '—');
                $yearLevel = $getValue($schedule, 'year_level', '—');
                $section = $getValue($schedule, 'section', '—');

                $classroom = $getValue($schedule, 'classroom')
                    ?: $getValue($schedule, 'classroom_number');

                $startTime = $getValue($schedule, 'school_start_time')
                    ?: $getValue($schedule, 'attendance_start_time');

                $endTime = $getValue($schedule, 'time_out_time')
                    ?: $getValue($schedule, 'attendance_cutoff');

                $presentCount = $students->filter(
                    fn ($student) => $normalizeStatus(
                        $getValue($student, 'monitoring_status')
                    ) === 'present'
                )->count();

                $lateCount = $students->filter(
                    fn ($student) => $normalizeStatus(
                        $getValue($student, 'monitoring_status')
                    ) === 'late'
                )->count();

                $absentCount = $students->filter(
                    fn ($student) => $normalizeStatus(
                        $getValue($student, 'monitoring_status')
                    ) === 'absent'
                )->count();

                $excusedCount = $students->filter(
                    fn ($student) => $normalizeStatus(
                        $getValue($student, 'monitoring_status')
                    ) === 'excused'
                )->count();

                $notScannedCount = $students->filter(
                    fn ($student) => in_array(
                        $normalizeStatus(
                            $getValue($student, 'monitoring_status')
                        ),
                        ['', 'not scanned', 'not yet scanned'],
                        true
                    )
                )->count();
            @endphp

            <section class="attendance-class-card">
                <div class="attendance-class-header">
                    <div class="attendance-class-heading">
                        <div class="attendance-class-icon">
                            <i class="bi bi-calendar2-week"></i>
                        </div>

                        <div class="min-w-0">
                            <h6 class="attendance-class-title">
                                {{ $scheduleName }}
                            </h6>

                            <p class="attendance-class-subtitle">
                                {{ $course }}
                                <span class="mx-1">•</span>
                                {{ $yearLevel }}
                                <span class="mx-1">•</span>
                                Section {{ $section }}

                                @if($classroom)
                                    <span class="mx-1">•</span>
                                    Room {{ $classroom }}
                                @endif
                            </p>

                            <div class="attendance-class-time">
                                <i class="bi bi-clock me-1"></i>
                                {{ $formatTime($startTime) }}
                                <span class="mx-1">–</span>
                                {{ $formatTime($endTime) }}
                            </div>
                        </div>
                    </div>

                    <div class="attendance-class-meta">
                        <span class="attendance-meta-badge active">
                            <i class="bi bi-check-circle-fill"></i>
                            Active Schedule
                        </span>

                        <span class="attendance-meta-badge">
                            <i class="bi bi-people"></i>
                            {{ $students->count() }} Students
                        </span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table attendance-table align-middle">
                        <thead>
                            <tr>
                                <th style="width:45px;">#</th>
                                <th style="min-width:230px;">Student</th>
                                <th style="min-width:130px;">Student ID</th>
                                <th style="min-width:145px;">Attendance Status</th>
                                <th style="min-width:115px;">Time In</th>
                                <th style="min-width:115px;">Time Out</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($students as $student)
                                @php
                                    $studentName = $getStudentName($student);
                                    $photoUrl = $getPhotoUrl($student);

                                    $status = $getValue(
                                        $student,
                                        'monitoring_status',
                                        'not yet scanned'
                                    );

                                    $statusClass = $getStatusClass($status);
                                    $statusLabel = $getStatusLabel($status);
                                    $statusIcon = $getStatusIcon($status);

                                    $studentNumber = $getValue(
                                        $student,
                                        'student_id',
                                        '—'
                                    );

                                    $timeIn = $getValue($student, 'monitoring_time_in')
                                        ?: $getValue($student, 'time_in');

                                    $timeOut = $getValue($student, 'monitoring_time_out')
                                        ?: $getValue($student, 'time_out');
                                @endphp

                                <tr
                                    data-student-id="{{ $getValue($student, 'id', '') }}"
                                    data-student-number="{{ $studentNumber }}"
                                >
                                    <td class="text-muted">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="attendance-student-cell">
                                            @if($photoUrl)
                                                <img
                                                    src="{{ $photoUrl }}"
                                                    alt="{{ $studentName }}"
                                                    class="attendance-avatar"
                                                    loading="lazy"
                                                    onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');"
                                                >

                                                <div class="attendance-avatar-placeholder d-none">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                            @else
                                                <div class="attendance-avatar-placeholder">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <div class="attendance-student-name">
                                                    {{ $studentName }}
                                                </div>

                                                <div class="attendance-student-subtitle">
                                                    {{ $getValue($student, 'email', 'Enrolled student') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="attendance-student-number">
                                        {{ $studentNumber ?: '—' }}
                                    </td>

                                    <td>
                                        <span class="attendance-status {{ $statusClass }}">
                                            <i class="bi {{ $statusIcon }}"></i>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="attendance-time">
                                        {{ $formatTime($timeIn) }}
                                    </td>

                                    <td class="attendance-time">
                                        {{ $formatTime($timeOut) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="attendance-table-empty">
                                        <i class="bi bi-people d-block mb-3"></i>

                                        <div class="attendance-empty-title">
                                            No Active Students Assigned
                                        </div>

                                        <p class="attendance-empty-text">
                                            No active students are currently assigned to this class schedule.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="attendance-class-footer">
                    <span>
                        <i class="bi bi-people me-1"></i>
                        {{ $students->count() }} assigned student(s)
                    </span>

                    <span>
                        <i class="bi bi-check-circle text-success me-1"></i>
                        {{ $presentCount }} Present
                        <span class="mx-1">·</span>
                        <i class="bi bi-clock text-warning me-1"></i>
                        {{ $lateCount }} Late
                        <span class="mx-1">·</span>
                        <i class="bi bi-x-circle text-danger me-1"></i>
                        {{ $absentCount }} Absent
                        <span class="mx-1">·</span>
                        <i class="bi bi-file-earmark-check me-1"></i>
                        {{ $excusedCount }} Excused
                        <span class="mx-1">·</span>
                        {{ $notScannedCount }} Not Scanned
                    </span>
                </div>
            </section>
        @endforeach
    </div>
@else
    <div class="attendance-roster-empty">
        <i class="bi bi-calendar-x"></i>

        <div class="attendance-roster-empty-title">
            No Active Class Schedules
        </div>

        <p class="attendance-roster-empty-text">
            There are no active class schedules available for this date.
            Inactive schedules are automatically hidden from attendance monitoring.
        </p>
    </div>
@endif
