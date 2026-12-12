<?php

namespace app\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class pico_de_loro
{
    public function pico_de_loro(float $cantidadHojas)
    {
        switch ($cantidadHojas) {
            case 2:
                $pico_de_loro = 1;
                break;
            case 3:
                $pico_de_loro = 1;
                break;
            case 4:
                $pico_de_loro = 2;
                break;
            default:
                $pico_de_loro = 0;
                break;
        }
        return $pico_de_loro;
    }
}
