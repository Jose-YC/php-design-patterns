<?php

namespace App\patterns\creational\abstractFactory\contracts;

interface PaymentAuthenticate {
    public function authenticate():string;
}