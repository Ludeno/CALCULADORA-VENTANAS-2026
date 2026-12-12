<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class rodamientos_acc
{
    public function rodamientos_acc(array $accesorios_cm)
    {
        $rodamientos_acc = $accesorios_cm["rodamientos"];

        // precio de los rodamientos
        $precio_rodamientos = Precioaccesorio::where("accesorio", "rodamientos")->value('precio_unitario');

        if($precio_rodamientos == null){
            $precio_rodamientos = 0;
        }

        $precio_subtotal = $rodamientos_acc * $precio_rodamientos;


        // retornamos en json 
        return [
            "cantidad" => $rodamientos_acc,
            "unidad" => "pza",
            "precio_lineal_bs" => $precio_rodamientos,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
