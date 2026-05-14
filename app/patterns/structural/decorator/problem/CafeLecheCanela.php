<?php

namespace App\patterns\structural\decorator\problem;

class CafeLecheCanela extends CafeLeche {
    
    public function getDescription()
    {
        echo "Preparando café con leche y canela\n";
    }

    public function getCost():float
    {
        return parent::getCost() + 0.25;
    }
}