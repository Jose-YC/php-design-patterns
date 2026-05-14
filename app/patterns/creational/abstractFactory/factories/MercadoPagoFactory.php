<?php

namespace App\patterns\creational\abstractFactory\factories;

// Interfaces
use App\patterns\creational\abstractFactory\contracts\PaymentAuthenticate;
use App\patterns\creational\abstractFactory\contracts\PaymentProcessor;
use App\patterns\creational\abstractFactory\contracts\PaymentValidater;
use App\patterns\creational\abstractFactory\factories\interface\PaymentGetway;

// Implementations
use App\patterns\creational\abstractFactory\mercadoPago\MercadoPagoAuthenticate;
use App\patterns\creational\abstractFactory\mercadoPago\MercadoPagoProcessor;
use App\patterns\creational\abstractFactory\mercadoPago\MercadoPagoValidater;

class MercadoPagoFactory implements PaymentGetway {
    public function createPaymentAuthenticate(): PaymentAuthenticate {
        return new MercadoPagoAuthenticate();
    }

    public function createPaymentProcessor(): PaymentProcessor {
        return new MercadoPagoProcessor();
    }

    public function createPaymentValidater(): PaymentValidater {
        return new MercadoPagoValidater();
    }
}