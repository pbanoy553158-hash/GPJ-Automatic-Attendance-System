<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\Device;
use App\Models\FingerprintTemplate;
use App\Models\RfidCard;
use App\Models\Student;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class DualVerificationService
{
    public function verify(
        Device $device,
        string $eventId,
        string $rfidUid,
        int $fingerprintTemplateId,
        string $classroomNumber,
        ?int $confidence = null
    ): array {
        return DB::transaction(function () use (
            $device,
            $eventId,
            $rfidUid,
            $fingerprintTemplateId,
            $classroomNumber,
            $confidence
        ) {
            // Normalize incoming hardware values.
            $rfidUid = strtoupper(
                preg_replace('/[^A-F0-9]/i', '', trim($rfidUid))
            );

            $classroomNumber = trim($classroomNumber);

            // Check whether this hardware event was already processed.
            $existingLog = AttendanceLog::query()
                ->where('event_id', $eventId)
                ->first();

            if ($existingLog) {
                return $this->duplicateResponse($existingLog, $eventId);
            }

            // Find the active RFID card.
            $card = RfidCard::with('student')
                ->where('uid', $rfidUid)
                ->where('status', 'active')
                ->first();

            // Find the active fingerprint registered to this exact device and slot.
            $fingerprint = FingerprintTemplate::with('student')
                ->where('device_id', $device->device_id)
                ->where('template_id', $fingerprintTemplateId)
                ->where('status', 'active')
                ->first();

            $rfidVerified = $card !== null;
            $fingerprintVerified = $fingerprint !== null;

            $student = null;
            $identityVerified = false;

            if (!$rfidVerified && !$fingerprintVerified) {
                $message = 'RFID card and fingerprint were not registered or are inactive.';
            } elseif (!$rfidVerified) {
                $message = 'RFID card is not registered or is inactive.';
            } elseif (!$fingerprintVerified) {
                $message = 'Fingerprint is not registered on this device or is inactive.';
            } elseif ((int) $card->student_id !== (int) $fingerprint->student_id) {
                $message = 'RFID card and fingerprint belong to different students.';
            } else {
                $student = Student::query()
                    ->whereKey($card->student_id)
                    ->where('enrollment_status', 'active')
                    ->first();

                if (!$student) {
                    $message = 'Student is not currently active.';
                } else {
                    $identityVerified = true;
                    $message = 'RFID and fingerprint successfully matched.';
                }
            }

            $studentData = $student
                ? $this->studentData($student)
                : null;

            // Reserve the event ID so the same device event cannot
            // create another attendance transaction.
            $now = now('Asia/Manila');

            $initialMetadata = [
                'confidence' => $confidence,

                'identity_verified' => $identityVerified,

                'device_id' => $device->device_id,
                'fingerprint_template_id' => $fingerprintTemplateId,

                'rfid_student_id' => $card?->student_id,
                'fingerprint_student_id' => $fingerprint?->student_id,

                'student' => $studentData,
                'classroom_number' => $classroomNumber,

                'schedule_id' => null,
                'schedule' => null,

                'attendance_recorded' => false,
                'action' => 'rejected',
                'attendance' => null,

                'classroom_automation' => null,
            ];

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

                'result' => $identityVerified ? 'verified' : 'rejected',
                'message' => $message,

                'metadata' => json_encode(
                    $initialMetadata,
                    JSON_THROW_ON_ERROR
                ),

                'event_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Another request may have inserted the same event ID
            // between our initial lookup and insert.
            if (!$inserted) {
                $existingLog = AttendanceLog::query()
                    ->where('event_id', $eventId)
                    ->first();

                if ($existingLog) {
                    return $this->duplicateResponse(
                        $existingLog,
                        $eventId
                    );
                }

                throw new \RuntimeException(
                    'Unable to reserve the attendance event ID.'
                );
            }

            $log = AttendanceLog::query()
                ->where('event_id', $eventId)
                ->firstOrFail();

            // Stop here when the two identities do not match.
            if (!$identityVerified || !$student) {
                return [
                    'success' => false,
                    'verified' => false,
                    'duplicate' => false,
                    'attendance_recorded' => false,
                    'action' => 'rejected',
                    'message' => $message,
                    'event_id' => $eventId,
                    'device_id' => $device->device_id,
                    'fingerprint_template_id' => $fingerprintTemplateId,
                    'classroom_number' => $classroomNumber,
                    'student' => null,
                    'schedule' => null,
                    'attendance' => null,
                    'classroom_automation' => null,
                ];
            }

            /*
             * Both identities match.
             *
             * AttendanceProcessingService handles:
             * - Active attendance sessions
             * - Classroom and schedule matching
             * - School-day validation
             * - Attendance time restrictions
             * - Present and late status
             * - Time-in and time-out processing
             */
            $attendanceResult = app(AttendanceProcessingService::class)
                ->process(
                    $student,
                    $device,
                    $eventId,
                    $rfidUid,
                    $fingerprintTemplateId,
                    $classroomNumber
                );

            $action = $attendanceResult['action'] ?? 'rejected';

            $attendance = $attendanceResult['attendance'] ?? null;
            $schedule = $attendanceResult['schedule'] ?? null;

            $attendanceRecorded = (bool) (
                $attendanceResult['attendance_recorded'] ?? false
            );

            $scheduleId = $attendanceResult['schedule_id']
                ?? (is_array($attendance)
                    ? ($attendance['schedule_id'] ?? null)
                    : null);

            $attendanceMessage = $attendanceResult['message']
                ?? 'Identity verified.';

            // Store the complete verification and attendance result.
            $metadata = [
                'confidence' => $confidence,

                'identity_verified' => true,

                'device_id' => $device->device_id,
                'fingerprint_template_id' => $fingerprintTemplateId,

                'rfid_student_id' => $card->student_id,
                'fingerprint_student_id' => $fingerprint->student_id,

                'student' => $studentData,
                'classroom_number' => $classroomNumber,

                'schedule_id' => $scheduleId,
                'schedule' => $schedule,

                'attendance_recorded' => $attendanceRecorded,
                'action' => $action,
                'attendance' => $attendance,

                'classroom_automation' =>
                    $attendanceResult['classroom_automation'] ?? null,
            ];

            /*
             * "verified" means the RFID and fingerprint belong
             * to the same active student.
             *
             * "attendance_recorded" separately indicates whether
             * the attendance processor actually recorded attendance.
             */
            $log->update([
                'result' => 'verified',
                'message' => $attendanceMessage,
                'metadata' => $metadata,
            ]);

            return [
                'success' => (bool) (
                    $attendanceResult['success'] ?? false
                ),

                'verified' => true,
                'duplicate' => false,

                'attendance_recorded' => $attendanceRecorded,

                'action' => $action,
                'message' => $attendanceMessage,

                'event_id' => $eventId,
                'device_id' => $device->device_id,
                'fingerprint_template_id' => $fingerprintTemplateId,
                'classroom_number' => $classroomNumber,

                'student' => $studentData,
                'schedule' => $schedule,
                'attendance' => $attendance,

                'classroom_automation' =>
                    $attendanceResult['classroom_automation'] ?? null,
            ];
        }, 3);
    }

    /**
     * Return student information for the ESP32 and monitoring page.
     */
    private function studentData(Student $student): array
    {
        $name = $student->full_name ?: trim(
            implode(' ', array_filter([
                $student->first_name ?? null,
                $student->middle_name ?? null,
                $student->last_name ?? null,
            ]))
        );

        return [
            'id' => $student->id,
            'student_id' => $student->student_id,
            'name' => $name,
            'course' => $student->course,
            'year_level' => $student->year_level,
        ];
    }

    /**
     * Decode attendance log metadata safely.
     */
    private function getMetadata(AttendanceLog $log): array
    {
        $metadata = $log->metadata ?? [];

        if (is_string($metadata)) {
            $metadata = json_decode($metadata, true) ?? [];
        }

        return is_array($metadata) ? $metadata : [];
    }

    /**
     * Return the original result when an event has already been processed.
     */
    private function duplicateResponse(
        AttendanceLog $existingLog,
        string $eventId
    ): array {
        $metadata = $this->getMetadata($existingLog);

        $identityVerified = (bool) (
            $metadata['identity_verified']
            ?? ($existingLog->result === 'verified')
        );

        $attendanceRecorded = (bool) (
            $metadata['attendance_recorded'] ?? false
        );

        return [
            'success' => false,
            'verified' => $identityVerified,
            'duplicate' => true,

            'attendance_recorded' => $attendanceRecorded,

            'action' => 'duplicate',
            'message' => 'This device event has already been processed.',

            'event_id' => $eventId,

            'device_id' => $metadata['device_id'] ?? null,
            'fingerprint_template_id' =>
                $metadata['fingerprint_template_id']
                ?? $existingLog->fingerprint_template_id
                ?? null,

            'classroom_number' =>
                $metadata['classroom_number'] ?? null,

            'student' => $metadata['student'] ?? null,
            'schedule' => $metadata['schedule'] ?? null,
            'attendance' => $metadata['attendance'] ?? null,

            'classroom_automation' =>
                $metadata['classroom_automation'] ?? null,
        ];
    }
}
