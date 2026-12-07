<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSession;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AttendanceSessionController extends Controller
{
    private function timezone(): string
    {
        return 'Asia/Manila';
    }

    public function start(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to start attendance.',
            ], 401);
        }

        $validated = $request->validate([
            'schedule_id' => [
                'required',
                'integer',
                'exists:schedules,id',
            ],
            'date' => [
                'required',
                'date_format:Y-m-d',
            ],
        ]);

        $today = Carbon::now($this->timezone())->toDateString();

        if ($validated['date'] !== $today) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance can only be started for today.',
            ], 422);
        }

        $attendanceDate = Carbon::createFromFormat(
            'Y-m-d',
            $validated['date'],
            $this->timezone()
        );

        $schedule = Schedule::query()
            ->whereKey($validated['schedule_id'])
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'The selected class schedule does not exist or is inactive.',
            ], 422);
        }

        $schoolDays = $schedule->school_days ?? [];

        if (is_string($schoolDays)) {
            $schoolDays = json_decode($schoolDays, true) ?? [];
        }

        $schoolDays = is_array($schoolDays)
            ? array_map(
                fn ($day) => strtolower(trim((string) $day)),
                $schoolDays
            )
            : [];

        $dayName = strtolower($attendanceDate->format('l'));

        if (!in_array($dayName, $schoolDays, true)) {
            return response()->json([
                'success' => false,
                'message' => "The selected schedule is not active on {$attendanceDate->format('l')}.",
            ], 422);
        }

        try {
            $session = DB::transaction(function () use (
                $schedule,
                $validated,
                $user
            ) {
                Schedule::query()
                    ->whereKey($schedule->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $existingSession = AttendanceSession::query()
                    ->where('schedule_id', $schedule->id)
                    ->whereDate('attendance_date', $validated['date'])
                    ->where('status', 'active')
                    ->whereNull('ended_at')
                    ->lockForUpdate()
                    ->first();

                if ($existingSession) {
                    return $existingSession;
                }

                $anotherActiveSession = AttendanceSession::query()
                    ->where('status', 'active')
                    ->whereNull('ended_at')
                    ->lockForUpdate()
                    ->first();

                if ($anotherActiveSession) {
                    throw new HttpException(
                        409,
                        'Another attendance session is already active. End it before starting a new class.'
                    );
                }

                return AttendanceSession::create([
                    'schedule_id' => $schedule->id,
                    'attendance_date' => $validated['date'],
                    'status' => 'active',
                    'started_by' => $user->getAuthIdentifier(),
                    'started_at' => now($this->timezone()),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Attendance session started successfully.',
                'session' => [
                    'id' => $session->id,
                    'schedule_id' => $session->schedule_id,
                    'attendance_date' => Carbon::parse(
                        $session->attendance_date,
                        $this->timezone()
                    )->toDateString(),
                    'status' => $session->status,
                    'started_at' => $session->started_at
                        ? Carbon::parse(
                            $session->started_at,
                            $this->timezone()
                        )->timezone($this->timezone())
                            ->format('M d, Y h:i:s A')
                        : null,
                ],
            ]);

        } catch (HttpException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], $exception->getStatusCode());

        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to start the attendance session. Please check the Laravel application logs.',
            ], 500);
        }
    }

    public function end(
        Request $request,
        AttendanceSession $attendanceSession
    ): JsonResponse {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to end attendance.',
            ], 401);
        }

        try {
            $updatedSession = DB::transaction(function () use (
                $attendanceSession,
                $user
            ) {
                $session = AttendanceSession::query()
                    ->whereKey($attendanceSession->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $session->status !== 'active'
                    || $session->ended_at !== null
                ) {
                    return null;
                }

                $session->update([
                    'status' => 'ended',
                    'ended_by' => $user->getAuthIdentifier(),
                    'ended_at' => now($this->timezone()),
                ]);

                return $session->fresh();
            });

            if (!$updatedSession) {
                return response()->json([
                    'success' => false,
                    'message' => 'This attendance session is already closed.',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'Attendance session ended successfully.',
                'session' => [
                    'id' => $updatedSession->id,
                    'status' => $updatedSession->status,
                    'ended_at' => $updatedSession->ended_at
                        ? Carbon::parse(
                            $updatedSession->ended_at,
                            $this->timezone()
                        )->timezone($this->timezone())
                            ->format('M d, Y h:i:s A')
                        : null,
                ],
            ]);

        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Unable to end the attendance session. Please check the Laravel application logs.',
            ], 500);
        }
    }
}
