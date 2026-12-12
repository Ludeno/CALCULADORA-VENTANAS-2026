<?php

namespace App\Services\computosMetricos;

use Illuminate\Http\Request;


// services ============================================================
// cotizacion preliminar - funciones
// computos metricos - body
use App\Services\computosMetricos\body\C_head_computosMetricos;
use App\Services\computosMetricos\body\C_cm_computosMetricos;
use App\Services\computosMetricos\body\C_vidrio_computosMetricos;
use App\Services\computosMetricos\body\C_acc_computosMetricos;
use App\Services\computosMetricos\body\C_perfiles_computosMetricos;
// accesorios

class C_computosMetricos
{
    // constructor
    public function __construct(
        private C_head_computosMetricos $head,
        private C_cm_computosMetricos $computos_metricos,
        private C_vidrio_computosMetricos $calVidrio,
        private C_acc_computosMetricos $accesorios,
        private C_perfiles_computosMetricos $perfiles
    ) {}

    // funcion para sacar la precotización
    public function computosMetricos(float $linea, float $alto, float $ancho, float $cantidad, float $cantidadHojas, string $tipoDeVidrio)
    {

        // cabecera de computos metricos
        $head = $this->head->computosMetricos($linea, $alto, $ancho, $cantidad, $cantidadHojas, $tipoDeVidrio);

        // cuerpo donde estara los computos metricos
        $body_cm = $this->computos_metricos->computosMetricos($linea, $alto, $ancho, $cantidad, $cantidadHojas, $tipoDeVidrio);

        // calculamos el vidrio
        $body_vidrio = $this->calVidrio->CalculoVidrio($body_cm, $cantidadHojas);

        // accesorios
        $body_accesorios = $this->accesorios->accesorios($body_cm, $cantidadHojas);

        // perfiles
        $body_perfiles = $this->perfiles->perfiles($body_cm, $body_vidrio);



        // retornamos datos en json
        return [
            "cabecera" => $head,
            "cuerpo_computos_metricos" => $body_cm,
            "cuerpo_vidrio" => $body_vidrio,
            "cuerpo_accesorios" => $body_accesorios,
            "cuerpo_perfiles" => $body_perfiles
        ];
    }
}
