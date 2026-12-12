<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class totalBarras
{
    public function totalBarras(float $lineales)
    {
        return $lineales / 235;
    }
}
