<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class longitudMasDescuento
{

    // funcionpara sacar el campo de longitud mas el descuento
    public function longitudMasDescuento(array $centimetros, array $datos_lineas, float $cantidadHojas)
    {

        $rs_md_longitud = 0;
        $ri_md_longitud = 0;
        $ja_md_longitud = 0;
        $pa_md_longitud = 0;
        $ga_md_longitud = 0;
        $zo_md_longitud = 0;
        $uh_md_longitud = 0;

        // calculamos la longitud menos el descuento
        $rs_md_longitud = $centimetros["Ancho_CM"] - $datos_lineas["rs_descuento"];
        $ri_md_longitud = $centimetros["Ancho_CM"] - $datos_lineas["ri_descuento"];
        $ja_md_longitud = $centimetros["Alto_CM"] - $datos_lineas["ja_descuento"];
        $pa_md_longitud = $centimetros["Alto_CM"] - $datos_lineas["pa_descuento"];
        $ga_md_longitud = $centimetros["Alto_CM"] - $datos_lineas["ga_descuento"];
        $zo_md_longitud = ($centimetros["Ancho_CM"] - $datos_lineas["zo_descuento"]) / $cantidadHojas;
        if ($cantidadHojas >= 4) {
            $uh_md_longitud = $centimetros["Alto_CM"] - $datos_lineas["uh_descuento"];
        }

        // retornamos los valores en json
        return [
            "rs_md_longitud" => $rs_md_longitud,
            "ri_md_longitud" => $ri_md_longitud,
            "ja_md_longitud" => $ja_md_longitud,
            "pa_md_longitud" => $pa_md_longitud,
            "ga_md_longitud" => $ga_md_longitud,
            "zo_md_longitud" => $zo_md_longitud,
            "uh_md_longitud" => $uh_md_longitud
        ];
    }
}
