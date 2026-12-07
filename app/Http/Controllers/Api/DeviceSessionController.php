<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceSessionController extends Controller
{
    /**
     * Return the current attendance session status.
     *
     * GET /api/device/session-status
     */
    public function status(Request $request): JsonResponse
    {
        $today = Carbon::now('Asia/Manila')->toDateString();

        $session = AttendanceSession::query()
            ->with('schedule:id,name,course,year_level,section')
            ->whereDate('attendance_date', $today)
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->latest('started_at')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => true,
                'session_active' => false,
                'message' => 'No active attendance session.',
                'session' => null,
            ], 200);
        }

        return response()->json([
            'success' => true,
            'session_active' => true,
            'message' => 'Attendance session is active.',
            'session' => [
                'id' => $session->id,
                'schedule_id' => $session->schedule_id,
                'attendance_date' => $session->attendance_date?->format('Y-m-d'),
                'status' => $session->status,
                'started_at' => $session->started_at?->format('Y-m-d H:i:s'),
                'schedule' => $session->schedule ? [
                    'id' => $session->schedule->id,
                    'name' => $session->schedule->name,
                    'course' => $session->schedule->course,
                    'year_level' => $session->schedule->year_level,
                    'section' => $session->schedule->section,
                ] : null,
            ],
        ], 200);
    }
}
