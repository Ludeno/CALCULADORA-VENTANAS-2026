<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioestructura;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class perfilZocalo
{
    public function perfilZocalo(array $perfiles_cm, float $linea)
    {
        $cantidad = $perfiles_cm["perfil_zocalo"] / 100;

        // calculo del precio, dependiendo si es linea 20 o 25
        $precio_zo = Precioestructura::where('estructura', 'perfil_zocalo')->value('precio_unitario');

        $porcentaje_descuento_linea_20 = Precioestructura::where('estructura', 'perfil_zocalo')->value('porcentaje_descuento_para_lineas_20') / 100;

        switch ($linea) {
            case 20:
                $precio_lineal = $precio_zo - ($precio_zo * $porcentaje_descuento_linea_20);
                break;
            case 25:
                $precio_lineal = $precio_zo;
                break;
            default:
                $precio_lineal = 0;
                break;
        }

        $precio_subtotal = $cantidad * $precio_lineal;


        // retornamos en json
        return [
            "cantidad" => $cantidad,
            "unidad" => "m",
            "precio_lineal_bs" => $precio_lineal,
            "precio_subtotal_bs" => $precio_subtotal
        ];
        
    }
}
