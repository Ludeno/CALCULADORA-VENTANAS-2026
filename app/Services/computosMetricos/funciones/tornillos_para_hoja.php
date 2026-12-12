<?php

namespace app\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class tornillos_para_hoja
{
    public function tornillo_para_hoja(array $cantidad_pza)
    {
        return $cantidad_pza["pa_cc_cantidad"] * 4;
    }
}
