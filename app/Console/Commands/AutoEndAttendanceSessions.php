<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Schedule;
use App\Services\SmsNotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AutoEndAttendanceSessions extends Command
{
    protected $signature = 'attendance:auto-end-sessions';

    protected $description = 'Automatically end attendance sessions and record attendance time-outs at schedule end';

    public function handle(SmsNotificationService $smsService): int
    {
        $timezone = 'Asia/Manila';
        $now = Carbon::now($timezone);

        $sessions = AttendanceSession::query()
            ->with('schedule')
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->get();

        $endedCount = 0;
        $timedOutCount = 0;

        foreach ($sessions as $session) {
            try {
                $schedule = $session->schedule;

                if (! $schedule || ! $schedule->time_out_time) {
                    continue;
                }

                $sessionDate = Carbon::parse(
                    $session->attendance_date,
                    $timezone
                )->startOfDay();

                $scheduledEnd = $this->scheduledEnd(
                    $schedule,
                    $sessionDate,
                    $timezone
                );

                // Do not end a session before its configured time-out.
                if ($now->lt($scheduledEnd)) {
                    continue;
                }

                DB::transaction(function () use ($session, $scheduledEnd) {
                    $lockedSession = AttendanceSession::query()
                        ->whereKey($session->id)
                        ->lockForUpdate()
                        ->first();

                    if (
                        ! $lockedSession ||
                        $lockedSession->status !== 'active' ||
                        $lockedSession->ended_at !== null
                    ) {
                        return;
                    }

                    // Use the configured class end time, not the time
                    // the scheduled command happened to execute.
                    $lockedSession->ended_at = $scheduledEnd;
                    $lockedSession->status = 'ended';

                    // Automatic ending has no admin user.
                    $lockedSession->ended_by = null;

                    $lockedSession->save();
                });

                $session->refresh();

                if ($session->status === 'ended' && $session->ended_at !== null) {
                    $endedCount++;

                    $this->info(
                        "Attendance session #{$session->id} automatically ended at "
                        .$session->ended_at->timezone($timezone)->format('h:i A')
                    );
                }
            } catch (Throwable $exception) {
                Log::error('Automatic attendance session ending failed.', [
                    'session_id' => $session->id,
                    'error' => $exception->getMessage(),
                ]);

                $this->error(
                    "Could not automatically end session #{$session->id}."
                );
            }
        }

        Attendance::query()
            ->with('schedule')
            ->whereIn('status', ['present', 'late'])
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->whereDate('attendance_date', '<=', $now->toDateString())
            ->whereHas('schedule', function ($query) {
                $query->whereNotNull('time_out_time');
            })
            ->chunkById(100, function (
                EloquentCollection $attendances
            ) use (
                $now,
                $timezone,
                $smsService,
                &$timedOutCount
            ): void {
                foreach ($attendances as $attendance) {
                    try {
                        $schedule = $attendance->schedule;

                        if (! $schedule || ! $schedule->time_out_time) {
                            continue;
                        }

                        $attendanceDate = Carbon::parse(
                            $attendance->attendance_date,
                            $timezone
                        )->startOfDay();

                        $scheduledEnd = $this->scheduledEnd(
                            $schedule,
                            $attendanceDate,
                            $timezone
                        );

                        if ($now->lt($scheduledEnd)) {
                            continue;
                        }

                        $wasTimedOut = DB::transaction(function () use (
                            $attendance,
                            $scheduledEnd,
                            $timezone,
                            $smsService
                        ): bool {
                            $lockedAttendance = Attendance::query()
                                ->whereKey($attendance->id)
                                ->lockForUpdate()
                                ->first();

                            if (
                                ! $lockedAttendance ||
                                $lockedAttendance->time_in === null ||
                                $lockedAttendance->time_out !== null
                            ) {
                                return false;
                            }

                            $timeIn = Carbon::parse(
                                $lockedAttendance->time_in,
                                $timezone
                            );

                            if ($scheduledEnd->lt($timeIn)) {
                                Log::warning(
                                    'Attendance time-out skipped because it precedes time-in.',
                                    [
                                        'attendance_id' => $lockedAttendance->id,
                                        'schedule_id' => $lockedAttendance->schedule_id,
                                    ]
                                );

                                return false;
                            }

                            $lockedAttendance->update([
                                'time_out' => $scheduledEnd,
                                'duration_minutes' => (int) $timeIn->diffInMinutes(
                                    $scheduledEnd
                                ),
                            ]);

                            $smsService->queueForAttendance(
                                $lockedAttendance,
                                'time_out'
                            );

                            return true;
                        });

                        if ($wasTimedOut) {
                            $timedOutCount++;
                        }
                    } catch (Throwable $exception) {
                        Log::error(
                            'Automatic attendance time-out failed.',
                            [
                                'attendance_id' => $attendance->id,
                                'error' => $exception->getMessage(),
                            ]
                        );

                        $this->error(
                            "Could not automatically time out attendance #{$attendance->id}."
                        );
                    }
                }
            });

        $this->info("Automatically ended {$endedCount} attendance session(s).");
        $this->info(
            "Automatically recorded time-out for {$timedOutCount} attendance record(s)."
        );

        return self::SUCCESS;
    }

    private function scheduledEnd(
        Schedule $schedule,
        Carbon $sessionDate,
        string $timezone
    ): Carbon {
        $scheduledEnd = Carbon::parse(
            $sessionDate->toDateString().' '.$schedule->time_out_time,
            $timezone
        );

        $startTime = $schedule->school_start_time
            ?: $schedule->attendance_start_time;

        if ($startTime) {
            $scheduledStart = Carbon::parse(
                $sessionDate->toDateString().' '.$startTime,
                $timezone
            );

            if ($scheduledEnd->lessThanOrEqualTo($scheduledStart)) {
                $scheduledEnd->addDay();
            }
        }

        return $scheduledEnd;
    }
}
