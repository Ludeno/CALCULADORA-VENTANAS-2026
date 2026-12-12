<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class silicona
{
    public function silicona(array $perfil_aluminio)
    {
        $sumaPerfil3 = 0;
        $c = 1;

        // solo sumamos los 3 primeros riel superior, riel inferior, y jamba
        foreach ($perfil_aluminio as $valor) {
            if ($c <= 3) {
                $sumaPerfil3 += $valor;
            }
            $c++;
        }

        // realizamos operaciones con la suma obtenida
        $sumaPerfil3 = (($sumaPerfil3 / 100) / 11) * 2;

        // retornamos resultado
        return $sumaPerfil3;
    }
}
