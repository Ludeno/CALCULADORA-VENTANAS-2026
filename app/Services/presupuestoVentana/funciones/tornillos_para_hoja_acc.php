<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioaccesorio;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class tornillos_para_hoja_acc
{
    public function tornillos_para_hoja_acc(array $accesorios_cm)
    {
        $tornillos_para_hoja_acc = $accesorios_cm["tornillos_para_hoja"];

        // precio de los tornillos
        $precio_tornillos_para_hoja_acc = Precioaccesorio::where('accesorio', 'tornillos_6x3/8_para_hoja')->value('precio_unitario');

        if($precio_tornillos_para_hoja_acc == null){
            $precio_tornillos_para_hoja_acc = 0;
        }

        $precio_subtotal = $tornillos_para_hoja_acc * $precio_tornillos_para_hoja_acc;


        // retornamoqs en json
        return[
            "cantidad" => $tornillos_para_hoja_acc,
            "unidad" => "pza",
            "precio_linea_bs" => $precio_tornillos_para_hoja_acc,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
