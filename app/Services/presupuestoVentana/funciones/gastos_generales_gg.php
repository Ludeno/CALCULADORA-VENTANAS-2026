<?php

namespace App\Services\presupuestoVentana\funciones;

use App\Models\Porcentajedeincidencia;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class gastos_generales_gg
{
    public function gastos_generales_gg(array $body_materiales, array $body_mano_de_obra)
    {
        $total_materiales = $body_materiales['total_materiales'];

        $total_mano_de_obra = $body_mano_de_obra['total_mano_de_obra'];



        $material_mas_mano_de_obra = $total_materiales + $total_mano_de_obra;

        // porcentaje de incidencia - gastos generales
        $porcentaje_gastos_generales = Porcentajedeincidencia::where('incidencia', 'gastos_generales')->value('porcentaje');

        if ($porcentaje_gastos_generales == null) {
            $porcentaje_gastos_generales = 0;
        }



        // retornamos en formato json
        return [
            "material_mas_mano_de_obra" => $material_mas_mano_de_obra,
            "porcentaje_gastos_generales" => $porcentaje_gastos_generales
        ];
    }
}
