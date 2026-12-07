<?php

namespace App\Jobs;

use App\Models\SmsNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class SendSmsNotification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public array $backoff = [30, 120, 300];

    public int $timeout = 30;

    public function __construct(
        public int $notificationId
    ) {
    }

    public function handle(): void
    {
        $notification = SmsNotification::find(
            $this->notificationId
        );

        if (!$notification) {
            return;
        }

        if (in_array($notification->status, ['sent', 'delivered'], true)) {
            return;
        }

        if (!config('services.sms.enabled', false)) {
            return;
        }

        $apiKey = config('services.sms.semaphore.api_key');

        if (!$apiKey) {
            throw new RuntimeException(
                'Semaphore API key is not configured.'
            );
        }

        $payload = [
            'apikey' => $apiKey,
            'number' => $notification->recipient,
            'message' => $notification->message,
        ];

        $senderName = config(
            'services.sms.semaphore.sender_name'
        );

        if ($senderName) {
            $payload['sendername'] = $senderName;
        }

        $response = Http::asForm()
            ->timeout(
                (int) config('services.sms.semaphore.timeout', 15)
            )
            ->post(
                config(
                    'services.sms.semaphore.url',
                    'https://api.semaphore.co/api/v4/messages'
                ),
                $payload
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Semaphore HTTP error: ' . $response->status()
            );
        }

        $responseData = $response->json();

        $messageData = is_array($responseData)
            && array_is_list($responseData)
            ? ($responseData[0] ?? [])
            : $responseData;

        if (!is_array($messageData)) {
            throw new RuntimeException(
                'Invalid Semaphore response.'
            );
        }

        $providerStatus = strtolower(
            (string) ($messageData['status'] ?? '')
        );

        $status = match ($providerStatus) {
            'sent' => 'sent',
            'failed', 'refunded' => 'failed',
            'queued', 'pending' => 'pending',
            default => 'pending',
        };

        $notification->update([
            'provider' => 'semaphore',
            'provider_message_id' =>
                $messageData['message_id']
                ?? $messageData['id']
                ?? $notification->provider_message_id,
            'status' => $status,
            'sent_at' => $status === 'sent'
                ? now(config('app.timezone', 'Asia/Manila'))
                : $notification->sent_at,
            'gateway_response' => json_encode(
                $responseData,
                JSON_UNESCAPED_UNICODE
            ),
        ]);

        if ($status === 'failed') {
            throw new RuntimeException(
                'Semaphore rejected the SMS.'
            );
        }
    }

    /**
     * Handle permanently failed queue jobs.
     */
    public function failed(?Throwable $exception): void
    {
        $notification = SmsNotification::find(
            $this->notificationId
        );

        if (!$notification) {
            return;
        }

        $notification->update([
            'status' => 'failed',
            'gateway_response' => json_encode([
                'error' => $exception?->getMessage()
                    ?? 'SMS sending failed.',
            ]),
        ]);
    }
}
