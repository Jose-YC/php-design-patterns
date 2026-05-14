<?php

namespace App\solid\dip\interface;

use App\solid\dip\User;

interface Notifier {
    public function send(User $user, string $message);
}