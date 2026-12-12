<?php

namespace App\Livewire\Configuracion;

use App\Models\ConfiguracionSistema;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class PersonalizacionSistema extends Component
{
    use WithFileUploads;

    public $nombre_empresa = '';
    public $razon_social = '';
    public $nit = '';
    public $correo = '';
    public $celular = '';
    public $telefono = '';
    public $direccion = '';
    public $ciudad = '';

    public $logo;
    public $logo_actual = null;

    public function mount()
    {
        $configuracion = ConfiguracionSistema::first();

        if ($configuracion) {
            $this->nombre_empresa = $configuracion->nombre_empresa ?? '';
            $this->razon_social = $configuracion->razon_social ?? '';
            $this->nit = $configuracion->nit ?? '';
            $this->correo = $configuracion->correo ?? '';
            $this->celular = $configuracion->celular ?? '';
            $this->telefono = $configuracion->telefono ?? '';
            $this->direccion = $configuracion->direccion ?? '';
            $this->ciudad = $configuracion->ciudad ?? '';
            $this->logo_actual = $configuracion->logo;
        }
    }

    public function guardar()
    {
        $datos = $this->validate([
            'nombre_empresa' => ['required', 'string', 'max:255'],
            'razon_social' => ['nullable', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:50'],
            'correo' => ['nullable', 'email', 'max:255'],
            'celular' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        unset($datos['logo']);

        $configuracion = ConfiguracionSistema::first() ?? new ConfiguracionSistema();

        if (! $configuracion->exists) {
            $configuracion->fill([
                'nombre_sistema' => 'Calculadora de Ventanas',
                'color_principal' => '#2563EB',
                'color_secundario' => '#64748B',
                'tema' => 'claro',
            ]);
        }

        if ($this->logo) {
            if ($this->logo_actual) {
                Storage::disk('public')->delete($this->logo_actual);
            }

            $datos['logo'] = $this->logo->store('logos', 'public');
            $this->logo_actual = $datos['logo'];
            $this->logo = null;
        }

        $configuracion->fill($datos)->save();

        session()->flash('success', 'Los datos de la empresa se guardaron correctamente.');
    }

    public function render()
    {
        return view('livewire.configuracion.personalizacion-sistema');
    }
}