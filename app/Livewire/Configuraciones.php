<?php

namespace App\Livewire;

use App\Models\Accesorio;
use App\Models\Descuento;
use App\Models\Linea;
use App\Models\Perfileria;
use App\Models\Revestimiento;
use Livewire\Component;

// api
use App\Services\ApiService;


class Configuraciones extends Component
{
    // TRAEMOS TODOS LOS DATOS DE PERFILERIA
    public $perfilerias;

    // TRAEMOS TODOS LOS DATOS DE ACCESORIO
    public $accesorios;



    // TRAEMOS TODOS LOS DATOS DE REVESTIMIENTOS
    public $revestimientos = [];



    // TRAEMOS TODOS LOS DATOS LOS DECUENTOS BASADOS EN LAS LINEAS 20 Y 25 Y TAMBIEN LO DE VIDRIOS
    public $descuentos_20;
    public $descuentos_25;
    public $vidrios_20;
    public $vidrios_25;



    public function mount(ApiService $api)
    {
        // cargamos todos los datos de de perfileria
        $this->perfilerias = Perfileria::all();

        //cargamos todos los datos de accesorios
        $this->accesorios = Accesorio::all();



        // cargamos todos los datos de revestimeintos
        $this->revestimientos = $api->precioVidrios();



        // cargamos solo los que son de la linea 20
        $linea20 = Linea::where('linea', '20')->first();
        $this->descuentos_20 = $linea20->descuentos;

        // cargamos solo los que son de la linea 25
        $linea25 = Linea::where('linea', '25')->first();
        $this->descuentos_25 = $linea25->descuentos;

        // cargamos solo los descuentos de vidrios de la linea 20
        $vidrios_20 = Linea::where('linea', '20')->first();
        $this->vidrios_20 = $vidrios_20->descuentosvidrios;

        // cargamos solo los descuentos de vidrios de la linea 25
        $vidrios_25 = Linea::where('linea', '25')->first();
        $this->vidrios_25 = $vidrios_25->descuentosvidrios;
    }


    
    public function render()
    {
        return view('livewire.configuraciones');
    }
}
