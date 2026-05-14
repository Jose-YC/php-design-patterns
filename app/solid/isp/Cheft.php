<?php

namespace App\solid\isp;

use App\solid\isp\interface\ICheft;

class Cheft implements ICheft {

    public function prepararComida()
    {
        echo "El chef está preparando la comida\n";
    }
}