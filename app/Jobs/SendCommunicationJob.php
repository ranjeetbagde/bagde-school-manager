<?php

namespace App\Jobs;

use App\Models\CommunicationLog;
use App\Services\Communication\Email\EmailService;
use App\Services\Communication\Sms\SmsManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendCommunicationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var array<int, int>
     */
    public $backoff = [10, 30, 60];

    public string $channel;
    public string $recipient;
    public ?string $subject;
    public string $message;
    public ?string $templateCode;
    public array $options;

    public function __construct(
        string $channel,
        string $recipient,
        string $message,
        ?string $subject = null,
        ?string $templateCode = null,
        array $options = []
    ) {
        $this->channel = $channel;
        $this->recipient = $recipient;
        $this->message = $message;
        $this->subject = $subject;
        $this->templateCode = $templateCode;
        $this->options = $options;
    }

    /**
     * Execute the job.
     */
    public function handle(SmsManager $smsManager, EmailService $emailService): void
    {
        if ($this->channel === 'sms') {
            $options = array_merge($this->options, [
                'template_code' => $this->templateCode,
            ]);

            $response = $smsManager->send($this->recipient, $this->message, $options);

            if (!$response->isSuccess() && $this->attempts() < $this->tries) {
                $this->release($this->backoff[$this->attempts() - 1] ?? 30);
            }
        } elseif ($this->channel === 'email') {
            $success = $emailService->sendRaw(
                $this->recipient,
                $this->subject ?? 'School Notification',
                $this->message,
                $this->templateCode
            );

            if (!$success && $this->attempts() < $this->tries) {
                $this->release($this->backoff[$this->attempts() - 1] ?? 30);
            }
        }
    }

    /**
     * Handle a job failure after exceeding retry limit.
     */
    public function failed(Throwable $exception): void
    {
        CommunicationLog::record(
            channel: $this->channel,
            recipient: $this->recipient,
            status: 'failed',
            provider: $this->channel === 'sms' ? 'sms_provider' : 'smtp',
            messagePreview: $this->message,
            subject: $this->subject,
            templateCode: $this->templateCode,
            responseCode: 'MAX_RETRIES_EXCEEDED',
            errorMessage: 'Exceeded retry attempts (' . $this->tries . '): ' . $exception->getMessage(),
            attempts: $this->attempts()
        );
    }
}
