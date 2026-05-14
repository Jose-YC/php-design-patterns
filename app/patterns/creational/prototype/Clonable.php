<?php

namespace App\patterns\creational\prototype;

interface Clonable
{
    public function clone(): Clonable;
}