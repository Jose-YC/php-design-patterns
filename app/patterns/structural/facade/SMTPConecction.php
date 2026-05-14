<?php

namespace App\patterns\structural\facade;

class SMTPConecction
{
    public string $connection;

    public function __construct()
    {
        echo "Creando conexión SMTP...\n";
    }

    public function authenticate($username, $password):void
    {
        echo "Autenticando con usuario '$username'...\n";
        $this->connection = "Conexión autenticada con $username";
    }

    public function getConection(): string
    {
        return $this->connection;
    }
}