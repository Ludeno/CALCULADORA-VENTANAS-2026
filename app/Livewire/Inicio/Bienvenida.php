<?php

namespace App\Livewire\Inicio;

use App\Models\ConfiguracionSistema;
use Livewire\Component;

class Bienvenida extends Component
{
    public function render()
    {
        $config = ConfiguracionSistema::actual();

        return view('livewire.inicio.bienvenida', [
            'config' => $config,
            'imagenes' => $config->imagenes_inicio_urls,
        ]);
    }
}
