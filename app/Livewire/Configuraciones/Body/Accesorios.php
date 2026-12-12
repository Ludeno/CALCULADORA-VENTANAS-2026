<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// API externa de accesorios
use App\Services\base\Accesorios_api;

class Accesorios extends Component
{
    // API ==========================================================
    protected Accesorios_api $accesorios_api;

    public function boot(Accesorios_api $accesorios_api)
    {
        $this->accesorios_api = $accesorios_api;
    }

    // VARIABLES ====================================================
    public $accesorios = [];

    // Mensaje
    public string $mensaje = '';

    // CARGAR DATOS =================================================
    public function mount(Accesorios_api $accesorios_api)
    {
        // Obtener los accesorios desde la API externa
        $datos = $accesorios_api->precioAccesorios();

        // Evitar asignar null u otros tipos no válidos
        $this->accesorios = is_array($datos) ? $datos : [];
    }

    // ACTUALIZAR PRECIOS ===========================================
    public function actualizarAccesorios()
    {
        // Enviar los datos a la API original
        $respuesta = $this->accesorios_api
            ->actualizarPreciosAccesorios($this->accesorios);

        // Comprobar respuesta de la API
        if (
            is_array($respuesta) &&
            ($respuesta['success'] ?? false)
        ) {
            $this->mensaje = $respuesta['message'] ?? 'Precios actualizados correctamente.';

            // Duración del mensaje
            $this->js('
                setTimeout(() => {
                    $wire.set("mensaje", "");
                }, 3000);
            ');
        }
    }

    // VISTA ========================================================
    public function render()
    {
        return view('livewire.configuraciones.body.accesorios');
    }
}
