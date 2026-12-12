<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Porcentajedeincidencia;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class herramientas_porcentaje
{
    public function herramientas_porcentaje(float $subtotal_mano_de_obra)
    {
        // porcentaje de incidencia
        $porcentaje_herramienta = Porcentajedeincidencia::where('incidencia', 'herramientas')->value('porcentaje');

        if($porcentaje_herramienta == null)
        {
            $porcentaje_herramienta = 0;
        }

        $precio_subtotal = ($porcentaje_herramienta / 100) * $subtotal_mano_de_obra;
        

        // retornamos en formato json
        return[
            "precio_lineal_bs_m2" => $porcentaje_herramienta,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
