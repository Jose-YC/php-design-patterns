<?php

namespace App\patterns\structural\adapter\adapter;

use App\patterns\structural\adapter\factori\interface\Notificate;
use App\patterns\structural\adapter\service\EmailService;

class EmailAdapter implements Notificate
{
    private EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function send(string $message): void
    {
        $this->emailService->sendEmail($message);
    }
}