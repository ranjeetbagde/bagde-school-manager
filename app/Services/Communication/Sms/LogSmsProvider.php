<?php

namespace App\Services\Communication\Sms;

use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProviderInterface
{
    public function send(string $to, string $message, array $options = []): SmsResponse
    {
        Log::info('[SMS LOG DRIVER] Dispatched SMS', [
            'to' => $to,
            'message' => $message,
            'dlt_template_id' => $options['dlt_template_id'] ?? null,
            'sender_id' => $options['sender_id'] ?? null,
        ]);

        $mockId = 'log_' . bin2hex(random_bytes(6));
        return SmsResponse::success($mockId, '200', 'Dispatched to application log');
    }

    public function getName(): string
    {
        return 'log';
    }

    public function isConfigured(): bool
    {
        return true;
    }
}
