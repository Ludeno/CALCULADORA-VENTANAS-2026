<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class tornillos_por_jamba_acc
{
    public function tornillos_por_jamba_acc(array $accesorios_cm)
    {
        $tornillos_por_jamba_acc = $accesorios_cm["tornillos_por_jamba"];
        
        
        // precio de los tornillos
        $precio_tornillo_por_jamba = Precioaccesorio::where("accesorio", "tornillos_por_jamba")->value('precio_unitario');

        if($precio_tornillo_por_jamba == null){
            $precio_tornillo_por_jamba = 0;
        }

        $precio_subtotal = $tornillos_por_jamba_acc * $precio_tornillo_por_jamba;


        // retornamos en json 
        return [
            "cantidad" => $tornillos_por_jamba_acc,
            "unidad" => "pza",
            "precio_lineal_bs" => $precio_tornillo_por_jamba,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
