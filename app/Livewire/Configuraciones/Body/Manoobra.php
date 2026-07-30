<?php

namespace App\Livewire\Configuraciones\Body;

use App\Services\base\Manoobra_api;
use Livewire\Component;

class Manoobra extends Component
{
    // API ==========================================================
    protected Manoobra_api $mano_obra_api;

    public function boot(Manoobra_api $mano_obra_api)
    {
        $this->mano_obra_api = $mano_obra_api;
    }



    // variables
    public $mano_obras = [];
    // mensaje 
    public string $mensaje = '';



    // constructor del componente o precargador de datos
    public function mount(Manoobra_api $mano_obra_api)
    {
        // cargamos los datos de los precio de mano de obra
        $this->mano_obras = $mano_obra_api->precioManoobra();
    }



    // actualizamos los precios de Mano de obra
    public function actualizarManoObra()
    {
        // enviamos los datos a la api
        $respuesta = $this->mano_obra_api->actualizarPreciosManoobra($this->mano_obras);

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
        return view('livewire.configuraciones.body.manoobra');
    }
}
