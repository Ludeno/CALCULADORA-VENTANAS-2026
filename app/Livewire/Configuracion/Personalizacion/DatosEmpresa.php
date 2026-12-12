<?php

namespace App\Livewire\Configuracion\Personalizacion;

use App\Models\ConfiguracionSistema;
use Livewire\Component;

class DatosEmpresa extends Component
{
    public $nombre_empresa = '';
    public $razon_social = '';
    public $nit = '';
    public $tipo_empresa = '';
    public $descripcion = '';

    public array $tipos = [
        'Sociedad de Responsabilidad Limitada',
        'Sociedad Anónima',
        'Empresa unipersonal',
        'Persona natural',
        'Otro',
    ];

    public function mount()
    {
        $c = ConfiguracionSistema::actual();

        $this->nombre_empresa = $c->nombre_empresa ?? '';
        $this->razon_social = $c->razon_social ?? '';
        $this->nit = $c->nit ?? '';
        $this->tipo_empresa = $c->tipo_empresa ?? '';
        $this->descripcion = $c->descripcion ?? '';
    }

    public function guardar()
    {
        $datos = $this->validate([
            'nombre_empresa' => ['required', 'string', 'max:255'],
            'razon_social' => ['nullable', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:50'],
            'tipo_empresa' => ['nullable', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        ConfiguracionSistema::actual()->update($datos);

        session()->flash('success', 'Los datos de la empresa se guardaron correctamente.');
    }

    public function render()
    {
        return view('livewire.configuracion.personalizacion.datos-empresa', [
            'config' => ConfiguracionSistema::actual(),
        ]);
    }
}