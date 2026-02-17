<?php

namespace App\Sms;

use App\Sms\Drivers\LogSmsDriver;
use App\Sms\Drivers\TwilioSmsDriver;
use Illuminate\Support\Manager;
use Twilio\Rest\Client;

class SmsManager extends Manager
{
    public function getDefaultDriver()
    {
        return $this->config->get('sms.default', 'log');
    }

    protected function createLogDriver()
    {
        return new LogSmsDriver();
    }

    protected function createTwilioDriver()
    {
        $cfg = $this->config->get('sms.drivers.twilio');

        return new TwilioSmsDriver(
            client: new Client($cfg['sid'], $cfg['token']),
            from: $cfg['from'],
        );
    }
}
