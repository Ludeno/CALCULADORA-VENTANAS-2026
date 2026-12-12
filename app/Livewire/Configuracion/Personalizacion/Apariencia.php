<?php

namespace App\Livewire\Configuracion\Personalizacion;

use App\Models\ConfiguracionSistema;
use App\Support\EscalaColores;
use Livewire\Component;

class Apariencia extends Component
{
    public $color_principal = EscalaColores::COLOR_BASE;

    public function mount()
    {
        $c = ConfiguracionSistema::actual();

        $this->color_principal = EscalaColores::esValido($c->color_principal)
            ? strtoupper($c->color_principal)
            : EscalaColores::COLOR_BASE;
    }

    public function restablecer()
    {
        $this->resetValidation();
        $this->color_principal = EscalaColores::COLOR_BASE;
    }

    public function guardar()
    {
        $datos = $this->validate([
            'color_principal' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'color_principal.required' => 'Elige un color.',
            'color_principal.regex' => 'El color debe tener el formato #RRGGBB, por ejemplo #2563BD.',
        ]);

        ConfiguracionSistema::actual()->update([
            'color_principal' => strtoupper($datos['color_principal']),
        ]);

        session()->flash('success', 'El color del menú se guardó correctamente.');

        // Recarga la página para que el menú lateral use el nuevo color.
        return $this->redirect(route('personalizacion.sistema', 'apariencia'));
    }

    public function render()
    {
        return view('livewire.configuracion.personalizacion.apariencia', [
            'escala' => EscalaColores::menu($this->color_principal),
        ]);
    }
}