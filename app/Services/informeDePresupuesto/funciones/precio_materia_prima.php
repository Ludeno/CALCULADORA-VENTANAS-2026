<?php

namespace app\Services\informeDePresupuesto\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class precio_materia_prima
{
    public function precio_materia_prima(array $presupuesto_ventana, float $cantidad)
    {
        $body_materiales = $presupuesto_ventana["body_materiales"];
        $total_materiales = $body_materiales["total_materiales"];


        // retornamos
        return $total_materiales * $cantidad;
    }
}
