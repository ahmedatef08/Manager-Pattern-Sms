<?php

namespace App\Sms\Drivers;

use App\Sms\Contracts\SmsDriver;
use Twilio\Rest\Client;

class TwilioSmsDriver implements SmsDriver
{
    public function __construct(
        private readonly Client $client,
        private readonly string $from,
    ) {}

    public function send(string $to, string $message): void
    {
        $this->client->messages->create($to, [ // messages->create bst5dmha m3 twilio client
            'from' => $this->from,
            'body' => $message,
        ]);
    }
}
