<?php

namespace App\Services\computosMetricos\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\calcularAreaTotal;
// computos metricos - funciones
// accesorios

class C_vidrio_computosMetricos
{

    public function __construct(
        private calcularAreaTotal $calcularArea
    ) {}

    public function CalculoVidrio(array $body_cm, float $cantidadHojas)
    {

        $longitudDescuento = $body_cm["longitud_descuento"];
        $datos_lineas = $body_cm["descuento"];


        // alto
        $l_alto_vidrio = $longitudDescuento["pa_md_longitud"] - $datos_lineas["l_des_vidrio"];
        $ll_alto_vidrio = $l_alto_vidrio / 100;

        // ancho 
        $l_ancho_vidrio = $longitudDescuento["zo_md_longitud"] + $datos_lineas["ll_des_vidrio"];
        $ll_ancho_vidrio = $l_ancho_vidrio / 100;

        // area
        $I_area_vidrio = $this->calcularArea->calcularAreaTotal($ll_alto_vidrio, $ll_ancho_vidrio, $cantidadHojas);
        
        // barras
        $barras_vidrio = $I_area_vidrio / (3.3 * 2.14);

        return [
            "l_longitud" => $longitudDescuento["pa_md_longitud"],
            "ll_longitud" => $longitudDescuento["zo_md_longitud"],
            "l_descuento" => $datos_lineas["l_des_vidrio"],
            "ll_descuento" => $datos_lineas["ll_des_vidrio"],
            "l_alto_vidrio" => $l_alto_vidrio,
            "ll_alto_vidrio" => $ll_alto_vidrio,
            "l_ancho_vidrio" => $l_ancho_vidrio,
            "ll_ancho_vidrio" => $ll_ancho_vidrio,
            "l_cantidad_pza" => $cantidadHojas,
            "I_area_vidrio" => $I_area_vidrio,
            "ll_barras_vidrio" => $barras_vidrio
        ];
    }
}
