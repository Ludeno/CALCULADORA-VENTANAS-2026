<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class ramplu_acc
{
    public function ramplu_acc(array $tornillos_para_empotre_acc)
    {
        $ramplu_acc = $tornillos_para_empotre_acc["cantidad"];

        $precio_ramplu = Precioaccesorio::where("accesorio", "ramplu")->value('precio_unitario');

        $precio_subtotal = $ramplu_acc * $precio_ramplu;

        
        // retornamos en json 
        return[
            "cantidad" => $ramplu_acc,
            "unidad" => "pza",
            "precio_lineal_bs" => $precio_ramplu,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
