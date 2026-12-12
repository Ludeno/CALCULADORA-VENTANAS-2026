<?php

namespace App\Services;

use App\Models\Preciovidrio;
use Illuminate\Http\Request;


// services ============================================================
// presupuesto ventana
use App\Services\presupuestoVentana\D_presupuestoVentana;
// informe de presupuesto
use App\Services\informeDePresupuesto\B_informe_de_presupesto;
// cotizacion preliminar
use App\Services\cotizacionPreliminar\R1_cotPreliminar;
use App\Services\computosMetricos\C_computosMetricos;
// computos metricos

class A_calcular
{
    // constructor
    public function __construct(
        private R1_cotPreliminar $cotizacionPreliminar,
        private C_computosMetricos $computosMetricos,
        private B_informe_de_presupesto $informeDePresupuesto,
        private D_presupuestoVentana $presupuesto_ventana
    ) {}

    // funcion que calcula todo(PRINCIPAL)
    public function calcular(array $datos)
    {
        // nos llega el json con datos
        $alto = (float) $datos["alto"];
        $ancho = (float) $datos["ancho"];
        $cantidad = (float) $datos["cantidad"];
        $linea = (float) $datos["linea"];
        $cantidadHojas = (float) $datos["cantidadHojas"];
        // buscamos el id_precio_vidrio
        $tipoDeVidrio = Preciovidrio::where("id_precio_vidrio", $datos["vidrio"])->value('tipo_vidrio');



        // COMPUTOS METRICOS - DOCUMENTO 1 (CM)
        $computos_metricos = $this->computosMetricos->computosMetricos($linea, $alto, $ancho, $cantidad, $cantidadHojas, $tipoDeVidrio);

        // PRESUPUESTO VENTANA CORREDIZA LINEA - DOCUMENTO 2 (P)
        $presupuesto_ventana = $this->presupuesto_ventana->presupuesto_ventana($alto, $ancho, $cantidad, $cantidadHojas, $computos_metricos, $linea, $tipoDeVidrio);

        // INFORME DE PRESUPUESTO (TODOS LOS RESULTADOS)
        $informe_de_presupuesto = $this->informeDePresupuesto->informeDePresupuesto($alto, $ancho, $cantidad, $cantidadHojas, $presupuesto_ventana);

        // COTIZACION PRELIMINAR DE VENTANAS CORREDIZAS
        $cot_preliminar = $this->cotizacionPreliminar->cotizacionPreliminar($alto, $ancho, $cantidad, $cantidadHojas, $tipoDeVidrio, $linea);


        // DEVOLVEMOS EL RESULTADO
        return [
            "computos_metricos_cm" => $computos_metricos,
            "presupuesto_ventana_p" => $presupuesto_ventana,
            "informe_de_presupuesto" => $informe_de_presupuesto,
            "cotizacion_preliminar" => $cot_preliminar,
        ];
    }
}
