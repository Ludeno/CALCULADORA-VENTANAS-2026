<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;


// api - base - Resvestimiento_api
use App\Services\base\Revestimiento_api;



class Revestimiento extends Component
{
    // API ==========================================================
    protected Revestimiento_api $revestimiento_api;

    public function boot(Revestimiento_api $revestimiento_api)
    {
        $this->revestimiento_api = $revestimiento_api;
    }



    // variables
    public $revestimientos = [];
    // mensaje 
    public string $mensaje = '';
    // confirmacion de eliminacion
    public ?int $id_eliminar_revestimiento = null;
    // variables para crear un nuevo revestimiento
    public string $tipo_vidrio;
    public float $precio;
    public float $dividir = 4.20;



    // constructor del componente o precargador de datos
    public function mount(Revestimiento_api $revestimiento_api)
    {
        // cargamos los datos de vidrio
        $this->revestimientos = $revestimiento_api->precioVidrios();
    }



    // actualizamos los precios de estructuras(perfilerias)
    public function actualizarRevestimiento()
    {
        // enviamos los datos a la api
        $respuesta = $this->revestimiento_api->actualizarPreciosRevestimientos($this->revestimientos);

        // mensaje de exito desde la api
        if ($respuesta['success']) {
            $this->mensaje = $respuesta['message'];

            // duracion del mensaje
            $this->js('
                setTimeout(() => {
                    $wire.set("mensaje", "");
                }, 3000);
            ');
        }
    }


    // confirmacion de eliminacion de revestimiento
    public function confirmarEliminar(int $id_revestimiento)
    {
        $this->id_eliminar_revestimiento = $id_revestimiento;
    }
    // eliminamos un revestimiento despues de la confirmacion del modal
    public function eliminarRevestimiento()
    {
        // enviamos a la api para eliminar
        $respuesta = $this->revestimiento_api->eliminarRevestimiento($this->id_eliminar_revestimiento);

        // recibimos el mensaje de exito desde la api
        if ($respuesta['success']) {
            $this->mensaje = $respuesta['message'];

            // duracion del mensaje
            $this->js('
                setTimeout(() => {
                    $wire.set("mensaje", "");
                }, 3000);
            ');

            // recargamos datos
            $this->revestimientos = $this->revestimiento_api->precioVidrios();

            // limpiar
            $this->id_eliminar_revestimiento = null;

            // cerrar modal
            $this->dispatch('cerrar-modal');
        }
    }



    // modal para crear mas revestimientos
    public function crearRevestimiento()
    {
        // validamos datos 
        $this->validate(
            [
                'tipo_vidrio' => 'required|string',
                'precio' => 'required|numeric',
                'dividir' => 'required|numeric'
            ],
            [
                'tipo_vidrio.required' => 'El Revestimiento es obligatorio.',
                'tipo_vidrio.string' => 'El revestimiento solo puede contener letras.',
                'precio.required' => 'El precio es obligatorio.',
                'precio.numeric' => 'El precio debe ser un número.',
                'dividir.required' => 'El campo Dividir precio es obligatorio.',
                'dividir.numeric' => 'El campo Dividir precio debe ser un número.',
            ]
        );

        try {
            // armamos el json
            $nuevo_revestimiento = [
                'tipo_vidrio' => $this->tipo_vidrio,
                'precio' => $this->precio,
                'dividir_el_precio' => $this->dividir
            ];

            // enviamos los datos a la api
            $respuesta = $this->revestimiento_api->crearRevestimiento($nuevo_revestimiento);

            // mensaje de exito desde la api
            if ($respuesta['success']) {
                $this->mensaje = $respuesta['message'];

                // duracion del mensaje
                $this->js(
                    'setTimeout(() => {
                        $wire.set("mensaje", "");
                    }, 3000);'
                );

                // cerrar modal
                $this->dispatch('cerrar-modal');

                // limpiar
                $this->tipo_vidrio = '';
                $this->precio = 0.00;
                $this->dividir = 4.20;

                // recargamos datos
                $this->revestimientos = $this->revestimiento_api->precioVidrios();
            }
            //
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.configuraciones.body.revestimiento');
    }
}
