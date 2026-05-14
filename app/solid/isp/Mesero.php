<?php

namespace App\solid\isp;

use App\solid\isp\interface\IMesero;

class Mesero implements IMesero {

    public function tomarOrden()
    {
        echo "El mesero está tomando la orden\n";
    }

    public function servirComida()
    {
        echo "El mesero está sirviendo la comida\n";
    }

    public function limpiarMesa()
    {
        echo "El mesero está limpiando la mesa\n";
    }
}