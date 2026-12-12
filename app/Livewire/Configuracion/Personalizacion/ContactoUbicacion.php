<?php

namespace App\Livewire\Configuracion\Personalizacion;

use App\Models\ConfiguracionSistema;
use Livewire\Component;

class ContactoUbicacion extends Component
{
    public $correo = '';
    public $celular = '';
    public $telefono = '';
    public $direccion = '';
    public $ciudad = '';

    public function mount()
    {
        $c = ConfiguracionSistema::actual();

        $this->correo = $c->correo ?? '';
        $this->celular = $c->celular ?? '';
        $this->telefono = $c->telefono ?? '';
        $this->direccion = $c->direccion ?? '';
        $this->ciudad = $c->ciudad ?? '';
    }

    public function guardar()
    {
        $datos = $this->validate([
            'correo' => ['nullable', 'email', 'max:255'],
            'celular' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:100'],
        ]);

        ConfiguracionSistema::actual()->update($datos);

        session()->flash('success', 'Los datos de contacto se guardaron correctamente.');
    }

    public function render()
    {
        return view('livewire.configuracion.personalizacion.contacto-ubicacion', [
            'config' => ConfiguracionSistema::actual(),
        ]);
    }
}