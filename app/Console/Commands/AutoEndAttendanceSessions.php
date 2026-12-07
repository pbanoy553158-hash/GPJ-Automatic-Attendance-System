<?php

namespace App\Console\Commands;

use App\Models\AttendanceSession;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AutoEndAttendanceSessions extends Command
{
    protected $signature = 'attendance:auto-end-sessions';

    protected $description = 'Automatically end attendance sessions when their class schedule time-out is reached';

    public function handle(): int
    {
        $timezone = 'Asia/Manila';
        $now = Carbon::now($timezone);

        $sessions = AttendanceSession::query()
            ->with('schedule')
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->get();

        $endedCount = 0;

        foreach ($sessions as $session) {
            try {
                $schedule = $session->schedule;

                if (!$schedule || !$schedule->time_out_time) {
                    continue;
                }

                $sessionDate = Carbon::parse(
                    $session->attendance_date,
                    $timezone
                )->startOfDay();

                $startTime = $schedule->school_start_time
                    ?: $schedule->attendance_start_time;

                $scheduledEnd = Carbon::parse(
                    $sessionDate->toDateString() . ' ' . $schedule->time_out_time,
                    $timezone
                );

                // Support classes that continue past midnight.
                if ($startTime) {
                    $scheduledStart = Carbon::parse(
                        $sessionDate->toDateString() . ' ' . $startTime,
                        $timezone
                    );

                    if ($scheduledEnd->lessThanOrEqualTo($scheduledStart)) {
                        $scheduledEnd->addDay();
                    }
                }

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
                        !$lockedSession ||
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
                        . $session->ended_at->timezone($timezone)->format('h:i A')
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

        $this->info("Automatically ended {$endedCount} attendance session(s).");

        return self::SUCCESS;
    }
}
