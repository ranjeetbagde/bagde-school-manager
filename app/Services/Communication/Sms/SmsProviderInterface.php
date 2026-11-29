<?php

namespace App\Services\Communication\Sms;

interface SmsProviderInterface
{
    /**
     * Send an SMS message to a mobile number.
     *
     * @param string $to Recipient phone number (e.g. Indian 10-digit or E.164 +91 format)
     * @param string $message Text content to deliver
     * @param array $options Additional metadata such as dlt_template_id, sender_id, variables
     * @return SmsResponse
     */
    public function send(string $to, string $message, array $options = []): SmsResponse;

    /**
     * Get the display name of the provider.
     */
    public function getName(): string;

    /**
     * Determine if this provider is properly configured with credentials.
     */
    public function isConfigured(): bool;
}
