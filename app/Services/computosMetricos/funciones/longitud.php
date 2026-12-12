<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class longitud
{
    // funcion para mostrar el campo de longitud
    public function longitudView(array $centimetros, float $cantidadHojas)
    {
        // vemos si union de hoja entra o no 
        $union_hoja = 0;
        if ($cantidadHojas >= 4) {
            $union_hoja = $centimetros["Alto_CM"];
        }

        // retornamos datos en json
        return [
            "riel_superior" => $centimetros["Ancho_CM"],
            "riel_inferior" => $centimetros["Ancho_CM"],
            "jamba" => $centimetros["Alto_CM"],
            "parante" => $centimetros["Alto_CM"],
            "gancho" => $centimetros["Alto_CM"],
            "zocalo" => $centimetros["Ancho_CM"],
            "union_hoja" => $union_hoja
        ];
    }
}
