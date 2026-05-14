<?php

namespace App\patterns\structural\decorator\problem;

class Cafe {

    public function getDescription()
    {
        echo "Preparando café\n";
    }

    public function getCost():float
    {
        return 1.00;
    }
}