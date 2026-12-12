<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
use App\Services\presupuestoVentana\funciones\gastos_generales_gg;
use App\Services\presupuestoVentana\funciones\total_gastos_generales;

class D_gastos_generales_presupuestoVentana
{
    // constructor
    public function __construct(
        private gastos_generales_gg $gastos_generales_gg, 
        private total_gastos_generales $total_gastos_generales
    ) {}

    public function gastos_generales(array $body_materiales, array $body_mano_de_obra)
    {

        $gastos_generales = $this->gastos_generales_gg->gastos_generales_gg($body_materiales, $body_mano_de_obra);

        $total_gastos_generales = $this->total_gastos_generales->totalGastosGenerales($gastos_generales);


        // retornamos en formato json
        return [
            "gastos_generales_%_de_1+2+3" => $gastos_generales,
            "total_gastos_generales" => $total_gastos_generales
        ];
    }
}
