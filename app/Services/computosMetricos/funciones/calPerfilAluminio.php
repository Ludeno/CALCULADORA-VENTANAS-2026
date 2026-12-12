<?php

namespace App\Services\computosMetricos\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class calPerfilAluminio
{
    public function CalcularPerfilAluminio(array $longitudDescuento, array $cantCalculada)
    {
        $rs_cpa_aluminio = $longitudDescuento["rs_md_longitud"] * $cantCalculada["rs_cc_cantidad"];
        $ri_cpa_aluminio = $longitudDescuento["ri_md_longitud"] * $cantCalculada["ri_cc_cantidad"];
        $ja_cpa_aluminio = $longitudDescuento["ja_md_longitud"] * $cantCalculada["ja_cc_cantidad"];
        $pa_cpa_aluminio = $longitudDescuento["pa_md_longitud"] * $cantCalculada["pa_cc_cantidad"];
        $ga_cpa_aluminio = $longitudDescuento["ga_md_longitud"] * $cantCalculada["ga_cc_cantidad"];
        $zo_cpa_aluminio = $longitudDescuento["zo_md_longitud"] * $cantCalculada["zo_cc_cantidad"];
        $uh_cpa_aluminio = $longitudDescuento["uh_md_longitud"] * $cantCalculada["uh_cc_cantidad"];

        return [
            "rs_cpa_aluminio" => $rs_cpa_aluminio,
            "ri_cpa_aluminio" => $ri_cpa_aluminio,
            "ja_cpa_aluminio" => $ja_cpa_aluminio,
            "pa_cpa_aluminio" => $pa_cpa_aluminio,
            "ga_cpa_aluminio" => $ga_cpa_aluminio,
            "zo_cpa_aluminio" => $zo_cpa_aluminio,
            "uh_cpa_aluminio" => $uh_cpa_aluminio
        ];
    }
}
