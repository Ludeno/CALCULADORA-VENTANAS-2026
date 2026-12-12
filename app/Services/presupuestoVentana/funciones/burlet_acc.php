<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class burlet_acc
{
    public function burlet_acc(array $accesorios_cm)
    {
        $burlet_acc = $accesorios_cm["burlet"] / 100;

        // precio del burlet
        $precio_burlet = Precioaccesorio::where("accesorio", "burlet")->value('precio_unitario');

        if($precio_burlet == null){
            $precio_burlet = 0;
        }
        
        $precio_subtotal = $burlet_acc * $precio_burlet;


        // retornamos en json 
        return[
            "burlet" => $burlet_acc,
            "unidad" => "m",
            "precio_lineal_bs" => $precio_burlet,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
