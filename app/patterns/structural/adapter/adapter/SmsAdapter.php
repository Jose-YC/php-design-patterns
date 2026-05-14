<?php


namespace App\patterns\structural\adapter\adapter;

use App\patterns\structural\adapter\factori\interface\Notificate;
use App\patterns\structural\adapter\service\SmsService;

class SmsAdapter implements Notificate
{
    private SmsService $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function send(string $message): void
    {
        $this->smsService->sendSMS($message);
    }
}