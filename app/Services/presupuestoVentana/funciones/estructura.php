<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana
use App\Services\presupuestoVentana\funciones\perfilRielSuperior;
use App\Services\presupuestoVentana\funciones\perfilRielInferior;
use App\Services\presupuestoVentana\funciones\perfilJamba;
use App\Services\presupuestoVentana\funciones\perfilParante;
use App\Services\presupuestoVentana\funciones\perfilGancho;
use App\Services\presupuestoVentana\funciones\perfilZocalo;
use App\Services\presupuestoVentana\funciones\perfilUnionDeHoja;
use App\Services\presupuestoVentana\funciones\tipoDeVidrio;

class estructura
{
    // constructor
    public function __construct(
        private perfilRielSuperior $perfilRielSuperior,
        private perfilRielInferior $perfilRielInferior,
        private perfilJamba $perfilJamba,
        private perfilParante $perfilParante,
        private perfilGancho $perfilGancho,
        private perfilZocalo $perfilZocalo,
        private perfilUnionDeHoja $perfilUnionDeHoja,
        private tipoDeVidrio $tipoDeVidrio
    ) {}

    public function estructura(array $computos_metricos, float $linea, string $tipoDeVidrio)
    {
        $vidrio_cm = $computos_metricos["cuerpo_vidrio"];
        $perfiles_cm = $computos_metricos["cuerpo_perfiles"];



        $perfil_rs = $this->perfilRielSuperior->perfilRielSuperior($perfiles_cm, $linea);

        $perfil_ri = $this->perfilRielInferior->perfilRielInferior($perfiles_cm, $linea);

        $perfil_jamba = $this->perfilJamba->perfilJamba($perfiles_cm, $linea);

        $perfil_parante = $this->perfilParante->perfilParante($perfiles_cm, $linea);

        $perfil_gancho = $this->perfilGancho->perfilGancho($perfiles_cm, $linea);

        $perfil_zocalo = $this->perfilZocalo->perfilZocalo($perfiles_cm, $linea);

        $perfil_union_de_hoja = $this->perfilUnionDeHoja->perfilUnionDeHoja($perfiles_cm);

        $tipo_de_vidrio = $this->tipoDeVidrio->tipoDeVidrio($vidrio_cm, $tipoDeVidrio);



        // retornamos el formato json 
        return [
            "perfil_riel_superior" => $perfil_rs,
            "perfil_riel_inferior" => $perfil_ri,
            "perfil_jamba" => $perfil_jamba,
            "perfil_parante" => $perfil_parante,
            "perfil_gancho" => $perfil_gancho,
            "perfil_zocalo" => $perfil_zocalo,
            "perfil_union_de_hoja" => $perfil_union_de_hoja,
            "vidrio_estructura" => $tipo_de_vidrio
        ];
    }
}
