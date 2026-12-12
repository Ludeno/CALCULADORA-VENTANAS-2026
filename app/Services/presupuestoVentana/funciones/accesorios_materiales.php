<?php

namespace app\Services\presupuestoVentana\funciones;

use Illuminate\Http\Request;


// services ============================================================
// inicializadores
// cotizacion preliminar - funciones
// computos metricos - funciones
// presupuesto ventana
use App\Services\presupuestoVentana\funciones\silicona_acc;
use App\Services\presupuestoVentana\funciones\burlet_acc;
use App\Services\presupuestoVentana\funciones\felpa_acc;
use App\Services\presupuestoVentana\funciones\rodamientos_acc;
use App\Services\presupuestoVentana\funciones\pico_de_loro_acc;
use App\Services\presupuestoVentana\funciones\tornillos_por_jamba_acc;
use App\Services\presupuestoVentana\funciones\tornillos_para_hoja_acc;
use App\Services\presupuestoVentana\funciones\tornillos_para_fijar_acc;
use App\Services\presupuestoVentana\funciones\tornillos_para_empotre_acc;
use App\Services\presupuestoVentana\funciones\ramplu_acc;

class accesorios_materiales
{
    // constructor
    public function __construct(
        private silicona_acc $silicona_acc,
        private burlet_acc $burlet_acc,
        private felpa_acc $felpa_acc,
        private rodamientos_acc $rodamientos_acc,
        private pico_de_loro_acc $pico_de_loro_acc,
        private tornillos_por_jamba_acc $tornillos_por_jamba_acc,
        private tornillos_para_hoja_acc $tornillos_para_hoja_acc,
        private tornillos_para_fijar_acc $tornillos_para_fijar_acc,
        private tornillos_para_empotre_acc $tornillos_para_empotre_acc,
        private ramplu_acc $ramplu_acc
    ) {}

    public function accesorios_materiales(array $computos_metricos)
    {
        $accesorios_cm = $computos_metricos["cuerpo_accesorios"];



        $silicona_acc = $this->silicona_acc->silicona_acc($accesorios_cm);

        $burlet_acc = $this->burlet_acc->burlet_acc($accesorios_cm);

        $felpa_acc = $this->felpa_acc->felpa_acc($accesorios_cm);

        $rodamientos_acc = $this->rodamientos_acc->rodamientos_acc($accesorios_cm);

        $pico_de_loro_acc = $this->pico_de_loro_acc->pico_de_loro_acc($accesorios_cm);

        $tornillos_por_jamba_acc = $this->tornillos_por_jamba_acc->tornillos_por_jamba_acc($accesorios_cm);

        $tornillos_para_hoja_acc = $this->tornillos_para_hoja_acc->tornillos_para_hoja_acc($accesorios_cm);

        $tornillos_para_fijar_acc = $this->tornillos_para_fijar_acc->tornillos_para_fijar_acc($accesorios_cm);

        $tornillos_para_empotre_acc = $this->tornillos_para_empotre_acc->tornillos_para_empotre_acc($accesorios_cm);

        $ramplu_acc = $this->ramplu_acc->ramplu_acc($tornillos_para_empotre_acc);



        // retornamos en json
        return [
            "silicona" => $silicona_acc,
            "burlet" => $burlet_acc,
            "felpa" => $felpa_acc,
            "rodamientos" => $rodamientos_acc,
            "pico_de_loro" => $pico_de_loro_acc,
            "tornillos_por_jamba" => $tornillos_por_jamba_acc,
            "tornillos_para_hoja" => $tornillos_para_hoja_acc,
            "tornillos_para_fijar" => $tornillos_para_fijar_acc,
            "tornillos_para_empotre" => $tornillos_para_empotre_acc,
            "ramplu" => $ramplu_acc
        ];
    }
}
