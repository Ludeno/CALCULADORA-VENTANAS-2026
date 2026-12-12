<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana

class total_materiales
{
    public function totalMateriales(array $estructura, array $accesorios)
    {
        // estructura
        $perfil_rs = $estructura["perfil_riel_superior"];
        $perfil_ri = $estructura["perfil_riel_inferior"];
        $perfil_jamba = $estructura["perfil_jamba"];
        $perfil_parante = $estructura["perfil_parante"];
        $perfil_gancho = $estructura["perfil_gancho"];
        $perfil_zocalo = $estructura["perfil_zocalo"];
        $perfil_union_de_hoja = $estructura["perfil_union_de_hoja"];
        $vidrio_estructura = $estructura["vidrio_estructura"];

        // accesorios
        $silicona = $accesorios["silicona"];
        $burlet = $accesorios["burlet"];
        $felpa = $accesorios["felpa"];
        $rodamientos = $accesorios["rodamientos"];
        $pico_de_loro = $accesorios["pico_de_loro"];
        $tornillos_por_jamba = $accesorios["tornillos_por_jamba"];
        $tornillos_para_hoja = $accesorios["tornillos_para_hoja"];
        $tornillos_para_fijar = $accesorios["tornillos_para_fijar"];
        $tornillos_para_empotre = $accesorios["tornillos_para_empotre"];
        $ramplu = $accesorios["ramplu"];

        
        // total materiales
        $total_materiales = $perfil_rs["precio_subtotal_bs"] +
            $perfil_ri["precio_subtotal_bs"] +
            $perfil_jamba["precio_subtotal_bs"] +
            $perfil_parante["precio_subtotal_bs"] +
            $perfil_gancho["precio_subtotal_bs"] +
            $perfil_zocalo["precio_subtotal_bs"] +
            $perfil_union_de_hoja["precio_subtotal_bs"] +
            $vidrio_estructura["precio_subtotal_bs"] +
            $silicona["precio_subtotal_bs"] +
            $burlet["precio_subtotal_bs"] +
            $felpa["precio_subtotal_bs"] +
            $rodamientos["precio_subtotal_bs"] +
            $pico_de_loro["precio_subtotal_bs"] +
            $tornillos_por_jamba["precio_subtotal_bs"] +
            $tornillos_para_hoja["precio_subtotal_bs"] +
            $tornillos_para_fijar["precio_subtotal_bs"] +
            $tornillos_para_empotre["precio_subtotal_bs"] +
            $ramplu["precio_subtotal_bs"];


        // retornamos
        return $total_materiales;
    }
}
