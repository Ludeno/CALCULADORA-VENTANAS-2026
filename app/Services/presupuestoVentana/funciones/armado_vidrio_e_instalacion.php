<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Preciomanodeobra;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\calcularArea;
// computos metricos - funciones
// presupuesto ventana

class armado_vidrio_e_instalacion
{
    public function __construct(
        private calcularArea $calcularArea
    ) {}

    public function armado_vidrio_e_instalacion(float $alto, float $ancho)
    {
        $area = $this->calcularArea->calcularArea($alto, $ancho);

        // costo de armado y estructurado
        $costo_armado_vidrio_e_instalacion = Preciomanodeobra::where('mano_obra', 'm_obra_armado_vidrio_e_instalacion')->value('costo');

        if ($costo_armado_vidrio_e_instalacion == null) {
            $costo_armado_vidrio_e_instalacion = 0;
        }

        $precio_subtotal = $area * $costo_armado_vidrio_e_instalacion;


        // retornamos en formato json
        return [
            "cantidad" => $area,
            "unidad" => "m2",
            "precio_lineal_bs_m2" => $costo_armado_vidrio_e_instalacion,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
