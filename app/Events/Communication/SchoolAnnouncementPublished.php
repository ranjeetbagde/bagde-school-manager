<?php

namespace App\Events\Communication;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SchoolAnnouncementPublished
{
    use Dispatchable, SerializesModels;

    public string $title;
    public string $message;
    public array $recipients;

    public function __construct(string $title, string $message, array $recipients = [])
    {
        $this->title = $title;
        $this->message = $message;
        $this->recipients = $recipients;
    }
}
