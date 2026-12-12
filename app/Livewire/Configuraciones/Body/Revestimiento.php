<?php

namespace App\Livewire\Configuraciones\Body;

use Livewire\Component;

// API externa de revestimientos
use App\Services\base\Revestimiento_api;

class Revestimiento extends Component
{
    // API ==========================================================
    protected Revestimiento_api $revestimiento_api;

    public function boot(Revestimiento_api $revestimiento_api)
    {
        $this->revestimiento_api = $revestimiento_api;
    }

    // VARIABLES ====================================================
    public $revestimientos = [];

    // Mensaje
    public string $mensaje = '';

    // Confirmación de eliminación
    public ?int $id_eliminar_revestimiento = null;

    // Variables para crear revestimientos
    public string $tipo_vidrio = '';
    public float $precio = 0.00;
    public float $dividir = 4.20;

    // CARGAR DATOS =================================================
    public function mount(Revestimiento_api $revestimiento_api)
    {
        // Obtener datos desde la API externa original
        $datos = $revestimiento_api->precioVidrios();

        // Evitar que la variable reciba null
        $this->revestimientos = is_array($datos) ? $datos : [];
    }

    // ACTUALIZAR PRECIOS ===========================================
    public function actualizarRevestimiento()
    {
        // Enviar datos a la API externa
        $respuesta = $this->revestimiento_api
            ->actualizarPreciosRevestimientos($this->revestimientos);

        // Comprobar respuesta
        if (
            is_array($respuesta) &&
            ($respuesta['success'] ?? false)
        ) {
            $this->mensaje = $respuesta['message']
                ?? 'Precios actualizados correctamente.';

            // Limpiar mensaje después de 3 segundos
            $this->js('
                setTimeout(() => {
                    $wire.set("mensaje", "");
                }, 3000);
            ');
        }
    }

    // CONFIRMAR ELIMINACIÓN ========================================
    public function confirmarEliminar(int $id_revestimiento)
    {
        $this->id_eliminar_revestimiento = $id_revestimiento;
    }

    // ELIMINAR REVESTIMIENTO =======================================
    public function eliminarRevestimiento()
    {
        // Evitar eliminar sin un identificador seleccionado
        if ($this->id_eliminar_revestimiento === null) {
            return;
        }

        // Enviar solicitud a la API externa original
        $respuesta = $this->revestimiento_api
            ->eliminarRevestimiento($this->id_eliminar_revestimiento);

        // Comprobar respuesta
        if (
            is_array($respuesta) &&
            ($respuesta['success'] ?? false)
        ) {
            $this->mensaje = $respuesta['message']
                ?? 'Revestimiento eliminado correctamente.';

            // Limpiar mensaje después de 3 segundos
            $this->js('
                setTimeout(() => {
                    $wire.set("mensaje", "");
                }, 3000);
            ');

            // Recargar datos desde la API
            $datos = $this->revestimiento_api->precioVidrios();

            $this->revestimientos = is_array($datos)
                ? $datos
                : [];

            // Limpiar identificador
            $this->id_eliminar_revestimiento = null;

            // Cerrar modal
            $this->dispatch('cerrar-modal');
        }
    }

    // CREAR REVESTIMIENTO ==========================================
    public function crearRevestimiento()
    {
        // Validación de datos
        $this->validate(
            [
                'tipo_vidrio' => 'required|string',
                'precio' => 'required|numeric',
                'dividir' => 'required|numeric',
            ],
            [
                'tipo_vidrio.required' => 'El revestimiento es obligatorio.',
                'tipo_vidrio.string' => 'El revestimiento debe ser un texto válido.',
                'precio.required' => 'El precio es obligatorio.',
                'precio.numeric' => 'El precio debe ser un número.',
                'dividir.required' => 'El campo Dividir precio es obligatorio.',
                'dividir.numeric' => 'El campo Dividir precio debe ser un número.',
            ]
        );

        try {
            // Preparar datos para la API
            $nuevo_revestimiento = [
                'tipo_vidrio' => $this->tipo_vidrio,
                'precio' => $this->precio,
                'dividir_el_precio' => $this->dividir,
            ];

            // Enviar datos a la API externa original
            $respuesta = $this->revestimiento_api
                ->crearRevestimiento($nuevo_revestimiento);

            // Comprobar respuesta
            if (
                is_array($respuesta) &&
                ($respuesta['success'] ?? false)
            ) {
                $this->mensaje = $respuesta['message']
                    ?? 'Revestimiento creado correctamente.';

                // Limpiar mensaje después de 3 segundos
                $this->js('
                    setTimeout(() => {
                        $wire.set("mensaje", "");
                    }, 3000);
                ');

                // Cerrar modal
                $this->dispatch('cerrar-modal');

                // Limpiar formulario
                $this->tipo_vidrio = '';
                $this->precio = 0.00;
                $this->dividir = 4.20;

                // Recargar datos desde la API
                $datos = $this->revestimiento_api->precioVidrios();

                $this->revestimientos = is_array($datos)
                    ? $datos
                    : [];
            }

        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    // RENDERIZAR VISTA =============================================
    public function render()
    {
        return view('livewire.configuraciones.body.revestimiento');
    }
}
