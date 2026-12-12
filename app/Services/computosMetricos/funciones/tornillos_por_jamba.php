<?php

namespace app\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class tornillos_por_jamba
{
    public function tornillos_por_jamba(array $longitud_descuento, array $cantidad_pza)
    {
        $jamba_des = $longitud_descuento["ja_md_longitud"];
        $cant_pza = $cantidad_pza["ja_cc_cantidad"]; 
        
        
        if($jamba_des == 0){
            return 0;
        }else{
            return $cant_pza * 4;
        }
    }
}
