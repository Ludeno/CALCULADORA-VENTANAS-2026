<?php

namespace app\Services\presupuestoVentana\funciones;

use App\Models\Porcentajedeincidencia;
use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class impuesto_al_valor_agregado
{
    public function impuesto_al_valor_agregado(float $subtotal_mano_de_obra)
    {

        // porcentaje de incidencia - impuesto al valor agregado
        $porcentaje_impuesto_al_valor_agregado = Porcentajedeincidencia::where('incidencia', 'impuesto_al_valor_agregado_%_subtotal_m_o_mas_cargas_sociales')->value('porcentaje');

        if ($porcentaje_impuesto_al_valor_agregado == null) {
            $porcentaje_impuesto_al_valor_agregado = 0;
        }

        // porcentaje de incidencia - herramientas
        $porcentaje_herramientas = Porcentajedeincidencia::where('incidencia', 'herramientas_%_del_subtotal_de_mano_de_obra')->value('porcentaje');

        if ($porcentaje_herramientas == null) {
            $porcentaje_herramientas = 0;
        }

        $precio_subtotal = ($porcentaje_impuesto_al_valor_agregado / 100) * ($subtotal_mano_de_obra + ($porcentaje_herramientas / 100) * $subtotal_mano_de_obra);



        // retornamos en formato json
        return [
            "precio_lineal_bs_m2" => $porcentaje_impuesto_al_valor_agregado,
            "precio_subtotal_bs" => $precio_subtotal
        ];
    }
}
