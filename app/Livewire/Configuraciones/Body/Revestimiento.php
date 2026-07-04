<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;


// api - base - Resvestimiento_api
use App\Services\base\Revestimiento_api;



class Revestimiento extends Component
{

    // variables
    public $revestimientos = [];



    // constructor del componente o precargador de datos
    public function mount(Revestimiento_api $revestimiento_api) {
        // cargamos los datos de vidrio
        $this->revestimientos = $revestimiento_api->precioVidrios();
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.configuraciones.body.revestimiento');
    }
}
