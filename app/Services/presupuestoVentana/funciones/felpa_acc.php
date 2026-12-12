<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class felpa_acc
{
    public function felpa_acc(array $accesorios_cm)
    {
        
        $felpa_acc = $accesorios_cm["felpa"] / 100;

        // precio del felpa
        $precio_felpa = Precioaccesorio::where("accesorio", "felpa")->value('precio_unitario');

        if ($precio_felpa == null) {
            $precio_felpa = 0;
        }

        $precio_subtotal = $felpa_acc * $precio_felpa;

        

        // retornamos en json 
        return[
            "cantidad" => $felpa_acc,
            "unidad" => "m",
            "precio_lineal_bs" => $precio_felpa,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
