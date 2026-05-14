<?php


namespace App\patterns\creational\factory\notification;

use App\patterns\creational\factory\interface\INotification;

class SMSNotification implements INotification {
    public function send(string $message)
    {
        echo "Enviando SMS: $message\n";
    }
}