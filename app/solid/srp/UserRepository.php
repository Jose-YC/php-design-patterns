<?php

namespace App\solid\srp;

use App\solid\srp\User;

class UserRepository
{
    public function save(User $user): void
    {
        echo "\nSaving user: {$user->getName()} with email: {$user->getEmail()}\n";
    }
}