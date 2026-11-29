<?php

namespace App\Services\Communication\Sms;

class MockSmsProvider implements SmsProviderInterface
{
    /**
     * @var array<int, array{to: string, message: string, options: array, timestamp: int}>
     */
    protected static array $sentMessages = [];

    protected bool $shouldFail = false;
    protected ?string $failureReason = null;

    public function send(string $to, string $message, array $options = []): SmsResponse
    {
        if ($this->shouldFail) {
            return SmsResponse::failure(
                $this->failureReason ?? 'Simulated provider failure',
                '500',
                json_encode(['error' => 'Simulated delivery failure'])
            );
        }

        $id = 'mock_' . uniqid();
        static::$sentMessages[] = [
            'id' => $id,
            'to' => $to,
            'message' => $message,
            'options' => $options,
            'timestamp' => time(),
        ];

        return SmsResponse::success($id, '200', json_encode(['status' => 'success', 'id' => $id]));
    }

    public function getName(): string
    {
        return 'mock';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function setFailure(bool $shouldFail, ?string $reason = null): void
    {
        $this->shouldFail = $shouldFail;
        $this->failureReason = $reason;
    }

    public static function getSentMessages(): array
    {
        return static::$sentMessages;
    }

    public static function count(): int
    {
        return count(static::$sentMessages);
    }

    public static function clear(): void
    {
        static::$sentMessages = [];
    }

    public static function hasSentTo(string $recipient): bool
    {
        foreach (static::$sentMessages as $msg) {
            if ($msg['to'] === $recipient) {
                return true;
            }
        }
        return false;
    }
}
