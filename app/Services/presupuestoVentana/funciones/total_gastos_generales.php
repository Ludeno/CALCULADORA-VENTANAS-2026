<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class total_gastos_generales
{
    public function totalGastosGenerales(array $gastos_generales)
    {
        return $gastos_generales['material_mas_mano_de_obra'] *
            ($gastos_generales['porcentaje_gastos_generales'] / 100);
    }
}
