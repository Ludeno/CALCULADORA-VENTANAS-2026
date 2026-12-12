<?php

namespace app\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class rodamientos
{
    public function rodamientos(float $cantidadHojas)
    {
        switch ($cantidadHojas) {
            case 2:
                $rodamientos = 2;
                break;
            case 3:
                $rodamientos = 2;
                break;
            case 4:
                $rodamientos = 4;
                break;
            default:
                $rodamientos = 0;
                break;
        }
        return $rodamientos;
    }
}
