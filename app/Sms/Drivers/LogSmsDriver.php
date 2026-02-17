<?php

namespace App\Sms\Drivers;

use App\Sms\Contracts\SmsDriver;
use Illuminate\Support\Facades\Log;

class LogSmsDriver implements SmsDriver
{
    public function send(string $to , string $message)
    {
        Log::info("Sending SMS to {$to} with message: {$message}");
    }
}
