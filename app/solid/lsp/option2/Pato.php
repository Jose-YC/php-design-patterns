<?php

namespace App\solid\lsp\option2;

use App\solid\lsp\option2\interface\AveVoladora;
use App\solid\lsp\option2\Ave;

class Pato extends Ave implements AveVoladora {
    public function volar()
    {
        echo "El pato está volando\n";
    }
}