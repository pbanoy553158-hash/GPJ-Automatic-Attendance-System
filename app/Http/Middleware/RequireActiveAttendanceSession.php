<?php

namespace App\Http\Middleware;

use App\Models\AttendanceSession;
use App\Models\FingerprintTemplate;
use App\Models\RfidCard;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireActiveAttendanceSession
{
    private function normalizeUid(string $uid): string
    {
        return strtoupper(
            preg_replace('/[^A-Fa-f0-9]/', '', $uid)
        );
    }

    public function handle(Request $request, Closure $next): Response
    {
        $uid = $request->input('rfid_uid');
        $templateId = $request->input('fingerprint_template_id');

        /*
         * Let the existing controller handle missing or invalid inputs.
         */
        if (
            !is_string($uid)
            || $uid === ''
            || !is_numeric($templateId)
        ) {
            return $next($request);
        }

        $device = $request->attributes->get('attendance_device');

        if (!$device) {
            return response()->json([
                'success' => false,
                'verified' => false,
                'attendance_recorded' => false,
                'message' => 'Device authentication is required.',
            ], 401);
        }

        $normalizedUid = $this->normalizeUid($uid);

        /*
         * Find the active RFID card.
         */
        $rfidCard = RfidCard::query()
            ->with('student')
            ->where('status', 'active')
            ->where('uid', $normalizedUid)
            ->first();

        /*
         * If the RFID card is invalid, let the existing verification
         * service return its normal verification error.
         */
        if (!$rfidCard || !$rfidCard->student) {
            return $next($request);
        }

        /*
         * Find the fingerprint template registered to this device.
         */
        $fingerprint = FingerprintTemplate::query()
            ->with('student')
            ->where('device_id', $device->id)
            ->where('template_id', (int) $templateId)
            ->where('status', 'active')
            ->first();

        /*
         * Let DualVerificationService handle invalid fingerprints
         * and mismatched student credentials.
         */
        if (
            !$fingerprint
            || !$fingerprint->student
            || (int) $fingerprint->student_id !== (int) $rfidCard->student_id
        ) {
            return $next($request);
        }

        $student = $rfidCard->student;

        if ($student->enrollment_status !== 'active') {
            return $next($request);
        }

        $today = Carbon::now('Asia/Manila')->toDateString();

        /*
         * Find an active session for this student's exact class.
         */
        $activeSession = AttendanceSession::query()
            ->whereDate('attendance_date', $today)
            ->where('status', 'active')
            ->whereNull('ended_at')
            ->whereHas('schedule', function ($query) use ($student) {
                $query
                    ->where('is_active', true)
                    ->where('course', $student->course)
                    ->where('year_level', $student->year_level)
                    ->where('section', $student->section);
            })
            ->first();

        if (!$activeSession) {
            return response()->json([
                'success' => false,
                'verified' => false,
                'attendance_recorded' => false,
                'session_active' => false,
                'message' => 'Attendance is not currently active for your class. Please wait for your teacher to start attendance.',
            ], 409);
        }

        /*
         * Matching active session found.
         * Continue to the existing DeviceVerificationController
         * and DualVerificationService.
         */
        $request->attributes->set(
            'active_attendance_session',
            $activeSession
        );

        return $next($request);
    }
}