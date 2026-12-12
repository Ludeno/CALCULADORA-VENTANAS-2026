<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class felpa
{
    public function felpa(array $perfil_aluminio, array $longitud_descuento)
    {
        return $perfil_aluminio["ja_cpa_aluminio"] + $perfil_aluminio["ga_cpa_aluminio"] + ($longitud_descuento["zo_md_longitud"] * 2);
    }
}
