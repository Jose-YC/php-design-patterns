<?php

namespace App\patterns\structural\adapter\service;

class EmailService
{
    public function sendEmail(string $message): void
    {
        // Implementation for sending email

        echo "Enviando email: $message\n";
    }
}