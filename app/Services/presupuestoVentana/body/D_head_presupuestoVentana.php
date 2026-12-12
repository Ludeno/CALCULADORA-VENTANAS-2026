<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\calcularArea;
// computos metricos - funciones
// accesorios

class D_head_presupuestoVentana
{
    // constructor
    public function __construct(
        private calcularArea $calcularArea
    ) {}

    public function cabecera(float $alto, float $ancho, float $cantidad, float $cantidadHojas)
    {

        $area = $this->calcularArea->calcularArea($alto, $ancho);


        // retornamo en json
        return [
            "dimension" => "{$alto} x {$ancho}",
            "area" => $area,
            "cantidad_de_hojas" => $cantidadHojas
        ];
    }
}
