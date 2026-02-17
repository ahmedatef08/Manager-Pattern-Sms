<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Sms\SmsManager;
use App\Models\User;
class SendLoginSms
{
    public function __construct(private SmsManager $sms)
    {
    }

    public function handle(Login $event): void
    {
        /** @var User $user */
        $user = $event->user;

        if ($user->phone) {
            $this->sms->send($user->phone, 'You have successfully logged in!');
        }
    }
}
