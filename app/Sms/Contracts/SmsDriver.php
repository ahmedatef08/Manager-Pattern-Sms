<?php

namespace App\Sms\Contracts;

interface SmsDriver
{
    public function send(string $to , string $message);
}
