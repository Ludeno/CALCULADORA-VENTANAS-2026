<?php

namespace App\Livewire\Ventanas\Body;

use Livewire\Component;

// api - base - Cotizacion_api
use App\Services\base\Cotizacion_api;
use Carbon\Carbon;

class Listaventanas extends Component
{

    // variables
    public $cotizaciones = [];
    // select
    public int $id_cotizacion = 0;



    // constructor del componente o precargador de datos
    public function mount(Cotizacion_api $cotizacion_api)
    {
        // cargamos los datos de cotizaciones
        $this->cotizaciones = $cotizacion_api->cotizaciones();
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.ventanas.body.listaventanas');
    }
}
