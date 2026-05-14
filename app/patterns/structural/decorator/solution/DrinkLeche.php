<?php

namespace App\patterns\structural\decorator\solution;
use App\patterns\structural\decorator\solution\decorator\DrinkDecorator;
class DrinkLeche extends DrinkDecorator {

    public function getDescription(): void
    {
        $this->drink->getDescription();
        echo "Agregando leche\n";
    }

    public function getCost(): float
    {
        return $this->drink->getCost() + 0.50;
    }
}