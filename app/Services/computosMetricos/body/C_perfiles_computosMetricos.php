<?php

namespace app\Services\computosMetricos\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// accesorios

class C_perfiles_computosMetricos
{

    public function perfiles(array $body_cm, array $body_vidrio)
    {
        // computos metricos - body - perfiles
        $perfil_aluminio = $body_cm["perfil_aluminio"];
        // computos metricos - body - vidrio
        $alto_vidrio = $body_vidrio["l_alto_vidrio"];
        $ancho_vidrio = $body_vidrio["l_ancho_vidrio"];


        // vidrio medidas
        $vidrio_medidas = "{$alto_vidrio}cm x {$ancho_vidrio}cm";


        return [
            "perfil_riel_superior" => $perfil_aluminio["rs_cpa_aluminio"],
            "perfil_riel_inferior" => $perfil_aluminio["ri_cpa_aluminio"],
            "perfil_jamba" => $perfil_aluminio["ja_cpa_aluminio"],
            "perfil_parante" => $perfil_aluminio["pa_cpa_aluminio"],
            "perfil_gancho" => $perfil_aluminio["ga_cpa_aluminio"],
            "perfil_zocalo" => $perfil_aluminio["zo_cpa_aluminio"],
            "perfil_union_de_hoja" => $perfil_aluminio["uh_cpa_aluminio"],
            "vidrio_medidas" => $vidrio_medidas
        ];
    }
}
