<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Preciovidrio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class tipoDeVidrio
{
    public function tipoDeVidrio(array $vidrio_cm, string $tipoDeVidrio)
    {
        $area_vidrio = $vidrio_cm["I_area_vidrio"];

        // tipo de vidrio
        $precio_vidrio = Preciovidrio::where("tipo_vidrio", $tipoDeVidrio)->value('precio');

        // division del precio del vidrio
        $precio_dividido = Preciovidrio::where("tipo_vidrio", $tipoDeVidrio)->value('dividir_el_precio');
        
        if($precio_vidrio == null){
            $precio_vidrio = 0.00;
        }else{
            $precio_vidrio = $precio_vidrio / $precio_dividido;
        }

        $precio_subtotal = $area_vidrio * $precio_vidrio;

        

        // retornamos en json 
        return[
            "tipo_vidrio" => $tipoDeVidrio,
            "cantidad" => $area_vidrio,
            "unidad" => "m2",
            "precio_lineal_bs" => $precio_vidrio,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
