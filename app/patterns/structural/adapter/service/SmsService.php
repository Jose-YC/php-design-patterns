<?php

namespace App\patterns\structural\adapter\service;

use App\patterns\structural\adapter\factori\interface\Notificate;

class SmsService
{
    public function sendSMS(string $message): void
    {
        // Implementation for sending SMS

        echo "Enviando SMS: $message\n";
    }
}