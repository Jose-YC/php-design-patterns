<?php

namespace App\patterns\creational\factory\interface;

interface INotification {
    public function send(string $message);
}