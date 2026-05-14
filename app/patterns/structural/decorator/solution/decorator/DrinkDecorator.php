<?php

namespace App\patterns\structural\decorator\solution\decorator;

use App\patterns\structural\decorator\solution\interface\Drink;

abstract class DrinkDecorator implements Drink {

    protected Drink $drink;

    public function __construct(Drink $drink)
    {
        $this->drink = $drink;
    }
}