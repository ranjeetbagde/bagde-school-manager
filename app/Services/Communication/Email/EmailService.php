<?php

namespace App\Services\Communication\Email;

use App\Helpers\Qs;
use App\Models\CommunicationLog;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailService
{
    /**
     * Apply runtime SMTP configuration from application settings.
     */
    public function configureTransport(): void
    {
        $host = Qs::getSetting('mail_host');
        $port = Qs::getSetting('mail_port');
        $username = Qs::getSetting('mail_username');
        $password = Qs::getSetting('mail_password');
        $encryption = Qs::getSetting('mail_encryption');
        $fromAddress = Qs::getSetting('mail_from_address') ?: config('mail.from.address');
        $fromName = Qs::getSetting('mail_from_name') ?: config('mail.from.name', 'Bagde School Manager');

        if ($host) {
            Config::set('mail.mailers.smtp.host', $host);
        }
        if ($port) {
            Config::set('mail.mailers.smtp.port', (int) $port);
        }
        if ($encryption) {
            Config::set('mail.mailers.smtp.encryption', $encryption === 'none' ? null : $encryption);
        }
        if ($username) {
            Config::set('mail.mailers.smtp.username', $username);
        }
        if ($password) {
            Config::set('mail.mailers.smtp.password', $password);
        }
        if ($fromAddress) {
            Config::set('mail.from.address', $fromAddress);
            Config::set('mail.from.name', $fromName);
        }
    }

    /**
     * Send an email with raw subject and body.
     */
    public function sendRaw(string $to, string $subject, string $body, ?string $templateCode = null): bool
    {
        $this->configureTransport();

        try {
            Mail::raw($body, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });

            CommunicationLog::record(
                channel: 'email',
                recipient: $to,
                status: 'sent',
                provider: 'smtp',
                messagePreview: $body,
                subject: $subject,
                templateCode: $templateCode,
                responseCode: '250',
                attempts: 1
            );

            return true;
        } catch (Throwable $e) {
            CommunicationLog::record(
                channel: 'email',
                recipient: $to,
                status: 'failed',
                provider: 'smtp',
                messagePreview: $body,
                subject: $subject,
                templateCode: $templateCode,
                responseCode: '500',
                errorMessage: $e->getMessage(),
                attempts: 1
            );

            return false;
        }
    }

    /**
     * Mask sensitive credentials for safe display in interfaces.
     */
    public static function maskSecret(?string $secret, int $visible = 2): string
    {
        if (empty($secret)) {
            return '';
        }
        $len = strlen($secret);
        if ($len <= 4) {
            return str_repeat('•', 8);
        }
        return substr($secret, 0, $visible) . str_repeat('•', max(6, $len - $visible - 2)) . substr($secret, -2);
    }
}
