<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class burlet
{
    public function burlet(array $perfil_aluminio)
    {
        $sumaPerfil3 = 0;
        $c = 1;

        foreach ($perfil_aluminio as $valor) {
            if (4 <= $c && $c <= 6) {
                $sumaPerfil3 += $valor;
            }
            $c++;
        }

        return $sumaPerfil3;
    }
}
