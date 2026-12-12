<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
use App\Services\presupuestoVentana\funciones\impuestos_a_las_transacciones;
use App\Services\presupuestoVentana\funciones\total_impuestos;

class D_impuestos_presupuestoVentana
{
    // constructor
    public function __construct(
        private impuestos_a_las_transacciones $impuestos_a_las_transacciones,
        private total_impuestos $total_impuestos
    ) {}

    public function impuestos(array $body_materiales, array $body_mano_de_obra, array $body_gastos_generales, array $body_utilidad)
    {
        $impuesto_a_las_transacciones = $this->impuestos_a_las_transacciones->impuestos_a_las_transacciones($body_materiales, $body_mano_de_obra, $body_gastos_generales, $body_utilidad);

        $total_impuestos = $this->total_impuestos->totalImpuestos($impuesto_a_las_transacciones);



        // retornamos en json
        return [
            "impuesto_a_las_transacciones_%_de_1+2+3+4+5" => $impuesto_a_las_transacciones,
            "total_impuestos" => $total_impuestos
        ];
    }
}
