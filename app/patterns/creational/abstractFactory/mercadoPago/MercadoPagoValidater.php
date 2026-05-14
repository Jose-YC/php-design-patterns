<?php

namespace App\patterns\creational\abstractFactory\mercadoPago;

use App\patterns\creational\abstractFactory\contracts\PaymentValidater;

class MercadoPagoValidater implements PaymentValidater {
    public function validatePayment(string $transactionId): string
    {
        // Lógica de validación específica de MercadoPago
        echo "Validación exitosa para la transacción: $transactionId\n";
        return "Validación exitosa para la transacción: " . $transactionId;
    }
}