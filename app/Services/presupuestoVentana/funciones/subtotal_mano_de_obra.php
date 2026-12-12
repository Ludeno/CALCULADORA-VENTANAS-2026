<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class subtotal_mano_de_obra
{
    public function subtotal_mano_de_obra(array $armado_y_estructurado, array $armado_vidrio_e_instalacion)
    {
        return $armado_y_estructurado['precio_subtotal_bs'] + $armado_vidrio_e_instalacion['precio_subtotal_bs'];
    }
}
