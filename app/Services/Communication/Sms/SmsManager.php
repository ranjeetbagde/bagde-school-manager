<?php

namespace App\Services\Communication\Sms;

use App\Helpers\Qs;
use App\Models\CommunicationLog;
use App\Models\Setting;

class SmsManager
{
    protected static ?SmsProviderInterface $customDriver = null;

    /**
     * Set a custom provider instance (used primarily for tests).
     */
    public static function setDriver(?SmsProviderInterface $driver): void
    {
        static::$customDriver = $driver;
    }

    /**
     * Resolve the active SMS provider.
     */
    public function getProvider(): SmsProviderInterface
    {
        if (static::$customDriver !== null) {
            return static::$customDriver;
        }

        $driverName = Qs::getSetting('sms_provider') ?: 'log';

        return match ($driverName) {
            'mock' => new MockSmsProvider(),
            'msg91' => new Msg91SmsProvider(
                Qs::getSetting('sms_msg91_auth_key'),
                Qs::getSetting('sms_msg91_sender_id'),
                Qs::getSetting('sms_msg91_entity_id')
            ),
            default => new LogSmsProvider(),
        };
    }

    /**
     * Send SMS through the active provider and record communication log.
     */
    public function send(string $to, string $message, array $options = []): SmsResponse
    {
        $provider = $this->getProvider();
        $providerName = $provider->getName();

        $response = $provider->send($to, $message, $options);

        // Record delivery log
        CommunicationLog::record(
            channel: 'sms',
            recipient: $to,
            status: $response->isSuccess() ? 'sent' : 'failed',
            provider: $providerName,
            messagePreview: $message,
            templateCode: $options['template_code'] ?? null,
            responseCode: $response->getStatusCode(),
            responseBody: $response->getRawResponse(),
            errorMessage: $response->getErrorMessage(),
            attempts: 1
        );

        return $response;
    }
}
