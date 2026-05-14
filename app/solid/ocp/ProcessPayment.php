<?php

namespace App\solid\ocp;

use App\solid\ocp\interface\MethodPayment;

class ProcessPayment
{
    public function process(MethodPayment $paymentMethod, float $amount)
    {
        $paymentMethod->process($amount);
    }
}