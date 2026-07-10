<?php

namespace App\Livewire\Cotizacion\Body;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class Resultado extends Component
{
    // resultados
    public array $presupuesto = [];
    // abrir modal
    public bool $mostrar_modal = false;
    // total
    public float $total = 0;
    // datos del formlario para cliente
    public string $ci;
    public string $nombre;
    public string $apellido_paterno;
    public string $apellido_materno;
    public string $celular;



    #[On('cotizacion.lista_actualizada')]
    public function actualizar(array $presupuesto)
    {
        // se guarda en un arreglo
        $this->presupuesto[] = $presupuesto;

        // se calcula el total
        $this->total = collect($this->presupuesto)
            ->sum(fn($p) => $p['informe_de_presupuesto']['precio_unitario_bs'] ?? 0);
    }




    // BTN guardamos cotizacion
    public function guardar_cotizaciones()
    {
        $this->validate(
            [
                'ci' => 'required|string',
                'nombre' => 'required|string',
                'apellido_paterno' => 'required|string',
                'apellido_materno' => 'required|string',
                'celular' => 'numeric',
            ],
            [
                'ci.required' => 'El CI es requerido.',
                'nombre.required' => 'El nombre es requerido.',
                'apellido_paterno.required' => 'El apellido paterno es requerido.',
                'apellido_materno.required' => 'El apellido materno es requerido.',
                'nombre.string' => 'El nombre debe ser solo letras.',
                'apellido_paterno.string' => 'El apellido paterno debe ser solo letras.',
                'apellido_materno.string' => 'El apellido materno debe ser solo letras.',
                'celular.numeric' => 'El celular debe de ser solo números.',
            ]
        );

        try {
            // datos del cotizador
            $usuario = Auth::user();
            $cotizacion = [
                'cotizador_id' => $usuario->id,
                'total_bs' => $this->total,
            ];

            // datos del cliente 
            $cliente = [
                'ci' => $this->ci,
                'nombre' => $this->nombre,
                'apellido_paterno' => $this->apellido_paterno,
                'apellido_materno' => $this->apellido_materno,
                'celular' => $this->celular,
            ];

            // json acomodado
            $cotizacion_ventana = [
                'ventanas' => collect($this->presupuesto)
                    ->map(function ($cotizacion) {
                        return [
                            'computos_metricos_cm' => $cotizacion['computos_metricos_cm'],
                            'presupuesto_ventana_p' => $cotizacion['presupuesto_ventana_p'],
                            'informe_de_presupuesto' => $cotizacion['informe_de_presupuesto'],
                        ];
                    })->toArray()
            ];

            // enviamos a la api con los datos del cliente y el json de las cotizaciones
            $test = ([
                'cliente' => $cliente,
                'cotizacion' => $cotizacion,
                'ventanas' => $cotizacion_ventana
            ]);

            dd($test);

            // vaciamos campos 
            $this->reset([
                'ci',
                'nombre',
                'apellido_paterno',
                'apellido_materno',
                'celular'
            ]);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.body.resultado');
    }
}
