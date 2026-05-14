<?php

namespace App\patterns\creational\factory\notification;

use App\patterns\creational\factory\interface\INotification;

class EmailNotification implements INotification {
    public function send(string $message)
    {
        echo "Enviando correo electrónico: $message\n";
    }
}