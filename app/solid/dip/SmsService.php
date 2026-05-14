<?php 

namespace App\solid\dip;

use App\solid\dip\interface\Notifier;

class SmsService implements Notifier
{
    public function send(User $user, string $message): void
    {
        echo "\nSending SMS to: " . $user->getName() . " with message: $message\n";
    }
}