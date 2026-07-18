<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// api - base - Estructuras_api
use App\Services\base\Estrcuturas_api;


class Perfileria extends Component
{
    // variables
    public $estructuras = [];



    // constructor del componente o precargador de datos
    public function mount(Estrcuturas_api $estructuras_api)
    {
        // cargamos los datos de vidrio
        $this->estructuras = $estructuras_api->precioEstructuras();
    }



    public function render()
    {
        return view('livewire.configuraciones.body.perfileria');
    }
}
