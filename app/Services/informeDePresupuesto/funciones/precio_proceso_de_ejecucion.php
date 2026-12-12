<?php

namespace app\Services\informeDePresupuesto\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
// informe de presupuesto - funciones
class precio_proceso_de_ejecucion
{
    public function precio_proceso_de_ejecucion(array $presupuesto_ventana)
    {
        // mano de obra - total
        $body_mano_de_obra = $presupuesto_ventana["body_mano_de_obra"];
        $total_materiales = $body_mano_de_obra["total_mano_de_obra"];

        // gastos generales - total
        $body_gastos_generales = $presupuesto_ventana["body_gastos_generales"];
        $total_gastos_generales = $body_gastos_generales["total_gastos_generales"];

        // utilidad - total
        $body_utilidad = $presupuesto_ventana["body_utilidad"];
        $total_utilidad = $body_utilidad["total_utilidad"];

        // impuestos - total
        $body_impuestos = $presupuesto_ventana["body_impuestos"];
        $total_impuestos = $body_impuestos["total_impuestos"];


        // retornamos
        return $total_materiales + $total_gastos_generales + $total_utilidad + $total_impuestos;
    }
}
