<?php

namespace App\Events\Communication;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceMarkedAbsent
{
    use Dispatchable, SerializesModels;

    public string $studentName;
    public string $date;
    public ?string $phone;
    public ?string $email;
    public array $extra;

    public function __construct(string $studentName, string $date, ?string $phone = null, ?string $email = null, array $extra = [])
    {
        $this->studentName = $studentName;
        $this->date = $date;
        $this->phone = $phone;
        $this->email = $email;
        $this->extra = $extra;
    }
}
