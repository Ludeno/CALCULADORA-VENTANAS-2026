<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class pico_de_loro_acc
{
    public function pico_de_loro_acc(array $accesorios_cm)
    {
        $pico_de_loro_acc = $accesorios_cm["pico_de_loro"];

        // precio del pico de loro
        $precio_pico_de_loro = Precioaccesorio::where("accesorio", "pico_de_loro")->value('precio_unitario');

        if($precio_pico_de_loro == null){
            $precio_pico_de_loro = 0;
        }

        $precio_subtotal = $pico_de_loro_acc * $precio_pico_de_loro;


        // retornamos en json 
        return [
            "cantidad" => $pico_de_loro_acc,
            "unidad" => "pza",
            "precio_lineal_bs" => $precio_pico_de_loro,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
