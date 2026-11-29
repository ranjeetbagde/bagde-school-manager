<?php

namespace App\Events\Communication;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdmissionConfirmed
{
    use Dispatchable, SerializesModels;

    public string $studentName;
    public string $admissionNo;
    public string $className;
    public ?string $phone;
    public ?string $email;

    public function __construct(string $studentName, string $admissionNo, string $className, ?string $phone = null, ?string $email = null)
    {
        $this->studentName = $studentName;
        $this->admissionNo = $admissionNo;
        $this->className = $className;
        $this->phone = $phone;
        $this->email = $email;
    }
}
