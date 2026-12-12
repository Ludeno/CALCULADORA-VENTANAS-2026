<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Precioestructura;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class perfilRielSuperior
{
    public function perfilRielSuperior(array $perfiles_cm, float $linea)
    {

        $cantidad = $perfiles_cm["perfil_riel_superior"] / 100;

        // calculo del precio, dependiendo si es linea 20 o 25
        $precio_prs = Precioestructura::where('estructura', 'perfil_riel_superior')->value('precio_unitario');

        $porcentaje_descuento_linea_20 = Precioestructura::where('estructura', 'perfil_riel_superior')->value('porcentaje_descuento_para_lineas_20') / 100;

        switch ($linea) {
            case 20:
                $precio_lineal = $precio_prs - ($precio_prs * $porcentaje_descuento_linea_20);
                break;
            case 25:
                $precio_lineal = $precio_prs;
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
