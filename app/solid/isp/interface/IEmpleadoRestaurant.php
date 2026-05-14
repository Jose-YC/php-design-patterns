<?php

namespace App\solid\isp\interface;

// esta interfaz es demasiado grande y no todos los empleados de un restaurante necesitan implementar todos los métodos, lo que viola el principio de segregación de interfaces (ISP)

interface IEmpleadoRestaurant {
    public function tomarOrden();
    public function prepararComida();
    public function servirComida();
    public function limpiarMesa();
}