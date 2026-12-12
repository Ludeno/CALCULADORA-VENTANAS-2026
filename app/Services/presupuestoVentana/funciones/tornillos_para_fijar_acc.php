<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class tornillos_para_fijar_acc
{
    public function tornillos_para_fijar_acc(array $accesorios_cm)
    {
        $tornillos_para_fijar_acc = $accesorios_cm["tornillos_para_fijar"];

        // precios de los tornillos
        $precio_tornillos_para_fijar_acc = Precioaccesorio::where("accesorio", "tornillos_para_fijar")->value('precio_unitario');

        if($precio_tornillos_para_fijar_acc == null){
            $precio_tornillos_para_fijar_acc = 0;
        }

        $precio_subtotal = $tornillos_para_fijar_acc * $precio_tornillos_para_fijar_acc;


        // retornamos en json 
        return[
            "cantidad" => $tornillos_para_fijar_acc,
            "unidad" => "pza",
            "precio_lineal_bs" => $precio_tornillos_para_fijar_acc,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
