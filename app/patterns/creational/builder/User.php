<?php

namespace App\patterns\creational\builder;

class User
{
    private ?string $name;
    private ?string $email;
    private ?string $phone;
    private ?string $address;
    private ?string $password;

    public function __construct(?string $name, ?string $email, ?string $phone, ?string $address, ?string $password)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->password = $password;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getPassword(): string
    {
        return $this->password;
    }



    
}