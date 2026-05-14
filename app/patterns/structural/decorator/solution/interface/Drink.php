<?php

namespace App\patterns\structural\decorator\solution\interface;

interface Drink {

    public function getDescription(): void;

    public function getCost(): float;
}