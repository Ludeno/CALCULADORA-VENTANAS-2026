<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// api - base - Accesorios_api
use App\Services\base\Accesorios_api;


class Accesorios extends Component
{
    // API ==========================================================
    protected Accesorios_api $accesorios_api;

    public function boot(Accesorios_api $accesorios_api)
    {
        $this->accesorios_api = $accesorios_api;
    }



    // variables
    public $accesorios = [];
    // mensaje 
    public string $mensaje = '';



    // constructor del componente o precargador de datos
    public function mount(Accesorios_api $accesorios_api)
    {
        // cargamos los datos de vidrio
        $this->accesorios = $accesorios_api->precioAccesorios();
    }



    // actualizamos los precios de estructuras(perfilerias)
    public function actualizarAccesorios()
    {
        // enviamos los datos a la api
        $respuesta = $this->accesorios_api->actualizarPreciosAccesorios($this->accesorios);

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
        return view('livewire.configuraciones.body.accesorios');
    }
}
