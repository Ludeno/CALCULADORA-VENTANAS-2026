<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioestructura;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class perfilUnionDeHoja
{
    public function perfilUnionDeHoja(array $perfiles_cm)
    {
        $cantidad = $perfiles_cm["perfil_union_de_hoja"] / 100;

        $precio_lineal = Precioestructura::where('estructura', 'perfil_union_de_hoja')->value('precio_unitario');

        $precio_subtotal = $cantidad * $precio_lineal;


        // retornamos el json
        return [
            "cantidad" => $cantidad,
            "unidad" => "m",
            "precio_lineal_bs" => $precio_lineal,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
