<?php

namespace App\Services\computosMetricos\body;

use Illuminate\Http\Request;


// services ============================================================
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\conversionCentimetro;
// computos metricos - funciones
// accesorios

class C_head_computosMetricos
{
    // constructor
    public function __construct(
        private conversionCentimetro $convertirCentimetros,
    ) {}

    // funcion para sacar la cabecera de computos metricos
    public function computosMetricos(float $linea, float $alto, float $ancho, float $cantidad, float $cantidadHojas, string $tipoDeVidrio)
    {
        // hacemos la conversion a centimetros de los datos enviados en metros
        $centimetros = $this->convertirCentimetros->convertirCentimetros($alto, $ancho);

        // retornamos datos en json
        return [
            "linea" => $linea,
            "centimetros" => $centimetros,
            "cantidad" => $cantidad,
            "cantdad_de_hojas" => $cantidadHojas,
            "tipo_de_vidrio" => $tipoDeVidrio
        ];
    }
}
