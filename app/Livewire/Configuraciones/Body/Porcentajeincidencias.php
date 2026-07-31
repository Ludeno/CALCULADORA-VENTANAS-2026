<?php

namespace App\Livewire\Configuraciones\Body;

use App\Services\base\Porcentaje_incidencia_api;
use Livewire\Component;

class Porcentajeincidencias extends Component
{
    // API ==========================================================
    protected Porcentaje_incidencia_api $porcentaje_incidencia_api;

    public function boot(Porcentaje_incidencia_api $porcentaje_incidencia_api)
    {
        $this->porcentaje_incidencia_api = $porcentaje_incidencia_api;
    }



    // variables
    public $porcentaje_incidencias = [];
    // mensaje 
    public string $mensaje = '';



    // constructor del componente o precargador de datos
    public function mount(Porcentaje_incidencia_api $porcentaje_incidencia_api)
    {
        // cargamos los datos de los precio de mano de obra
        $this->porcentaje_incidencias = $porcentaje_incidencia_api->porcentajeIncidencia();
    }



    // actualizamos los precios del Porcentaje de incidencia
    public function actualizarPorcentajeIncidencias()
    {
        // enviamos los datos a la api
        $respuesta = $this->porcentaje_incidencia_api->actualizarPorcentajeIncidencia($this->porcentaje_incidencias);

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
        return view('livewire.configuraciones.body.porcentajeincidencias');
    }
}
