<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunicationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'channel',
        'recipient',
        'template_code',
        'subject',
        'message_preview',
        'provider',
        'status',
        'provider_response_code',
        'provider_response_body',
        'error_message',
        'attempts',
        'sent_at',
    ];

    protected $casts = [
        'attempts' => 'integer',
        'sent_at' => 'datetime',
    ];

    /**
     * Scope query to SMS logs.
     */
    public function scopeSms($query)
    {
        return $query->where('channel', 'sms');
    }

    /**
     * Scope query to Email logs.
     */
    public function scopeEmail($query)
    {
        return $query->where('channel', 'email');
    }

    /**
     * Scope query to Sent status.
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope query to Failed status.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Create a sanitized communication log entry.
     */
    public static function record(
        string $channel,
        string $recipient,
        string $status,
        string $provider,
        ?string $messagePreview = null,
        ?string $subject = null,
        ?string $templateCode = null,
        ?string $responseCode = null,
        ?string $responseBody = null,
        ?string $errorMessage = null,
        int $attempts = 1
    ): self {
        // Sanitize preview: truncate to 200 characters to prevent dumping excessive data
        $cleanPreview = $messagePreview ? mb_substr(strip_tags($messagePreview), 0, 200) : null;

        return static::create([
            'channel' => $channel,
            'recipient' => $recipient,
            'status' => $status,
            'provider' => $provider,
            'message_preview' => $cleanPreview,
            'subject' => $subject ? mb_substr($subject, 0, 255) : null,
            'template_code' => $templateCode,
            'provider_response_code' => $responseCode,
            'provider_response_body' => $responseBody ? mb_substr($responseBody, 0, 1000) : null,
            'error_message' => $errorMessage ? mb_substr($errorMessage, 0, 1000) : null,
            'attempts' => $attempts,
            'sent_at' => $status === 'sent' ? now() : null,
        ]);
    }
}
