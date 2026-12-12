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

class armado_y_estructurado
{
    // constructor
    public function __construct(
        private calcularArea $calcularArea
    ) {}

    public function armado_y_estructurado(float $alto, float $ancho)
    {

        $area = $this->calcularArea->calcularArea($alto, $ancho);

        // precio de mano de obra
        $precio_armado_y_estructurado = Preciomanodeobra::where('mano_obra', 'm_obra_armado_y_estructurado_de_perfiles')->value('costo');

        if ($precio_armado_y_estructurado == null) {
            $precio_armado_y_estructurado = 0;
        }

        $precio_subtotal = $area * $precio_armado_y_estructurado;



        // retornamos en formato json
        return [
            "cantidad" => $area,
            "unidad" => "m2",
            "precio_lineal_bs_m2" => $precio_armado_y_estructurado,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
