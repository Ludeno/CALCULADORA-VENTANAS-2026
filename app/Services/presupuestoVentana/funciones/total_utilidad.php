<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class total_utilidad
{
    public function totalUtilidad(array $utilidad)
    {
        return $utilidad['materiales_mas_mano_de_obra_mas_gastos_generales'] * ($utilidad['porcentaje_utilidad'] / 100);
    }
}
