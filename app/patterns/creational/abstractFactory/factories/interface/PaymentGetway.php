<?php

namespace App\patterns\creational\abstractFactory\factories\interface;

use App\patterns\creational\abstractFactory\contracts\PaymentAuthenticate;
use App\patterns\creational\abstractFactory\contracts\PaymentProcessor;
use App\patterns\creational\abstractFactory\contracts\PaymentValidater;

interface PaymentGetway {
    public function createPaymentAuthenticate(): PaymentAuthenticate;
    public function createPaymentProcessor(): PaymentProcessor;
    public function createPaymentValidater(): PaymentValidater;
}