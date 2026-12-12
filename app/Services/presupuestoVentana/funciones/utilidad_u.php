<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Porcentajedeincidencia;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class utilidad_u
{
    public function utilidad_u(array $body_materiales, array $body_mano_de_obra, array $body_gastos_generales)
    {

        $total_materiales = $body_materiales['total_materiales'];

        $total_mano_de_obra = $body_mano_de_obra['total_mano_de_obra'];

        $total_gastos_generales = $body_gastos_generales['total_gastos_generales'];



        $materiales_mas_mano_de_obra_mas_gastos_generales = $total_materiales + $total_mano_de_obra + $total_gastos_generales;

        // porcentaje de incidencia - utilidad
        $porcentaje_utilidad = Porcentajedeincidencia::where('incidencia', 'utilidad')->value('porcentaje');

        if ($porcentaje_utilidad == null) {
            $porcentaje_utilidad = 0;
        }



        // retornamos en json
        return [
            "materiales_mas_mano_de_obra_mas_gastos_generales" => $materiales_mas_mano_de_obra_mas_gastos_generales,
            "porcentaje_utilidad" => $porcentaje_utilidad
        ];
    }
}
