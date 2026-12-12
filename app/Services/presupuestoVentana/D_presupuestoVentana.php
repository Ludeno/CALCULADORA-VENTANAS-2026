<?php

namespace app\Services\presupuestoVentana;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar
// computos metricos
// presupuesto ventana - body
use App\Services\presupuestoVentana\body\D_head_presupuestoVentana;
use App\Services\presupuestoVentana\body\D_materiales_presupuestoVentana;
use App\Services\presupuestoVentana\body\D_mano_de_obra_presupuestoVentana;
use App\Services\presupuestoVentana\body\D_gastos_generales_presupuestoVentana;
use App\Services\presupuestoVentana\body\D_utilidad_presupuestoVentana;
use App\Services\presupuestoVentana\body\D_impuestos_presupuestoVentana;
use App\Services\presupuestoVentana\body\D_precio_total_presupuestoVentana;

class D_presupuestoVentana
{
    // constructor
    public function __construct(
        private D_head_presupuestoVentana $cabecera,
        private D_materiales_presupuestoVentana $materiales,
        private D_mano_de_obra_presupuestoVentana $mano_de_obra,
        private D_gastos_generales_presupuestoVentana $gastos_generales,
        private D_utilidad_presupuestoVentana $utilidad,
        private D_impuestos_presupuestoVentana $impuestos,
        private D_precio_total_presupuestoVentana $precio_total
    ) {}

    public function presupuesto_ventana(float $alto, float $ancho, float $cantidad, float $cantidadHojas, array $computos_metricos, float $linea, string $tipoDeVidrio)
    {

        $cabecera = $this->cabecera->cabecera($alto, $ancho, $cantidad, $cantidadHojas);

        $body_materiales = $this->materiales->materiales($computos_metricos, $linea, $tipoDeVidrio);

        $body_mano_de_obra = $this->mano_de_obra->mano_de_obra($alto, $ancho);

        $body_gastos_generales = $this->gastos_generales->gastos_generales($body_materiales, $body_mano_de_obra);

        $body_utilidad = $this->utilidad->utilidad($body_materiales, $body_mano_de_obra, $body_gastos_generales);

        $body_impuestos = $this->impuestos->impuestos($body_materiales, $body_mano_de_obra, $body_gastos_generales, $body_utilidad);

        $precio_total = $this->precio_total->precioTotal($body_materiales, $body_mano_de_obra, $body_gastos_generales, $body_utilidad, $body_impuestos);
        


        // retornamos en formato json
        return [
            "cabecera" => $cabecera,
            "body_materiales" => $body_materiales,
            "body_mano_de_obra" => $body_mano_de_obra,
            "body_gastos_generales" => $body_gastos_generales,
            "body_utilidad" => $body_utilidad,
            "body_impuestos" => $body_impuestos,
            "precio_total" => $precio_total
        ];
    }
}
