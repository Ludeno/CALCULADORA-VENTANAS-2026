<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// api - base - Estructuras_api
use App\Services\base\Estrcuturas_api;


class Perfileria extends Component
{
    // API ==========================================================
    protected Estrcuturas_api $estructuras_api;

    public function boot(Estrcuturas_api $estructuras_api)
    {
        $this->estructuras_api = $estructuras_api;
    }



    // variables
    public array $estructuras = [];
    // mensaje 
    public string $mensaje = '';



    // constructor del componente o precargador de datos
    public function mount(Estrcuturas_api $estructuras_api)
    {
        // cargamos los datos de vidrio
        $this->estructuras = $estructuras_api->precioEstructuras() ?? [];
    }



    // actualizamos los precios de estructuras(perfilerias)
    public function actualizarPerfileria()
    {
        // enviamos los datos a la api
        $respuesta = $this->estructuras_api->actualizarPreciosEstructuras($this->estructuras);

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



    public function render()
    {
        return view('livewire.configuraciones.body.perfileria');
    }
}
