<?php

namespace App\patterns\creational\prototype;

use App\patterns\creational\prototype\Clonable;

class User implements Clonable
{
    private string $name;
    private string $email;

    public function __construct(string $name, string $email)
    {
        $this->name = $name;
        $this->email = $email;
    }


    // Implementación del método clone() para crear una copia del objeto (Patron Prototype)
    public function clone(): Clonable
    {
        return new User($this->name, $this->email);
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}