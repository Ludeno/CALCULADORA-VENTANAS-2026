<?php

namespace App\Livewire\Cotizacion;

use Livewire\Component;
use Livewire\Attributes\On;


class Cotizacion extends Component
{
    // variables 
    public array $cotizaciones = [];


    // nos llega el json de la api desde el componente Formulario.php
    #[On('cotizacion.ventana_agregada')]
    public function agregarCotizacion(array $cotizacion)
    {
        $this->cotizaciones[] = $cotizacion;

        // se lo enviamos al componente Resultado.php
        $this->dispatch('cotizacion.lista_actualizada', $cotizacion['informe_de_presupuesto']);
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.cotizacion');
    }
}
