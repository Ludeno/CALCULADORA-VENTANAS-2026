<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// api - base - Resvestimiento_api
use App\Services\base\Revestimiento_api;

class Revestimiento extends Component
{
    //  api
    protected Revestimiento_api $revestimiento_api;

    // variable
    public $revestimientos = [];

    // precargamos la api en todo el componente
    public function boot(Revestimiento_api $revestimiento_api) {
        $this->revestimiento_api = $revestimiento_api;
    }

    // constructor del componente o precargador de datos
    public function mount() {
        // cargamos los datos de vidrio
        $this->revestimientos = $this->revestimiento_api->precioVidrios();
    }

    // renderizador de la vista
    public function render()
    {
        return view('livewire.configuraciones.body.revestimiento');
    }
}
