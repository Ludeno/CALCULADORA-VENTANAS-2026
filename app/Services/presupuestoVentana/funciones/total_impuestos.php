<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class total_impuestos
{
    public function totalImpuestos(array $impuesto_a_las_transacciones)
    {
        return $impuesto_a_las_transacciones['materiales_mas_mano_de_obra_mas_gastos_generales_mas_utilidad'] * ($impuesto_a_las_transacciones['porcentaje_impuestos'] / 100);
    }
}
