<?php

namespace App\Services\computosMetricos\body;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
use App\Services\computosMetricos\funciones\silicona;
use App\Services\computosMetricos\funciones\burlet;
use App\Services\computosMetricos\funciones\felpa;
use App\Services\computosMetricos\funciones\rodamientos;
use App\Services\computosMetricos\funciones\pico_de_loro;
use App\Services\computosMetricos\funciones\tornillos_por_jamba;
use App\Services\computosMetricos\funciones\tornillos_para_hoja;
use App\Services\computosMetricos\funciones\tornillos_para_fijar;
use App\Services\computosMetricos\funciones\tornillos_para_empotre;
// accesorios

class C_acc_computosMetricos
{
    public function __construct(
        private silicona $silicona,
        private burlet $burlet,
        private felpa $felpa,
        private rodamientos $rodamientos,
        private pico_de_loro $pdl,
        private tornillos_por_jamba $tpj,
        private tornillos_para_hoja $tph,
        private tornillos_para_fijar $tpf,
        private tornillos_para_empotre $tpe
    ) {}

    public function accesorios(array $body_cm, float $cantidadHojas)
    {

        $longitud_descuento = $body_cm["longitud_descuento"];
        $cantidad_pza = $body_cm["cant_calculada"];
        $perfil_aluminio = $body_cm["perfil_aluminio"];



        $siliconaCal = $this->silicona->silicona($perfil_aluminio);

        $BurletCal = $this->burlet->burlet($perfil_aluminio);

        $felpaCal = $this->felpa->felpa($perfil_aluminio, $longitud_descuento);

        $rodamientos = $this->rodamientos->rodamientos($cantidadHojas);

        $pico_de_loro = $this->pdl->pico_de_loro($cantidadHojas);

        $tornillos_por_jamba = $this->tpj->tornillos_por_jamba($longitud_descuento, $cantidad_pza);

        $tornillos_para_hoja = $this->tph->tornillo_para_hoja($cantidad_pza);

        $tornillos_para_fijar = $this->tpf->tornillos_para_fijar($cantidad_pza);

        $tornillos_para_empotre = $this->tpe->tornillos_para_empotre($longitud_descuento, $cantidad_pza);



        // retornamos en formamo json
        return [
            "silicona" => $siliconaCal,
            "burlet" => $BurletCal,
            "felpa" => $felpaCal,
            "rodamientos" => $rodamientos,
            "pico_de_loro" => $pico_de_loro,
            "tornillos_por_jamba" => $tornillos_por_jamba,
            "tornillos_para_hoja" => $tornillos_para_hoja,
            "tornillos_para_fijar" => $tornillos_para_fijar,
            "tornillos_para_empotre" => $tornillos_para_empotre
        ];
    }
}
