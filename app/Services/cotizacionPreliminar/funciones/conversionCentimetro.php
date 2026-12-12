<?php

namespace App\Services\cotizacionPreliminar\funciones;

use Illuminate\Http\Request;

class conversionCentimetro
{
    public function convertirCentimetros(float $alto, float $ancho)
    {
        $altoCM = $alto * 100;
        $anchoCM = $ancho * 100;

        return [
            "Alto_CM" => $altoCM,
            "Ancho_CM" => $anchoCM
        ];
    }
}
