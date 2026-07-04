<?php

namespace App\Livewire\Cotizacion\Body;

use Livewire\Component;
use Livewire\Attributes\On;

class Resultado extends Component
{
    // resultados
    public array $presupuesto = [];
    // total
    public float $total = 0;



    #[On('cotizacion.lista_actualizada')]
    public function actualizar(array $presupuesto)
    {
        // se guarda en un arreglo
        $this->presupuesto[] = $presupuesto;

        // se calcula el total
        $this->total = collect($this->presupuesto)
            ->sum('precio_unitario_bs');
    }


    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.body.resultado');
    }
}
