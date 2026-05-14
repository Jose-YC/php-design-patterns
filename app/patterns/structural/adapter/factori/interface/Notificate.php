<?php

namespace App\patterns\structural\adapter\factori\interface;

interface Notificate
{
    public function send(string $message): void;
}