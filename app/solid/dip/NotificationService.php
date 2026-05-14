<?php

namespace App\solid\dip;

use App\solid\dip\interface\Notifier;

class NotificationService {
    private Notifier $service;

    public function __construct(Notifier $service)
    {
        $this->service = $service;
    }


    public function send(User $user, string $message)
    {
        // Lógica para enviar un SMS
        $this->service->send($user, $message); // Simulamos el envío
    }
}
