<?php

namespace App\Events\Communication;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PasswordResetRequested
{
    use Dispatchable, SerializesModels;

    public string $userName;
    public string $resetCode;
    public ?string $phone;
    public ?string $email;

    public function __construct(string $userName, string $resetCode, ?string $phone = null, ?string $email = null)
    {
        $this->userName = $userName;
        $this->resetCode = $resetCode;
        $this->phone = $phone;
        $this->email = $email;
    }
}
