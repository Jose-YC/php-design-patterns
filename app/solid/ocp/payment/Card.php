<?php 

namespace App\solid\ocp\payment;

use App\solid\ocp\interface\MethodPayment;

class Card implements MethodPayment
{
    public function process(float $amount)
    {
        echo "Processing credit card payment of $$amount\n";
    }
}