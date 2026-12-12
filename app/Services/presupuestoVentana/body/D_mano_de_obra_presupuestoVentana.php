<?php

namespace app\Services\presupuestoVentana\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana - funciones
use App\Services\presupuestoVentana\funciones\armado_y_estructurado;
use App\Services\presupuestoVentana\funciones\armado_vidrio_e_instalacion;
use App\Services\presupuestoVentana\funciones\subtotal_mano_de_obra;
use App\Services\presupuestoVentana\funciones\herramientas_porcentaje;
use App\Services\presupuestoVentana\funciones\impuesto_al_valor_agregado;
use App\Services\presupuestoVentana\funciones\total_mano_obra;

class D_mano_de_obra_presupuestoVentana
{
    // constructor
    public function __construct(
        private armado_y_estructurado $armado_y_estructurado,
        private armado_vidrio_e_instalacion $armado_vidrio_e_instalacion,
        private subtotal_mano_de_obra $subtotal_mano_de_obra,
        private herramientas_porcentaje $herramientas_porcentaje,
        private impuesto_al_valor_agregado $impuesto_al_valor_agregado,
        private total_mano_obra $total_mano_de_obra
    ) {}

    public function mano_de_obra(float $alto, float $ancho)
    {
        $armado_y_estructurado = $this->armado_y_estructurado->armado_y_estructurado($alto, $ancho);

        $armado_vidrio_e_instalacion = $this->armado_vidrio_e_instalacion->armado_vidrio_e_instalacion($alto, $ancho);

        $subtotal_mano_de_obra = $this->subtotal_mano_de_obra->subtotal_mano_de_obra($armado_y_estructurado, $armado_vidrio_e_instalacion);

        $herramientas_porcentaje = $this->herramientas_porcentaje->herramientas_porcentaje($subtotal_mano_de_obra);

        $impuesto_al_valor_agregado = $this->impuesto_al_valor_agregado->impuesto_al_valor_agregado($subtotal_mano_de_obra);

        $total_mano_de_obra = $this->total_mano_de_obra->total_mano_obra($armado_y_estructurado, $armado_vidrio_e_instalacion, $subtotal_mano_de_obra, $herramientas_porcentaje, $impuesto_al_valor_agregado);



        // retornamos en formato json
        return [
            "m_obra_armado_y_estructurado_de_perfiles" => $armado_y_estructurado,
            "m_obra_armado_vidrio_e_instalacion" => $armado_vidrio_e_instalacion,
            "subtotal_mano_de_obra" => $subtotal_mano_de_obra,
            "herramientas_%_del_subtotal_de_mano_de_obra" => $herramientas_porcentaje,
            "impuesto_al_valor_agregado_%_subtotal_m_o_mas_cargas_sociales" => $impuesto_al_valor_agregado,
            "total_mano_de_obra" => $total_mano_de_obra
        ];
    }
}
