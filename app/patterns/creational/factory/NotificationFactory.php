<?php

namespace App\patterns\creational\factory;

use App\patterns\creational\factory\interface\INotification;
use App\patterns\creational\factory\notification\EmailNotification;
use App\patterns\creational\factory\notification\SMSNotification;

class NotificationFactory {
    public static function create(string $type): INotification {
        switch ($type) {
            case 'email':
                return new EmailNotification();
            case 'sms':
                return new SMSNotification();
            default:
                throw new \Exception("Tipo de notificación no soportado");
        }
    }
}