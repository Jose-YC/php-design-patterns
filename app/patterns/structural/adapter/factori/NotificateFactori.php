<?php

namespace App\patterns\structural\adapter\factori;

use App\patterns\structural\adapter\adapter\EmailAdapter;
use App\patterns\structural\adapter\adapter\SmsAdapter;
use App\patterns\structural\adapter\factori\interface\Notificate;
use App\patterns\structural\adapter\service\EmailService;
use App\patterns\structural\adapter\service\SmsService;
use InvalidArgumentException;

class NotificateFactori
{
    public static function create(string $type): Notificate
    {
        return match ($type) {
            'email' => new EmailAdapter(new EmailService()),
            'sms' => new SmsAdapter(new SmsService()),
            default => throw new InvalidArgumentException("Tipo de notificación no soportado: $type"),
        };
    }
}