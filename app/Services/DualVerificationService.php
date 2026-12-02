<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\Device;
use App\Models\FingerprintTemplate;
use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Support\Facades\Cache;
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

            $existingLog = AttendanceLog::where('event_id', $eventId)->first();

            if ($existingLog) {
                return $this->duplicateResponse($existingLog, $eventId);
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

            $activeSession = Cache::get('attendance.active_session');
            $selectedScheduleId = is_array($activeSession)
                ? ($activeSession['schedule_id'] ?? null)
                : null;

            if ($student && !$selectedScheduleId) {
                $result = 'rejected';
                $message = 'Attendance is not currently started. Please ask the administrator to start attendance.';
            }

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
                ]),
                'event_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$inserted) {
                $existingLog = AttendanceLog::where('event_id', $eventId)->first();

                if ($existingLog) {
                    return $this->duplicateResponse($existingLog, $eventId);
                }
            }

            $log = AttendanceLog::where('event_id', $eventId)->firstOrFail();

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

            $attendanceResult = app(AttendanceProcessingService::class)->process(
                $student,
                $device,
                $eventId,
                $rfidUid,
                $fingerprintTemplateId,
                (int) $selectedScheduleId
            );

            $studentData = [
                'id' => $student->id,
                'student_id' => $student->student_id,
                'name' => $student->full_name,
                'course' => $student->course,
                'year_level' => $student->year_level,
                'section' => $student->section,
            ];

            $metadata = [
                'confidence' => $confidence,
                'rfid_student_id' => $card->student_id,
                'fingerprint_student_id' => $fingerprint->student_id,
                'student' => $studentData,
                'schedule_id' => $selectedScheduleId,
                'attendance_recorded' => $attendanceResult['attendance_recorded'],
                'action' => $attendanceResult['action'],
                'attendance' => $attendanceResult['attendance'],
                'classroom_automation' => $attendanceResult['classroom_automation'],
            ];

            $log->update([
                'result' => $attendanceResult['success'] ? 'verified' : 'rejected',
                'message' => $attendanceResult['message'],
                'metadata' => $metadata,
            ]);

            return [
                'success' => $attendanceResult['success'],
                'verified' => $attendanceResult['success'],
                'duplicate' => false,
                'attendance_recorded' => $attendanceResult['attendance_recorded'],
                'action' => $attendanceResult['action'],
                'message' => $attendanceResult['message'],
                'event_id' => $eventId,
                'student' => $studentData,
                'attendance' => $attendanceResult['attendance'],
                'classroom_automation' => $attendanceResult['classroom_automation'],
            ];
        }, 3);
    }

    private function duplicateResponse(AttendanceLog $log, string $eventId): array
    {
        $metadata = $log->metadata ?? [];

        if (is_string($metadata)) {
            $metadata = json_decode($metadata, true) ?: [];
        }

        return [
            'success' => $log->result === 'verified',
            'verified' => $log->result === 'verified',
            'duplicate' => true,
            'attendance_recorded' => (bool) ($metadata['attendance_recorded'] ?? false),
            'action' => $metadata['action'] ?? 'duplicate',
            'message' => 'This device event has already been processed.',
            'event_id' => $eventId,
            'student' => $metadata['student'] ?? null,
            'attendance' => $metadata['attendance'] ?? null,
            'classroom_automation' => $metadata['classroom_automation'] ?? null,
        ];
    }
}
