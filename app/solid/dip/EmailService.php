<?php

namespace App\solid\dip;

use App\solid\dip\interface\Notifier;
use App\solid\dip\User;

class EmailService implements Notifier
{
    public function send(User $user, string $message): void
    {
        echo "\nSending email to: " . $user->getName() . " with message: $message\n";
    }
}