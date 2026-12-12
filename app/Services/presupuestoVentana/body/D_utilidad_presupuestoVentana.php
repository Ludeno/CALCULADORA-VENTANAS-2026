<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
use App\Services\presupuestoVentana\funciones\utilidad_u;
use App\Services\presupuestoVentana\funciones\total_utilidad;

class D_utilidad_presupuestoVentana
{
    // constructor
    public function __construct(
        private utilidad_u $utilidad_u,
        private total_utilidad $total_utilidad
    ) {}
    
    public function utilidad(array $body_materiales, array $body_mano_de_obra, array $body_gastos_generales)
    {
        $utilidad = $this->utilidad_u->utilidad_u($body_materiales, $body_mano_de_obra, $body_gastos_generales);

        $total_utilidad = $this->total_utilidad->totalUtilidad($utilidad);


        // retornamos en json
        return[
            "utilidad_%_de_1+2+3+4" => $utilidad,
            "total_utilidad" => $total_utilidad
        ];
        
    }
}
