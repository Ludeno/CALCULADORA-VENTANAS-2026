<?php

namespace app\Services\informeDePresupuesto\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
// informe de presupuesto - funciones
class precio_unitario
{
    public function precio_unitario(float $precio_materia_prima, float $precio_proceso_de_ejecucion)
    {
        return $precio_materia_prima + $precio_proceso_de_ejecucion;
    }
}
