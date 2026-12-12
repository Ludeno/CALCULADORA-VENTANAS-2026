<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class silicona_acc
{
    public function silicona_acc(array $accesorios_cm)
    {

        $silicona = $accesorios_cm["silicona"];

        // precio de la silicona
        $precio_silicona = Precioaccesorio::where("accesorio", "silicona")->value('precio_unitario');

        if($precio_silicona == null){
            $precio_silicona = 0;
        }

        $precio_subtotal = $silicona * $precio_silicona;



        // retornamos en json 
        return [
            "silicona" => $silicona,
            "unidad" => "cartucho",
            "precio_lineal_bs" => $precio_silicona,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
