<?php

namespace App\solid\lspd\option2;

use App\solid\lsp\option2\Ave;

class Gallina extends Ave {
    public function volar()
    {
        throw new \Exception("Las gallinas no pueden volar");
    }
}