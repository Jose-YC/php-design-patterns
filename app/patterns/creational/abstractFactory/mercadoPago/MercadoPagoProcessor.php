<?php

namespace App\patterns\creational\abstractFactory\mercadoPago;
use App\patterns\creational\abstractFactory\contracts\PaymentProcessor;

class MercadoPagoProcessor implements PaymentProcessor {
   

    public function initiatePayment(float $amount): string
    {
        // Lógica de procesamiento de pago específica de MercadoPago
        echo "Procesando pago de $$amount con MercadoPago\n";
        return "Procesando pago de $$amount con MercadoPago";
    }
}