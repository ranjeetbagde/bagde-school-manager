<?php

namespace App\Events\Communication;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptGenerated
{
    use Dispatchable, SerializesModels;

    public string $studentName;
    public string $receiptNo;
    public string $amount;
    public ?string $phone;
    public ?string $email;

    public function __construct(string $studentName, string $receiptNo, string $amount, ?string $phone = null, ?string $email = null)
    {
        $this->studentName = $studentName;
        $this->receiptNo = $receiptNo;
        $this->amount = $amount;
        $this->phone = $phone;
        $this->email = $email;
    }
}
