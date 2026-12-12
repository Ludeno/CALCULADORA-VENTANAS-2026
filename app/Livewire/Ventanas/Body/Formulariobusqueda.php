<?php

namespace App\Livewire\Ventanas\Body;

use Livewire\Component;

class Formulariobusqueda extends Component
{
    public string $buscar = '';
    public string $fecha_inicial = '';
    public string $fecha_final = '';

    // Cada vez que cambia un campo, se avisa al listado
    public function updated($propiedad): void
    {
        $this->avisar();
    }

    public function limpiar(): void
    {
        $this->reset(['buscar', 'fecha_inicial', 'fecha_final']);
        $this->avisar();
    }

    private function avisar(): void
    {
        $this->dispatch(
            'ventanas.filtrar',
            buscar: $this->buscar,
            desde: $this->fecha_inicial,
            hasta: $this->fecha_final
        );
    }

    public function render()
    {
        return view('livewire.ventanas.body.formulariobusqueda');
    }
}