<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class tornillos_para_empotre_acc
{
    public function tornillos_para_empotre_acc(array $accesorios_cm)
    {
        $tornillos_para_empotre_acc = $accesorios_cm["tornillos_para_empotre"];

        // precios de los tornillos
        $precio_tornillos_para_empotre_acc = Precioaccesorio::where("accesorio", "tornillos_para_empotre")->value('precio_unitario');

        $precio_subtotal = $tornillos_para_empotre_acc * $precio_tornillos_para_empotre_acc;


        // retornamos en json 
        return[
            "cantidad" => $tornillos_para_empotre_acc,
            "unidad" => "pza",
            "precio_lineal_bs" => $precio_tornillos_para_empotre_acc,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
