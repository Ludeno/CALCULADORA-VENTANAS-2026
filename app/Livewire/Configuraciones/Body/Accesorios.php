<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// api - base - Accesorios_api
use App\Services\base\Accesorios_api;


class Accesorios extends Component
{
    // variables
    public $accesorios = [];



    // constructor del componente o precargador de datos
    public function mount(Accesorios_api $accesorios_api)
    {
        // cargamos los datos de vidrio
        $this->accesorios = $accesorios_api->precioAccesorios();
    }



    public function render()
    {
        return view('livewire.configuraciones.body.accesorios');
    }
}
