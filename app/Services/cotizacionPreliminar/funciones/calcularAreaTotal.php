<?php

namespace App\Services\cotizacionPreliminar\funciones;

use Illuminate\Http\Request;

class calcularAreaTotal
{
    public function calcularAreaTotal(float $alto, float $ancho, float $cantidad)
    {
        return $alto * $ancho * $cantidad;
    }
}
