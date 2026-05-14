<?php

namespace App\patterns\creational\abstractFactory\contracts;

interface PaymentValidater {
    public function validatePayment(string $transactionId): string;
}