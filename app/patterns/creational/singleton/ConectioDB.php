<?php

namespace App\patterns\creational\singleton;


class ConectioDB
{
    private static ?ConectioDB $instance = null;

    private function __construct()
    {

    }

    public static function getInstance(): ConectioDB
    {
        if (self::$instance === null) {
            self::$instance = new ConectioDB();
        }
        return self::$instance;
    }

    public function query(string $sql)
    {
        // Ejecutar la consulta SQL
        echo "Ejecutando consulta: $sql\n";
    }
}