<?php

namespace App\Services\Communication\Sms;

class SmsResponse
{
    protected bool $success;
    protected ?string $messageId;
    protected ?string $statusCode;
    protected ?string $rawResponse;
    protected ?string $errorMessage;

    public function __construct(
        bool $success,
        ?string $messageId = null,
        ?string $statusCode = null,
        ?string $rawResponse = null,
        ?string $errorMessage = null
    ) {
        $this->success = $success;
        $this->messageId = $messageId;
        $this->statusCode = $statusCode;
        $this->rawResponse = $rawResponse;
        $this->errorMessage = $errorMessage;
    }

    public static function success(?string $messageId = null, ?string $statusCode = '200', ?string $rawResponse = null): self
    {
        return new self(true, $messageId, $statusCode, $rawResponse, null);
    }

    public static function failure(string $errorMessage, ?string $statusCode = null, ?string $rawResponse = null): self
    {
        return new self(false, null, $statusCode, $rawResponse, $errorMessage);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getMessageId(): ?string
    {
        return $this->messageId;
    }

    public function getStatusCode(): ?string
    {
        return $this->statusCode;
    }

    public function getRawResponse(): ?string
    {
        return $this->rawResponse;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }
}
