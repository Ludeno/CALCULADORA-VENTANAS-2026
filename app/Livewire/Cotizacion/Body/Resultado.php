<?php

namespace App\Livewire\Cotizacion\Body;

use App\Services\base\Cotizacion_api;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\Attributes\On;

class Resultado extends Component
{
    // API ==========================================================
    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }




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



    // metodo para borrar un presupuesto del arreglo 
    public function borrar_presupuesto(int $index){
        unset($this->presupuesto[$index]);

        // reindexamos el arreglo
        $this->presupuesto = array_values($this->presupuesto);

        // reclaculamos el total
        $this->total = collect($this->presupuesto)
            ->sum(fn($p) => $p['informe_de_presupuesto']['precio_unitario_bs'] ?? 0);
    }



    // BTN guardamos cotizacion
    public function guardar_cotizaciones()
    {
        $this->validate(
            [
                'ci' => 'required',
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
            $respuesta = $this->cotizacion_api->guardar([
                'cliente' => $cliente,
                'cotizacion' => $cotizacion,
                'ventanas' => $cotizacion_ventana
            ]);


            // se la respuesta es true desde la api, recibimos el id de la cotizacion creada en la api
            if ($respuesta['success']) {
                // vaciamos campos 
                $this->reset([
                    'ci',
                    'nombre',
                    'apellido_paterno',
                    'apellido_materno',
                    'celular'
                ]);
                //vaciamos los campos de cotizacion
                $this->presupuesto = [];
                // vaciamos el total
                $this->total = 0;
                //

                // mandamos al pdf
                return redirect()->route(
                    'pdf.cotizacion',
                    [
                        'cotizacion' => $respuesta['cotizaciones_id'],
                    ]
                );
            }
            //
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
