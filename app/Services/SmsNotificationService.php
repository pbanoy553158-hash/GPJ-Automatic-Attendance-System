<?php

namespace App\Services;

use App\Jobs\SendSmsNotification;
use App\Models\Attendance;
use App\Models\SmsNotification;
use App\Models\SmsTemplate;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SmsNotificationService
{
    /**
     * Queue SMS notifications for all active guardians
     * who have given SMS consent.
     */
    public function queueForAttendance(
        Attendance $attendance,
        string $eventType
    ): int {
        if (!$this->isSmsEnabled()) {
            return 0;
        }

        $student = $attendance->student;

        if (!$student) {
            return 0;
        }

        $template = SmsTemplate::query()
            ->where('event_type', $eventType)
            ->where('is_enabled', true)
            ->first();

        if (!$template) {
            return 0;
        }

        $guardians = $student->guardians()
            ->where('guardians.is_active', true)
            ->where('guardians.sms_consent', true)
            ->get();

        $queuedCount = 0;

        foreach ($guardians as $guardian) {
            $recipient = $this->normalizePhilippineNumber(
                $guardian->contact_number
            );

            if (!$recipient) {
                continue;
            }

            $message = $this->buildMessage(
                $template->message,
                $student,
                $attendance,
                $eventType
            );

            $notification = SmsNotification::firstOrCreate(
                [
                    'attendance_id' => $attendance->id,
                    'guardian_id' => $guardian->id,
                    'event_type' => $eventType,
                ],
                [
                    'student_id' => $student->id,
                    'recipient' => $recipient,
                    'message' => $message,
                    'provider' => 'semaphore',
                    'status' => 'pending',
                    'retry_count' => 0,
                ]
            );

            // Prevent duplicate notification records and dispatches.
            if (!$notification->wasRecentlyCreated) {
                continue;
            }

            $notificationId = $notification->id;

            // Dispatch after the attendance transaction commits.
            DB::afterCommit(function () use ($notificationId) {
                SendSmsNotification::dispatch($notificationId);
            });

            $queuedCount++;
        }

        return $queuedCount;
    }

    /**
     * Check both environment and database SMS settings.
     */
    private function isSmsEnabled(): bool
    {
        if (!config('services.sms.enabled', false)) {
            return false;
        }

        $databaseSetting = DB::table('settings')
            ->where('key', 'sms_enabled')
            ->value('value');

        return (string) $databaseSetting === '1';
    }

    /**
     * Build the SMS message using actual student and attendance data.
     */
    private function buildMessage(
        string $template,
        $student,
        Attendance $attendance,
        string $eventType
    ): string {
        $studentName = trim(implode(' ', array_filter([
            $student->first_name,
            $student->middle_name,
            $student->last_name,
        ])));

        $eventTime = $eventType === 'time_out'
            ? $attendance->time_out
            : $attendance->time_in;

        $formattedTime = $this->formatTime($eventTime);

        $formattedDate = $this->formatDate(
            $attendance->attendance_date
        );

        return str_replace(
            [
                '{student_name}',
                '{student_id}',
                '{time}',
                '{date}',
                '{status}',
            ],
            [
                $studentName,
                $student->student_id,
                $formattedTime,
                $formattedDate,
                ucfirst(str_replace('_', ' ', $eventType)),
            ],
            $template
        );
    }

    /**
     * Format a time value safely.
     */
    private function formatTime($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            return $value instanceof \DateTimeInterface
                ? $value->format('g:i A')
                : Carbon::parse($value, 'Asia/Manila')->format('g:i A');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }

    /**
     * Format an attendance date safely.
     */
    private function formatDate($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            return $value instanceof \DateTimeInterface
                ? $value->format('F d, Y')
                : Carbon::parse($value, 'Asia/Manila')->format('F d, Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }

    /**
     * Normalize Philippine mobile numbers.
     *
     * Supported formats:
     * 09171234567
     * 9171234567
     * +639171234567
     * 639171234567
     *
     * Returns international format without the plus sign.
     */
    private function normalizePhilippineNumber(
        ?string $number
    ): ?string {
        if (!$number) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $number);

        if (
            strlen($digits) === 11 &&
            str_starts_with($digits, '09')
        ) {
            $digits = '63' . substr($digits, 1);
        } elseif (
            strlen($digits) === 10 &&
            str_starts_with($digits, '9')
        ) {
            $digits = '63' . $digits;
        }

        if (
            strlen($digits) !== 12 ||
            !str_starts_with($digits, '639')
        ) {
            return null;
        }

        return $digits;
    }
}
