<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioestructura;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class perfilGancho
{
    public function perfilGancho(array $perfiles_cm, float $linea)
    {
        $cantidad = $perfiles_cm["perfil_gancho"] / 100;

        // calculo del precio, dependiendo si es linea 20 o 25
        $precio_ga = Precioestructura::where('estructura', 'perfil_gancho')->value('precio_unitario');

        $porcentaje_descuento_linea_20 = Precioestructura::where('estructura', 'perfil_gancho')->value('porcentaje_descuento_para_lineas_20') / 100;

        switch ($linea) {
            case 20:
                $precio_lineal = $precio_ga - ($precio_ga * $porcentaje_descuento_linea_20);
                break;
            case 25:
                $precio_lineal = $precio_ga;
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
