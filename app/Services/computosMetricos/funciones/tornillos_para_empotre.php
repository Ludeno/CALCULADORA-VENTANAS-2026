<?php

namespace app\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class tornillos_para_empotre
{
    public function tornillos_para_empotre(array $longitud_descuento, array $cantidad_pza)
    {
        if ($longitud_descuento["zo_md_longitud"] == 0) {
            return 0;
        }else{
            return 2 * $cantidad_pza["zo_cc_cantidad"];
        }
    }
}
