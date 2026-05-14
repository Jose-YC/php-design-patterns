<?php

namespace App\patterns\structural\decorator\solution;

use App\patterns\structural\decorator\solution\interface\Drink;

class DrinklSimple implements Drink {

    public function getDescription(): void
    {
        echo "Preparando café simple\n";
    }

    public function getCost():float
    {
        return 2.00;
    }
}