<?php

namespace App\Services\cotizacionPreliminar\funciones;

use Illuminate\Http\Request;

class calcularArea
{
    public function calcularArea(float $alto, float $ancho)
    {
        return $alto * $ancho;
    }
}
