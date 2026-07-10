<?php

namespace App\Livewire\Cotizacion;

use Livewire\Component;
use Livewire\Attributes\On;


// api - base - Cotizacion_api
use App\Services\base\Cotizacion_api;


class Cotizacion extends Component
{
    //API =====================================================================
    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }



    // variables 
    public array $cotizaciones = [];



    // nos llega el json de la api desde el componente Formulario.php
    #[On('cotizacion.ventana_agregada')]
    public function agregarCotizacion(array $cotizacion)
    {
        $this->cotizaciones[] = $cotizacion;

        // se lo enviamos al componente Resultado.php
        $this->dispatch('cotizacion.lista_actualizada', $cotizacion);
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.cotizacion');
    }
}
