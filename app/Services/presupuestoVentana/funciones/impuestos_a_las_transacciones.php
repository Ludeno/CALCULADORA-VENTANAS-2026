<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Porcentajedeincidencia;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class impuestos_a_las_transacciones
{
    public function impuestos_a_las_transacciones(array $body_materiales, array $body_mano_de_obra, array $body_gastos_generales, array $body_utilidad)
    {

        $total_materiales = $body_materiales['total_materiales'];

        $total_mano_de_obra = $body_mano_de_obra['total_mano_de_obra'];

        $total_gastos_generales = $body_gastos_generales['total_gastos_generales'];

        $total_utilidad = $body_utilidad['total_utilidad'];



        $impuesto_a_las_transacciones =  $total_materiales + $total_mano_de_obra + $total_gastos_generales + $total_utilidad;


        // porcentaje de incidencia - impuestos
        $porcentaje_impuestos = Porcentajedeincidencia::where('incidencia', 'impuestos')->value('porcentaje');


        // retornamos en json
        return [
            "materiales_mas_mano_de_obra_mas_gastos_generales_mas_utilidad" => $impuesto_a_las_transacciones,
            "porcentaje_impuestos" => $porcentaje_impuestos
        ];
    }
}
