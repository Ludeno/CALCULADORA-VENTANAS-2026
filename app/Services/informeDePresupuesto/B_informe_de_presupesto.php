<?php

namespace App\Services\informeDePresupuesto;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\calcularArea;
// computos metricos - funciones
// presupuesto ventana - funciones
// informe de presupuesto - funciones
use App\Services\informeDePresupuesto\funciones\precio_materia_prima;
use App\Services\informeDePresupuesto\funciones\precio_proceso_de_ejecucion;
use App\Services\informeDePresupuesto\funciones\precio_unitario;

class B_informe_de_presupesto
{
    // constructor
    public function __construct(
        private calcularArea $area,
        private precio_materia_prima $precio_materia_prima,
        private precio_proceso_de_ejecucion $precio_proceso_de_ejecucion,
        private precio_unitario $precio_unitario
    ) {}

    public function informeDePresupuesto(float $alto, float $ancho, float $cantidad, float $cantidadHojas, array $presupuesto_ventana)
    {
        $dimension_de_la_ventana = [
            "alto" => round($alto, 2),
            "ancho" => round($ancho, 2)
        ];

        $area = $this->area->calcularArea($alto, $ancho);

        $precio_materia_prima = $this->precio_materia_prima->precio_materia_prima($presupuesto_ventana, $cantidad);

        $precio_proceso_de_ejecucion = $this->precio_proceso_de_ejecucion->precio_proceso_de_ejecucion($presupuesto_ventana);

        $precio_unitario = $this->precio_unitario->precio_unitario($precio_materia_prima, $precio_proceso_de_ejecucion);



        // retornamos en json
        return [
            "dimension_de_la_ventana" => $dimension_de_la_ventana,
            "cantidad" => $cantidad,
            "area_de_la_superficie_m2" => $area,
            "nro_de_hojas" => $cantidadHojas,
            "precio_de_materia_prima_bs" => $precio_materia_prima,
            "precio_del_proceso_de_ejecucion_bs" => $precio_proceso_de_ejecucion,
            "precio_unitario_bs" => $precio_unitario
        ];
    }
}
