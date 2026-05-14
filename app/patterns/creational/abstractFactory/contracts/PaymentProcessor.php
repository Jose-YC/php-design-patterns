<?php

namespace App\patterns\creational\abstractFactory\contracts;

interface PaymentProcessor {
    public function initiatePayment(float $amount):string;
}