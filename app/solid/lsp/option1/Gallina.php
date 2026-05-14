<?php

namespace App\solid\lspd\option1;

use App\solid\lsp\option1\Ave;

class Gallina extends Ave {
    public function volar()
    {
        throw new \Exception("Las gallinas no pueden volar");
    }
}