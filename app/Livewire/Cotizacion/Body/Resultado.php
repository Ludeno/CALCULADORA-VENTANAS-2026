<?php

namespace App\Livewire\Cotizacion\Body;

use Livewire\Component;
use Livewire\Attributes\On;

class Resultado extends Component
{
    // resultado 
    public $presupuesto = [];



    // traemos el resultado del componente Formulario.php
    #[On('presupuesto')]
    public function resultadoActualizado(array $presupuesto){
        $this->presupuesto = $presupuesto;
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.body.resultado');
    }
}
