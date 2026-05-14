<?php

namespace App\solid\ocp\payment;

use App\solid\ocp\interface\MethodPayment;

class PayPal implements MethodPayment{

    public function process(float $amount)
    {
        echo "Processing PayPal payment of $$amount\n";
    }
}
