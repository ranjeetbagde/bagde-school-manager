<?php

namespace App\Events\Communication;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FeeReminderTriggered
{
    use Dispatchable, SerializesModels;

    public string $studentName;
    public string $amount;
    public string $dueDate;
    public ?string $phone;
    public ?string $email;

    public function __construct(string $studentName, string $amount, string $dueDate, ?string $phone = null, ?string $email = null)
    {
        $this->studentName = $studentName;
        $this->amount = $amount;
        $this->dueDate = $dueDate;
        $this->phone = $phone;
        $this->email = $email;
    }
}
