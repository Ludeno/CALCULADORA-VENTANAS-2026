<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class totalLineales
{
    public function totalLineales(array $calPerfil)
    {
        $suma = 0;

        foreach ($calPerfil as $valor) {
            $suma += $valor;
        }

        return $suma;
    }
}
