<?php

namespace App\Console\Commands;

use App\Models\ApprovedAbsence;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Services\SmsNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class MarkAbsentStudents extends Command
{
    protected $signature = 'attendance:mark-absent';

    protected $description = 'Automatically record absent and excused students after class attendance cutoff.';

    private const TIMEZONE = 'Asia/Manila';

    public function handle(SmsNotificationService $smsService): int
    {
        $now = Carbon::now(self::TIMEZONE);
        $today = $now->toDateString();
        $weekday = $now->format('l');

        $schedules = Schedule::query()
            ->where('is_active', true)
            ->get()
            ->filter(function (Schedule $schedule) use (
                $weekday,
                $now,
                $today
            ) {
                $schoolDays = $schedule->school_days ?? [];

                if (!is_array($schoolDays)) {
                    return false;
                }

                if (!in_array($weekday, $schoolDays, true)) {
                    return false;
                }

                $cutoffAt = Carbon::parse(
                    $today . ' ' . $schedule->attendance_cutoff,
                    self::TIMEZONE
                );

                return $now->greaterThanOrEqualTo($cutoffAt);
            });

        if ($schedules->isEmpty()) {
            $this->info('No schedules have reached their attendance cutoff.');

            return self::SUCCESS;
        }

        $createdAbsent = 0;
        $createdExcused = 0;
        $existingRecords = 0;

        foreach ($schedules as $schedule) {
            $students = Student::query()
                ->where('enrollment_status', 'active')
                ->where('course', $schedule->course)
                ->where('year_level', $schedule->year_level)
                ->where('section', $schedule->section)
                ->get();

            foreach ($students as $student) {
                /*
                 * Do not overwrite or duplicate an existing
                 * attendance record for this student and schedule.
                 */
                $existing = Attendance::query()
                    ->where('student_id', $student->id)
                    ->where('schedule_id', $schedule->id)
                    ->whereDate('attendance_date', $today)
                    ->first();

                if ($existing) {
                    $existingRecords++;

                    continue;
                }

                /*
                 * Check whether the student has an approved
                 * absence for this date.
                 */
                $approvedAbsence = ApprovedAbsence::query()
                    ->where('student_id', $student->id)
                    ->whereDate('absence_date', $today)
                    ->first();

                $isExcused = (bool) $approvedAbsence;

                $attendance = Attendance::query()->firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'schedule_id' => $schedule->id,
                        'attendance_date' => $today,
                    ],
                    [
                        'device_id' => null,
                        'time_in' => null,
                        'time_out' => null,
                        'duration_minutes' => null,
                        'status' => $isExcused ? 'excused' : 'absent',
                        'verification_method' => 'system',
                        'fingerprint_template_id' => null,
                        'rfid_uid' => null,
                        'device_event_id' => null,
                        'remarks' => $isExcused
                            ? 'Approved absence: ' . (
                                $approvedAbsence->reason
                                ?: 'No reason provided'
                            )
                            : 'Automatically marked absent after attendance cutoff.',
                    ]
                );

                /*
                 * firstOrCreate may return an existing record
                 * if another process created it at the same time.
                 */
                if (!$attendance->wasRecentlyCreated) {
                    $existingRecords++;

                    continue;
                }

                if ($isExcused) {
                    $createdExcused++;

                    $this->line(
                        "EXCUSED: {$student->full_name} - {$schedule->name}"
                    );

                    continue;
                }

                $createdAbsent++;

                $this->line(
                    "ABSENT: {$student->full_name} - {$schedule->name}"
                );

                /*
                 * Queue guardian SMS through the existing SMS service.
                 * The service's SMS_ENABLED and database settings
                 * must both be enabled before any message is dispatched.
                 */
                try {
                    $smsService->queueForAttendance(
                        $attendance,
                        'absent'
                    );
                } catch (Throwable $exception) {
                    Log::error(
                        'Unable to queue automatic absence SMS.',
                        [
                            'attendance_id' => $attendance->id,
                            'student_id' => $student->id,
                            'schedule_id' => $schedule->id,
                            'error' => $exception->getMessage(),
                        ]
                    );
                }
            }
        }

        $this->newLine();

        $this->info("New absent records: {$createdAbsent}");
        $this->info("New excused records: {$createdExcused}");
        $this->info("Existing records skipped: {$existingRecords}");

        return self::SUCCESS;
    }
}
