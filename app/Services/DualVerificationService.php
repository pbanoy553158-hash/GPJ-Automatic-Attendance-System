<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\Device;
use App\Models\FingerprintTemplate;
use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DualVerificationService
{
    public function verify(
        Device $device,
        string $eventId,
        string $rfidUid,
        int $fingerprintTemplateId,
        ?int $confidence = null
    ): array {
        return DB::transaction(function () use (
            $device,
            $eventId,
            $rfidUid,
            $fingerprintTemplateId,
            $confidence
        ) {
            $rfidUid = strtoupper(
                preg_replace('/[^A-F0-9]/i', '', $rfidUid)
            );

            // Reject repeated hardware events.
            $existingLog = AttendanceLog::where('event_id', $eventId)
                ->first();

            if ($existingLog) {
                $metadata = $existingLog->metadata ?? [];

                return [
                    'success' => $existingLog->result === 'verified',
                    'verified' => $existingLog->result === 'verified',
                    'duplicate' => true,
                    'attendance_recorded' => (bool) (
                        $metadata['attendance_recorded'] ?? false
                    ),
                    'action' => $metadata['action'] ?? 'duplicate',
                    'message' => 'This device event has already been processed.',
                    'event_id' => $eventId,
                    'student' => $metadata['student'] ?? null,
                    'attendance' => $metadata['attendance'] ?? null,
                    'classroom_automation' => $metadata['classroom_automation'] ?? null,
                ];
            }

            $card = RfidCard::with('student')
                ->where('uid', $rfidUid)
                ->where('status', 'active')
                ->first();

            $fingerprint = FingerprintTemplate::with('student')
                ->where('device_id', $device->device_id)
                ->where('template_id', $fingerprintTemplateId)
                ->where('status', 'active')
                ->first();

            $rfidVerified = $card !== null;
            $fingerprintVerified = $fingerprint !== null;

            $student = null;
            $result = 'rejected';
            $message = 'Verification failed.';

            if (!$rfidVerified && !$fingerprintVerified) {
                $message = 'RFID card and fingerprint were not registered.';
            } elseif (!$rfidVerified) {
                $message = 'RFID card is not registered or is inactive.';
            } elseif (!$fingerprintVerified) {
                $message = 'Fingerprint is not registered on this device or is inactive.';
            } elseif ($card->student_id !== $fingerprint->student_id) {
                $message = 'RFID and fingerprint belong to different students.';
            } else {
                $student = Student::whereKey($card->student_id)
                    ->where('enrollment_status', 'active')
                    ->first();

                if (!$student) {
                    $message = 'Student is not currently active.';
                } else {
                    $result = 'verified';
                    $message = 'RFID and fingerprint successfully matched.';
                }
            }

            // Insert event ID before attendance processing.
            $inserted = DB::table('attendance_logs')->insertOrIgnore([
                'student_id' => $student?->id
                    ?? $card?->student_id
                    ?? $fingerprint?->student_id,

                'device_id' => $device->id,
                'event_id' => $eventId,
                'event_type' => 'dual_verification',
                'rfid_uid' => $rfidUid,
                'fingerprint_template_id' => $fingerprintTemplateId,
                'rfid_verified' => $rfidVerified,
                'fingerprint_verified' => $fingerprintVerified,
                'result' => $result,
                'message' => $message,
                'metadata' => json_encode([
                    'confidence' => $confidence,
                    'rfid_student_id' => $card?->student_id,
                    'fingerprint_student_id' => $fingerprint?->student_id,
                    'attendance_recorded' => false,
                    'action' => 'rejected',
                    'classroom_automation' => null,
                ]),
                'event_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Another request may have inserted the same UUID first.
            if (!$inserted) {
                $existingLog = AttendanceLog::where('event_id', $eventId)
                    ->first();

                if ($existingLog) {
                    $metadata = $existingLog->metadata ?? [];

                    return [
                        'success' => $existingLog->result === 'verified',
                        'verified' => $existingLog->result === 'verified',
                        'duplicate' => true,
                        'attendance_recorded' => (bool) (
                            $metadata['attendance_recorded'] ?? false
                        ),
                        'action' => $metadata['action'] ?? 'duplicate',
                        'message' => 'This device event has already been processed.',
                        'event_id' => $eventId,
                        'student' => $metadata['student'] ?? null,
                        'attendance' => $metadata['attendance'] ?? null,
                        'classroom_automation' => $metadata['classroom_automation'] ?? null,
                    ];
                }
            }

            $log = AttendanceLog::where('event_id', $eventId)
                ->firstOrFail();

            if (!$student || $result !== 'verified') {
                return [
                    'success' => false,
                    'verified' => false,
                    'duplicate' => false,
                    'attendance_recorded' => false,
                    'action' => 'rejected',
                    'message' => $message,
                    'event_id' => $eventId,
                    'student' => null,
                    'attendance' => null,
                    'classroom_automation' => null,
                ];
            }

            // Both credentials belong to the same active student.
            $attendanceResult = app(AttendanceProcessingService::class)
                ->process(
                    $student,
                    $device,
                    $eventId,
                    $rfidUid,
                    $fingerprintTemplateId
                );

            $studentData = [
                'id' => $student->id,
                'student_id' => $student->student_id,
                'name' => $student->full_name,
            ];

            $automation = $attendanceResult['classroom_automation'] ?? null;

            $metadata = [
                'confidence' => $confidence,
                'rfid_student_id' => $card->student_id,
                'fingerprint_student_id' => $fingerprint->student_id,
                'student' => $studentData,
                'attendance_recorded' => $attendanceResult['attendance_recorded'],
                'action' => $attendanceResult['action'],
                'attendance' => $attendanceResult['attendance'],
                'classroom_automation' => $automation,
            ];

            $log->update([
                'result' => 'verified',
                'message' => $attendanceResult['message'],
                'metadata' => $metadata,
            ]);

            return [
                'success' => true,
                'verified' => true,
                'duplicate' => false,
                'attendance_recorded' => $attendanceResult['attendance_recorded'],
                'action' => $attendanceResult['action'],
                'message' => $attendanceResult['message'],
                'event_id' => $eventId,
                'student' => $studentData,
                'attendance' => $attendanceResult['attendance'],
                'classroom_automation' => $automation,
            ];
        }, 3);
    }
}
