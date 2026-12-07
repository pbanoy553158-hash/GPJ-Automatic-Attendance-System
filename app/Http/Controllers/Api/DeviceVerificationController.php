<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DualVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeviceVerificationController extends Controller
{
    public function verify(
        Request $request,
        DualVerificationService $verificationService
    ): JsonResponse {
        $validated = $request->validate([
            'event_id' => [
                'required',
                'uuid',
            ],

            'rfid_uid' => [
                'required',
                'string',
                'max:32',
            ],

            'fingerprint_template_id' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'classroom_number' => [
                'required',
                'string',
                'max:20',
            ],

            'confidence' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $device = $request->attributes->get('attendance_device');

        if (!$device) {
            return response()->json([
                'success' => false,
                'verified' => false,
                'duplicate' => false,
                'attendance_recorded' => false,
                'action' => 'rejected',
                'message' => 'Device authentication failed.',
            ], 401);
        }

        try {
            $result = $verificationService->verify(
                $device,
                $validated['event_id'],
                $validated['rfid_uid'],
                (int) $validated['fingerprint_template_id'],
                trim($validated['classroom_number']),
                isset($validated['confidence'])
                    ? (int) $validated['confidence']
                    : null
            );

            if ($result['attendance_recorded'] ?? false) {
                $device->forceFill([
                    'last_attendance_at' => now('Asia/Manila'),
                    'last_error' => null,
                ])->save();
            } elseif (
                !($result['verified'] ?? false) ||
                ($result['action'] ?? null) === 'rejected'
            ) {
                $device->forceFill([
                    'last_error' => $result['message']
                        ?? 'Attendance verification failed.',
                ])->save();
            } else {
                // Identity was verified, but no new attendance
                // record was created, such as an already-timed-in scan.
                $device->forceFill([
                    'last_error' => null,
                ])->save();
            }

            // Identity verification failures return 422.
            // Attendance eligibility rejections still return 200
            // because the two identities were successfully matched.
            return response()->json(
                $result,
                ($result['verified'] ?? false) ? 200 : 422
            );

        } catch (Throwable $exception) {
            Log::error('ESP32 attendance verification request failed.', [
                'device_id' => $device->id ?? null,
                'event_id' => $validated['event_id'] ?? null,
                'rfid_uid' => $validated['rfid_uid'] ?? null,
                'fingerprint_template_id' =>
                    $validated['fingerprint_template_id'] ?? null,
                'error' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            try {
                $device->forceFill([
                    'last_error' => 'Attendance processing error. Check Laravel logs.',
                ])->save();
            } catch (Throwable $deviceException) {
                Log::error('Unable to update device error status.', [
                    'device_id' => $device->id ?? null,
                    'error' => $deviceException->getMessage(),
                ]);
            }

            return response()->json([
                'success' => false,
                'verified' => false,
                'duplicate' => false,
                'attendance_recorded' => false,
                'action' => 'error',
                'message' => 'Attendance processing failed. Please check the server logs.',
            ], 500);
        }
    }
}
