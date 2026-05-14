<?php

namespace App\patterns\structural\decorator\problem;

class CafeLeche extends Cafe {
    
    public function getDescription()
    {
        echo "Preparando café con leche\n";
    }

    public function getCost():float
    {
        return parent::getCost() + 0.50;
    }
}