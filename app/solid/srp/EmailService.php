<?php

namespace App\solid\srp;

class EmailService
{
    public function sendEmail(string $email, string $message): void
    {
        echo "\nSending email to: $email with message: $message\n";
    }
}