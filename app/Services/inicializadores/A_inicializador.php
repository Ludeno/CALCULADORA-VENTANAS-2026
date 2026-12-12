<?php

namespace App\Services\inicializadores;

use Illuminate\Http\Request;


// services ============================================================
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\conversionCentimetro;
// computos metricos - funciones
// accesorios

class A_inicializador
{

    // funcion para los datos de descuentos
    public function linea20o25(float $linea, float $cantidadHojas)
    {

        // comenzamos con varibles en 0 
        $rs_descuento = 0;
        $ri_descuento = 0;
        $ja_jamba = 0;
        $pa_parante = 0;
        $ga_gancho = 0;
        $zo_zocalo = 0;
        $uh_union_hoja = 0;

        $l_vidrio = 0;
        $ll_vidrio = 0;

        // liena 20 y 25
        switch ($linea) {
            case 20:
                $rs_descuento = 1.20;
                $ri_descuento = 1.20;
                $ja_jamba = 0.00;

                $pa_parante = 2.50;
                $ga_gancho = 2.50;

                if ($cantidadHojas >= 4) {
                    $zo_zocalo = 25.00;
                    $uh_union_hoja = 2.50;
                } else {
                    $zo_zocalo = 15.50;
                    $uh_union_hoja = 0.00;
                }

                $l_vidrio = 8.20;
                $ll_vidrio = 1.60;
                break;

            case 25:
                $rs_descuento = 1.60;
                $ri_descuento = 1.60;
                $ja_jamba = 0.00;

                $pa_parante = 3.50;
                $ga_gancho = 3.50;

                if ($cantidadHojas >= 4) {
                    $zo_zocalo = 30.00;
                    $uh_union_hoja = 3.50;
                } else {
                    $zo_zocalo = 19.50;
                    $uh_union_hoja = 0.00;
                }

                $l_vidrio = 11.70;
                $ll_vidrio = 1.30;
                break;
        }

        // retornamos los valores en formato json
        return [
            "rs_descuento" => $rs_descuento,
            "ri_descuento" => $ri_descuento,
            "ja_descuento" => $ja_jamba,
            "pa_descuento" => $pa_parante,
            "ga_descuento" => $ga_gancho,
            "zo_descuento" => $zo_zocalo,
            "uh_descuento" => $uh_union_hoja,
            "l_des_vidrio" => $l_vidrio,
            "ll_des_vidrio" => $ll_vidrio
        ];

    }
}
