<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class cantidadCalculada
{

    // funcion para sacar la cantidad calculada
    public function CantidadCalculada(float $cantidadHojas)
    {
        $rs_cc_cantidad = 1;
        $ri_cc_cantidad = 1;
        $ja_cc_cantidad = 2;

        $pa_cc_cantidad = $cantidadHojas;
        $ga_cc_cantidad = $cantidadHojas;
        $zo_cc_cantidad = $cantidadHojas * 2;

        if ($cantidadHojas >= 4) {
            $uh_cc_cantidad = 1;
        } else {
            $uh_cc_cantidad = 0;
        }

        // retornamos datos en json
        return [
            "rs_cc_cantidad" => $rs_cc_cantidad,
            "ri_cc_cantidad" => $ri_cc_cantidad,
            "ja_cc_cantidad" => $ja_cc_cantidad,
            "pa_cc_cantidad" => $pa_cc_cantidad,
            "ga_cc_cantidad" => $ga_cc_cantidad,
            "zo_cc_cantidad" => $zo_cc_cantidad,
            "uh_cc_cantidad" => $uh_cc_cantidad
        ];
    }
}
