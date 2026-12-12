<?php

namespace App\Services\cotizacionPreliminar;

use Illuminate\Http\Request;


// services ============================================================
// cotizacion preliminar - funciones
use App\Services\cotizacionPreliminar\funciones\conversionCentimetro;
use App\Services\cotizacionPreliminar\funciones\calcularAreaTotal;
// computos metricos
// accesorios

class R1_cotPreliminar
{
    // creo el constructor primero
    public function __construct(
        private calcularAreaTotal $calcularArea
    ) {}

    // funcion para sacar la precotización
    public function cotizacionPreliminar(float $alto, float $ancho, float $cantidad, float $cantidadHojas, string $vidrio, float $linea)
    {

        // calculamos el area con la funcion
        $area = $this->calcularArea->calcularAreaTotal($alto, $ancho, $cantidad);


        // retornamos datos en json
        return [
            "linea" => $linea,
            "alto" => $alto,
            "ancho" => $ancho,
            "cantidad_hojas" => $cantidadHojas,
            "tipo_de_vidrio" => $vidrio,
            "cantidad" => $cantidad,
            "area" => $area,
        ];
    }
}
