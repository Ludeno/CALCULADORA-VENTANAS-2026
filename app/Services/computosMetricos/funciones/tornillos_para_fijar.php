<?php

namespace app\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class tornillos_para_fijar
{
    public function tornillos_para_fijar(array $cantidad_pza)
    {
        return $cantidad_pza["ga_cc_cantidad"] * 2;
    }
}
