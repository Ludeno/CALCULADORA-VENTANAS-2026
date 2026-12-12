<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class total_mano_obra
{
    public function total_mano_obra(array $armado_y_estructurado, array $armado_vidrio_e_instalacion, float $subtotal_mano_de_obra, array $herramientas_porcentaje, array $impuesto_al_valor_agregado)
    {

        $suma_1 = $armado_y_estructurado['precio_subtotal_bs'] +
            $armado_vidrio_e_instalacion['precio_subtotal_bs'] +
            $subtotal_mano_de_obra +
            $herramientas_porcentaje['precio_subtotal_bs'] +
            $impuesto_al_valor_agregado['precio_subtotal_bs'];

        $suma_2 = $armado_y_estructurado['precio_subtotal_bs'] +
            $armado_vidrio_e_instalacion['precio_subtotal_bs'];


        // retornamos 
        return $suma_1 - $suma_2;
    }
}
