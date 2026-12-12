<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioestructura;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class perfilJamba
{
    public function perfilJamba(array $perfils_cm, float $linea)
    {
        $cantidad = $perfils_cm["perfil_jamba"] / 100;

        // calculo del precio, dependiendo si es linea 20 o 25
        $precio_ja = Precioestructura::where('estructura', 'perfil_jamba')->value('precio_unitario');

        $porcentaje_descuento_linea_20 = Precioestructura::where('estructura', 'perfil_jamba')->value('porcentaje_descuento_para_lineas_20') / 100;

        switch ($linea) {
            case 20:
                $precio_lineal = $precio_ja - ($precio_ja * $porcentaje_descuento_linea_20);
                break;
            case 25:
                $precio_lineal = $precio_ja;
                break;
            default:
                $precio_lineal = 0;
                break;
        }

        $precio_subtotal_bs = $cantidad * $precio_lineal;


        // retornamos el formato json 
        return [
            "cantidad" => $cantidad,
            "unidad" => "m",
            "precio_lineal_bs" => $precio_lineal,
            "precio_subtotal_bs" => $precio_subtotal_bs
        ];
    }
}
