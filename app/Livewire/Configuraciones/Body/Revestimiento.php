<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;


// api - base - Resvestimiento_api
use App\Services\base\Revestimiento_api;



class Revestimiento extends Component
{
    // API ==========================================================
    protected Revestimiento_api $revestimiento_api;

    public function boot(Revestimiento_api $revestimiento_api)
    {
        $this->revestimiento_api = $revestimiento_api;
    }



    // variables
    public $revestimientos = [];
    // mensaje 
    public string $mensaje = '';



    // constructor del componente o precargador de datos
    public function mount(Revestimiento_api $revestimiento_api)
    {
        // cargamos los datos de vidrio
        $this->revestimientos = $revestimiento_api->precioVidrios();
    }



    // actualizamos los precios de estructuras(perfilerias)
    public function actualizarRevestimiento()
    {
        // enviamos los datos a la api
        $respuesta = $this->revestimiento_api->actualizarPreciosRevestimientos($this->revestimientos);

        // mensaje de exito desde la api
        if ($respuesta['success']) {
            $this->mensaje = $respuesta['message'];

            // duracion del mensaje
            $this->js('
                setTimeout(() => {
                    $wire.set("mensaje", "");
                }, 3000);
            ');
        }
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.configuraciones.body.revestimiento');
    }
}
