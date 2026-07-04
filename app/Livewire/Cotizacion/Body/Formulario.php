<?php

namespace App\Livewire\Cotizacion\Body;

use Livewire\Component;


// api - base - Resvestimiento_api
use App\Services\base\Revestimiento_api;
// api - base - Cotizacion_api
use App\Services\base\Cotizacion_api;


class Formulario extends Component
{
    // API ==========================================================
    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }



    // revestimientos - form
    public $revestimientos = [];
    // datos del formlario para cotizar
    public float $alto;
    public float $ancho;
    public float $cantidad_hojas;
    public float $cantidad_ventanas;
    public float $option_linea;
    public string $option_revestimiento;
    public $resultado = [];



    // constructor del componente o precargador de datos
    public function mount(Revestimiento_api $revestimiento_api)
    {
        // cargamos los datos de vidrio
        $this->revestimientos = $revestimiento_api->precioVidrios();
    }



    // BTN cotizacion
    public function cotizacion()
    {
        $this->validate(
            [
                'alto' => 'required|numeric',
                'ancho' => 'required|numeric',
                'cantidad_hojas' => 'required|in:2,3,4',
                'cantidad_ventanas' => 'required|numeric',
                'option_linea' => 'required|numeric',
                'option_revestimiento' => 'required|string',
            ],
            [
                'alto.required' => 'El alto es requerido.',
                'ancho.required' => 'El ancho es requerido.',
                'cantidad_hojas.required' => 'La cantidad de hojas es requerida.',
                'cantidad_ventanas.required' => 'La cantidad de ventanas es requerida.',
                'option_linea.required' => 'La linea es requerida.',
                'option_revestimiento.required' => 'El revestimiento es requerido.',
                'alto.numeric' => 'El alto debe ser un número.',
                'ancho.numeric' => 'El ancho debe ser un número.',
                'cantidad_ventanas.numeric' => 'La cantidad de ventanas debe ser un número.',
            ]
        );

        try {
            // cotizamos
            $this->resultado = $this->cotizacion_api->cotizacion([
                'alto' => $this->alto,
                'ancho' => $this->ancho,
                'cantidad' => $this->cantidad_ventanas,
                'linea' => $this->option_linea,
                'cantidadHojas' => $this->cantidad_hojas,
                'vidrio' => $this->option_revestimiento,
                //'id_user' => $this->user_id
            ]);


            // enviamos el resultado completo a el componente Padre(Cotizacion.php)
            $this->dispatch(
                'cotizacion.ventana_agregada',
                $this->resultado
            );
            //
            $this->reset([
                'alto',
                'ancho',
                'cantidad_hojas',
                'cantidad_ventanas',
                'option_linea',
                'option_revestimiento',
            ]);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.body.formulario');
    }
}
