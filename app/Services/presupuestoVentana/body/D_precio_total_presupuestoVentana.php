<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class D_precio_total_presupuestoVentana
{
    public function precioTotal(array $body_materiales, array $body_mano_de_obra, array $body_gastos_generales, array $body_utilidad, array $body_impuestos)
    {
        $total_materiales = $body_materiales['total_materiales'];

        $total_mano_de_obra = $body_mano_de_obra['total_mano_de_obra'];

        $total_gastos_generales = $body_gastos_generales['total_gastos_generales'];

        $total_utilidad = $body_utilidad['total_utilidad'];

        $total_impuestos = $body_impuestos['total_impuestos'];



        $precio_total =  $total_materiales + $total_mano_de_obra + $total_gastos_generales + $total_utilidad + $total_impuestos;

        $porcentaje_materiales = $total_materiales * (100/100) / $precio_total;
        $porcentaje_mano_de_obra = $total_mano_de_obra * (100/100) / $precio_total;
        $porcentaje_gastos_generales = $total_gastos_generales * (100/100) / $precio_total;
        $porcentaje_utilidad = $total_utilidad * (100/100) / $precio_total;
        $porcentaje_impuestos = $total_impuestos * (100/100) / $precio_total;

        $porcentaje_total = $porcentaje_materiales + $porcentaje_mano_de_obra + $porcentaje_gastos_generales + $porcentaje_utilidad + $porcentaje_impuestos;



        // retornamos en json
        return [
            "precio_total_bs" => $precio_total,
            "porcentaje_materiales" => $porcentaje_materiales * 100,
            "porcentaje_mano_de_obra" => $porcentaje_mano_de_obra * 100,
            "porcentaje_gastos_generales" => $porcentaje_gastos_generales * 100,
            "porcentaje_utilidad" => $porcentaje_utilidad * 100,
            "porcentaje_impuestos" => $porcentaje_impuestos * 100,
            "porcentaje_total" => $porcentaje_total * 100
        ];
    }
}
