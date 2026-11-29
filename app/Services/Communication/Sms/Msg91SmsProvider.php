<?php

namespace App\Services\Communication\Sms;

use Illuminate\Support\Facades\Http;
use Throwable;

class Msg91SmsProvider implements SmsProviderInterface
{
    protected ?string $authKey;
    protected ?string $senderId;
    protected ?string $entityId;

    public function __construct(?string $authKey = null, ?string $senderId = null, ?string $entityId = null)
    {
        $this->authKey = $authKey;
        $this->senderId = $senderId;
        $this->entityId = $entityId;
    }

    public function send(string $to, string $message, array $options = []): SmsResponse
    {
        if (!$this->isConfigured()) {
            return SmsResponse::failure(
                'MSG91 provider is not configured. Missing Auth Key or Sender ID.',
                'CONFIG_ERROR'
            );
        }

        $dltTemplateId = $options['dlt_template_id'] ?? null;
        if (!$dltTemplateId) {
            return SmsResponse::failure(
                'Indian DLT regulations require a registered DLT Template ID for MSG91 flow dispatch.',
                'DLT_TEMPLATE_MISSING'
            );
        }

        // Normalize Indian Mobile Number
        $cleanedNumber = preg_replace('/[^0-9]/', '', $to);
        if (strlen($cleanedNumber) === 10) {
            $cleanedNumber = '91' . $cleanedNumber;
        }

        $payload = [
            'template_id' => $dltTemplateId,
            'short_url' => '0',
            'recipients' => [
                [
                    'mobiles' => $cleanedNumber,
                    'var1' => $options['variables']['student_name'] ?? '',
                    'var2' => $options['variables']['amount'] ?? ($options['variables']['date'] ?? ''),
                    'message' => $message,
                ]
            ],
        ];

        // Attach Entity ID and Sender ID if configured
        if ($this->senderId) {
            $payload['sender'] = $this->senderId;
        }

        try {
            $response = Http::withHeaders([
                'authkey' => $this->authKey,
                'content-type' => 'application/json',
            ])->timeout(8)->post('https://control.msg91.com/api/v5/flow/', $payload);

            $body = $response->body();
            $statusCode = (string) $response->status();

            if ($response->successful()) {
                $json = $response->json();
                $msgId = $json['message'] ?? ($json['request_id'] ?? 'msg91_' . uniqid());
                return SmsResponse::success($msgId, $statusCode, $body);
            }

            return SmsResponse::failure(
                'MSG91 API error: ' . ($response->json()['message'] ?? $response->reason()),
                $statusCode,
                $body
            );
        } catch (Throwable $e) {
            return SmsResponse::failure(
                'MSG91 dispatch exception: ' . $e->getMessage(),
                'CONNECTION_FAILED'
            );
        }
    }

    public function getName(): string
    {
        return 'msg91';
    }

    public function isConfigured(): bool
    {
        return !empty($this->authKey) && !empty($this->senderId);
    }

    public function getSenderId(): ?string
    {
        return $this->senderId;
    }

    public function getEntityId(): ?string
    {
        return $this->entityId;
    }
}
