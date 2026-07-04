<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// api
use App\Services\ApiService;

class Revestimiento extends Component
{
    //  api
    protected ApiService $api;

    // variable
    public $revestimientos = [];

    // precargamos la api en todo el componente
    public function boot(ApiService $api) {
        $this->api = $api;
    }

    // constructor del componente o precargador de datos
    public function mount() {
        // cargamos los datos de vidrio
        $this->revestimientos = $this->api->precioVidrios();
    }

    // renderizador de la vista
    public function render()
    {
        return view('livewire.configuraciones.body.revestimiento');
    }
}
