<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
use App\Services\presupuestoVentana\funciones\estructura;
use App\Services\presupuestoVentana\funciones\accesorios_materiales;
use App\Services\presupuestoVentana\funciones\total_materiales;

class D_materiales_presupuestoVentana
{
    // constructor
    public function __construct(
        private estructura $estructura,
        private accesorios_materiales $accesorios_materiales,
        private total_materiales $total_materiales
    ) {}

    public function materiales(array $computos_metricos, float $linea, string $tipoDeVidrio)
    {

        $estructura = $this->estructura->estructura($computos_metricos, $linea, $tipoDeVidrio);

        $accesorios = $this->accesorios_materiales->accesorios_materiales($computos_metricos);

        $total_materiales = $this->total_materiales->totalMateriales($estructura, $accesorios);


        // retornamos en json
        return [
            "para_estructura" => $estructura,
            "accesorios" => $accesorios,
            "total_materiales" => $total_materiales
        ];
    }
}
