<?php

namespace App\patterns\creational\abstractFactory\mercadoPago;

use App\patterns\creational\abstractFactory\contracts\PaymentAuthenticate;

class MercadoPagoAuthenticate implements PaymentAuthenticate  {
    public function authenticate(): string
    {
        // Lógica de autenticación específica de MercadoPago
        echo "Autenticación exitosa con MercadoPago\n";
        return "Autenticación exitosa con MercadoPago";
    }
}