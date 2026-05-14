<?php

namespace App\solid\ocp\interface;

interface MethodPayment
{
    public function process(float $amount);
}