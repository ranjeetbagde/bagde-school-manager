<?php

namespace App\Services\Communication;

use App\Helpers\Qs;
use App\Jobs\SendCommunicationJob;
use App\Models\NotificationTemplate;
use App\Services\Communication\Email\EmailService;
use App\Services\Communication\Sms\SmsManager;
use App\Services\Communication\Sms\SmsResponse;
use Illuminate\Support\Facades\RateLimiter;

class CommunicationService
{
    protected SmsManager $smsManager;
    protected EmailService $emailService;

    public function __construct(?SmsManager $smsManager = null, ?EmailService $emailService = null)
    {
        $this->smsManager = $smsManager ?? new SmsManager();
        $this->emailService = $emailService ?? new EmailService();
    }

    /**
     * Dispatch a notification using a registered template.
     *
     * @param string $templateCode Registered template key (e.g. attendance_absent)
     * @param ?string $recipientPhone Mobile number for SMS
     * @param ?string $recipientEmail Email address for Email
     * @param array $variables Key-value pairs for placeholders
     * @param ?string $preferredChannel Force 'sms', 'email', or allow template default
     * @param bool $queued Whether to enqueue via SendCommunicationJob
     * @return array Status report of dispatches
     */
    public function dispatchTemplateNotification(
        string $templateCode,
        ?string $recipientPhone = null,
        ?string $recipientEmail = null,
        array $variables = [],
        ?string $preferredChannel = null,
        bool $queued = false
    ): array {
        $template = NotificationTemplate::where('code', $templateCode)->where('is_active', true)->first();

        if (!$template) {
            return [
                'success' => false,
                'error' => "Notification template '{$templateCode}' not found or inactive.",
            ];
        }

        // Auto-inject common institutional variables
        $variables['school_name'] = $variables['school_name'] ?? Qs::getSystemName();
        $variables['current_session'] = $variables['current_session'] ?? Qs::getCurrentSession();

        $renderedBody = $template->renderBody($variables);
        $renderedSubject = $template->renderSubject($variables);

        $channels = [];
        $channelSetting = $preferredChannel ?? $template->channel;

        if (in_array($channelSetting, ['sms', 'both']) && !empty($recipientPhone)) {
            $channels[] = 'sms';
        }
        if (in_array($channelSetting, ['email', 'both']) && !empty($recipientEmail)) {
            $channels[] = 'email';
        }

        $results = [];

        foreach ($channels as $ch) {
            if ($ch === 'sms') {
                $options = [
                    'dlt_template_id' => $template->dlt_template_id,
                    'sender_id' => Qs::getSetting('sms_msg91_sender_id'),
                    'template_code' => $template->code,
                    'variables' => $variables,
                ];

                if ($queued) {
                    SendCommunicationJob::dispatch('sms', $recipientPhone, $renderedBody, null, $template->code, $options);
                    $results['sms'] = 'queued';
                } else {
                    $response = $this->smsManager->send($recipientPhone, $renderedBody, $options);
                    $results['sms'] = $response->isSuccess() ? 'sent' : 'failed';
                    $results['sms_response'] = $response;
                }
            } elseif ($ch === 'email') {
                if ($queued) {
                    SendCommunicationJob::dispatch('email', $recipientEmail, $renderedBody, $renderedSubject, $template->code);
                    $results['email'] = 'queued';
                } else {
                    $success = $this->emailService->sendRaw($recipientEmail, $renderedSubject, $renderedBody, $template->code);
                    $results['email'] = $success ? 'sent' : 'failed';
                }
            }
        }

        return [
            'success' => true,
            'template' => $template->code,
            'results' => $results,
        ];
    }

    /**
     * Send a rate-limited test SMS with explicit confirmation.
     */
    public function sendTestSms(string $phone, string $message): SmsResponse
    {
        $limiterKey = 'test-sms:' . auth()->id();

        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            $seconds = RateLimiter::availableIn($limiterKey);
            return SmsResponse::failure(
                "Test SMS rate limit reached. Please wait {$seconds} seconds before attempting another test.",
                'RATE_LIMITED'
            );
        }

        RateLimiter::hit($limiterKey, 300); // 5 attempts per 5 minutes

        return $this->smsManager->send($phone, $message, [
            'template_code' => 'test_sms',
            'dlt_template_id' => Qs::getSetting('sms_test_dlt_template_id') ?: 'TEST_DLT_001',
        ]);
    }

    /**
     * Send a rate-limited test Email with explicit confirmation.
     */
    public function sendTestEmail(string $email, string $subject, string $body): bool
    {
        $limiterKey = 'test-email:' . auth()->id();

        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return false;
        }

        RateLimiter::hit($limiterKey, 300);

        return $this->emailService->sendRaw($email, $subject, $body, 'test_email');
    }
}
