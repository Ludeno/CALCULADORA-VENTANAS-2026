<?php

namespace App\Livewire\Cotizacion\Body;

use Livewire\Attributes\On;
use Livewire\Component;
use App\Services\base\Cotizacion_api;
use App\Services\base\Materiales_api;
use App\Services\base\Revestimiento_api;
use Illuminate\Validation\Rule;

class Formulario extends Component
{
    // Estos servicios pertenecen al Laravel de la calculadora.
    // Obtienen el cálculo y los precios desde la API.
    protected Cotizacion_api $cotizacion_api;
    protected Revestimiento_api $revestimiento_api;
    protected Materiales_api $materiales_api;

    public function boot(
        Cotizacion_api $cotizacion_api,
        Revestimiento_api $revestimiento_api,
        Materiales_api $materiales_api
    ) {
        $this->cotizacion_api = $cotizacion_api;
        $this->revestimiento_api = $revestimiento_api;
        $this->materiales_api = $materiales_api;
    }

    public array $revestimientos = [];

    public ?float $alto = null;
    public ?float $ancho = null;
    public ?float $cantidad_hojas = null;
    public ?float $cantidad_ventanas = null;
    public ?float $option_linea = null;
    public ?int $option_revestimiento = null;

    public $resultado = [];
    public array $preliminar = [];

    public ?int $indice_edicion = null;
    public ?int $indice_detalle = null;

    public string $error_revestimientos = '';

    public ?float $ultima_linea = null;
    public ?int $ultimo_revestimiento = null;

    public function mount()
    {
        $this->revestimientos = [];
        $this->error_revestimientos = '';

        try {
            $vidrios = $this->revestimiento_api->precioVidrios();

            if (!is_array($vidrios)) {
                throw new \UnexpectedValueException(
                    'La API no devolvió el catálogo de vidrios.'
                );
            }

            foreach ($vidrios as $vidrio) {
                if (
                    !is_array($vidrio)
                    || !is_numeric($vidrio['id_precio_vidrio'] ?? null)
                    || (int) $vidrio['id_precio_vidrio'] <= 0
                    || !is_string($vidrio['tipo_vidrio'] ?? null)
                    || trim($vidrio['tipo_vidrio']) === ''
                ) {
                    throw new \UnexpectedValueException(
                        'La API devolvió un catálogo de vidrios incompleto.'
                    );
                }
            }

            $this->revestimientos = collect($vidrios)
                ->sortBy('tipo_vidrio')
                ->values()
                ->all();

            if (empty($this->revestimientos)) {
                $this->error_revestimientos =
                    'No hay vidrios disponibles. Regístrelos en Precios antes de cotizar.';
            }
        } catch (\Throwable $e) {
            report($e);

            $this->revestimientos = [];
            $this->error_revestimientos =
                'No se pudieron cargar los vidrios de la API. Recargue la página e inténtelo nuevamente.';
        }
    }

    public function nuevaVentana()
    {
        $this->indice_edicion = null;
        $this->indice_detalle = null;

        $this->limpiarFormulario();

        if ($this->ultima_linea !== null) {
            $this->option_linea = $this->ultima_linea;
        }

        $idsVidrios = collect($this->revestimientos)
            ->pluck('id_precio_vidrio')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (
            $this->ultimo_revestimiento !== null
            && in_array($this->ultimo_revestimiento, $idsVidrios, true)
        ) {
            $this->option_revestimiento = $this->ultimo_revestimiento;
        }
    }

    public function editarPreliminar(int $indice)
    {
        if (!isset($this->preliminar[$indice])) {
            return;
        }

        $fila = $this->preliminar[$indice];

        $this->resetValidation();

        $this->indice_edicion = $indice;
        $this->alto = (float) $fila['alto'];
        $this->ancho = (float) $fila['ancho'];
        $this->cantidad_hojas = (float) $fila['hojas'];
        $this->cantidad_ventanas = (float) $fila['cantidad'];
        $this->option_linea = (float) $fila['linea'];
        $this->option_revestimiento = (int) $fila['id_vidrio'];
    }

    #[On('cotizacion.editar_detalle')]
    public function editarDesdeDetalle(int $indice, array $datos)
    {
        $this->resetValidation();

        $this->indice_edicion = null;
        $this->indice_detalle = $indice;

        $this->alto = isset($datos['alto'])
            ? (float) $datos['alto']
            : null;

        $this->ancho = isset($datos['ancho'])
            ? (float) $datos['ancho']
            : null;

        $this->cantidad_hojas = isset($datos['hojas'])
            ? (float) $datos['hojas']
            : null;

        $this->cantidad_ventanas = isset($datos['cantidad'])
            ? (float) $datos['cantidad']
            : null;

        $this->option_linea = isset($datos['linea'])
            ? (float) $datos['linea']
            : null;

        // Un ID antiguo de la base local podría identificar otro vidrio en la API.
        // Si existe un nombre guardado, se resuelve por ese nombre.
        $idVidrio = $datos['id_vidrio'] ?? null;
        $nombreVidrio = $datos['vidrio'] ?? null;

        if (is_string($nombreVidrio) && $nombreVidrio !== '') {
            $encontrado = collect($this->revestimientos)
                ->firstWhere('tipo_vidrio', $nombreVidrio);

            $idVidrio = $encontrado['id_precio_vidrio'] ?? null;

            if ($idVidrio === null) {
                $this->addError(
                    'option_revestimiento',
                    'El vidrio guardado ya no está disponible en Precios. Seleccione el vidrio que corresponde.'
                );
            }
        }

        $this->option_revestimiento = $idVidrio !== null
            ? (int) $idVidrio
            : null;

        $this->dispatch('abrir-modal-cotizacion');
    }

    public function cancelarEdicion()
    {
        $this->indice_edicion = null;
        $this->indice_detalle = null;

        $this->limpiarFormulario();
    }

    private function limpiarFormulario()
    {
        $this->resetValidation();

        $this->reset([
            'alto',
            'ancho',
            'cantidad_hojas',
            'cantidad_ventanas',
            'option_linea',
            'option_revestimiento',
        ]);
    }

    public function cotizacion()
    {
        // Evitar reutilizar el resultado anterior cuando una petición falla.
        $this->resultado = [];

        $idsVidrios = collect($this->revestimientos)
            ->pluck('id_precio_vidrio')
            ->map(fn ($id) => (int) $id)
            ->all();

        $this->validate(
            [
                'alto' => ['required', 'numeric', 'gt:0'],
                'ancho' => ['required', 'numeric', 'gt:0'],
                'cantidad_hojas' => [
                    'required',
                    Rule::in([2, 3, 4]),
                ],
                'cantidad_ventanas' => [
                    'required',
                    'integer',
                    'min:1',
                ],
                'option_linea' => [
                    'required',
                    Rule::in([20, 25]),
                ],
                'option_revestimiento' => [
                    'required',
                    'integer',
                    Rule::in($idsVidrios),
                ],
            ],
            [
                'alto.required' => 'El alto es requerido.',
                'alto.gt' => 'El alto debe ser mayor que cero.',

                'ancho.required' => 'El ancho es requerido.',
                'ancho.gt' => 'El ancho debe ser mayor que cero.',

                'cantidad_hojas.required' => 'Seleccione la cantidad de hojas.',
                'cantidad_hojas.in' => 'Seleccione 2, 3 o 4 hojas.',

                'cantidad_ventanas.required' => 'Ingrese la cantidad de ventanas.',
                'cantidad_ventanas.integer' => 'Ingrese una cantidad entera.',
                'cantidad_ventanas.min' => 'La cantidad debe ser mayor que cero.',

                'option_linea.required' => 'Seleccione una línea.',
                'option_linea.in' => 'Seleccione la línea 20 o 25.',

                'option_revestimiento.required' => 'Seleccione un revestimiento.',
                'option_revestimiento.in' => 'Seleccione un revestimiento disponible.',
            ]
        );

        try {
            $this->resultado = $this->cotizacion_api->cotizacion([
                'alto' => $this->alto,
                'ancho' => $this->ancho,
                'cantidad' => $this->cantidad_ventanas,
                'linea' => $this->option_linea,
                'cantidadHojas' => $this->cantidad_hojas,
                'vidrio' => $this->option_revestimiento,
            ]);

            if (
                !is_array($this->resultado)
                || empty($this->resultado['informe_de_presupuesto'])
            ) {
                $this->resultado = [];

                session()->flash(
                    'error',
                    'No se pudo obtener una cotización válida.'
                );

                return;
            }

            $this->validarCostosMateriales($this->resultado);

            $vidrio = collect($this->revestimientos)->firstWhere(
                'id_precio_vidrio',
                $this->option_revestimiento
            );

            $fila = [
                'alto' => $this->alto,
                'ancho' => $this->ancho,
                'hojas' => $this->cantidad_hojas,
                'id_vidrio' => $this->option_revestimiento,
                'vidrio' => $vidrio['tipo_vidrio'] ?? '',
                'cantidad' => $this->cantidad_ventanas,
                'linea' => $this->option_linea,
                'resultado' => $this->resultado,
            ];

            $entrada = [
                'alto' => $this->alto,
                'ancho' => $this->ancho,
                'hojas' => $this->cantidad_hojas,
                'cantidad' => $this->cantidad_ventanas,
                'linea' => $this->option_linea,
                'id_vidrio' => $this->option_revestimiento,
            ];

            if ($this->indice_detalle !== null) {
                $this->dispatch(
                    'cotizacion.detalle_reemplazada',
                    indice: $this->indice_detalle,
                    ventana: array_merge(
                        $this->resultado,
                        ['entrada' => $entrada]
                    )
                );

                $this->ultima_linea = $this->option_linea;
                $this->ultimo_revestimiento = $this->option_revestimiento;

                $this->indice_detalle = null;
                $this->indice_edicion = null;

                $this->limpiarFormulario();

                return;
            }

            if (
                $this->indice_edicion !== null
                && isset($this->preliminar[$this->indice_edicion])
            ) {
                $this->preliminar[$this->indice_edicion] = $fila;
            } else {
                $this->preliminar[] = $fila;
            }

            $this->ultima_linea = $this->option_linea;
            $this->ultimo_revestimiento = $this->option_revestimiento;

            $this->indice_edicion = null;

            $this->limpiarFormulario();
            $this->guardarEnDetalle();
        } catch (\DomainException $e) {
            $this->resultado = [];
            session()->flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            $this->resultado = [];

            report($e);

            session()->flash(
                'error',
                'No se pudo realizar la cotización. Revise los datos y precios configurados.'
            );
        }
    }

    /**
     * Verifica materiales antes de añadir la ventana al detalle.
     * Se admiten cantidades cero y precios cero configurados explícitamente.
     */
    private function validarCostosMateriales(array $resultado): void
    {
        $materiales = data_get(
            $resultado,
            'presupuesto_ventana_p.body_materiales'
        );

        if (
            !is_array($materiales)
            || !is_array($resultado['computos_metricos_cm'] ?? null)
        ) {
            throw new \UnexpectedValueException(
                'La API devolvió una cotización incompleta.'
            );
        }

        $campos = [
            'para_estructura.perfil_riel_superior' => ['cantidad', 'Riel superior'],
            'para_estructura.perfil_riel_inferior' => ['cantidad', 'Riel inferior'],
            'para_estructura.perfil_jamba' => ['cantidad', 'Jamba'],
            'para_estructura.perfil_parante' => ['cantidad', 'Parante'],
            'para_estructura.perfil_gancho' => ['cantidad', 'Gancho'],
            'para_estructura.perfil_zocalo' => ['cantidad', 'Zócalo'],
            'para_estructura.perfil_union_de_hoja' => ['cantidad', 'Unión de hoja'],
            'para_estructura.vidrio_estructura' => ['cantidad', 'Vidrio'],
            'accesorios.silicona' => ['silicona', 'Silicona'],
            'accesorios.burlet' => ['burlet', 'Burlet'],
            'accesorios.felpa' => ['cantidad', 'Felpa'],
            'accesorios.rodamientos' => ['cantidad', 'Rodamientos'],
            'accesorios.pico_de_loro' => ['cantidad', 'Pico de loro'],
            'accesorios.tornillos_por_jamba' => ['cantidad', 'Tornillos por jamba'],
            'accesorios.tornillos_para_hoja' => ['cantidad', 'Tornillos para hoja'],
            'accesorios.tornillos_para_fijar' => ['cantidad', 'Tornillos para fijar'],
            'accesorios.tornillos_para_empotre' => ['cantidad', 'Tornillos para empotre'],
            'accesorios.ramplu' => ['cantidad', 'Ramplu'],
        ];

        $sinPrecio = [];
        $preciosCero = [];

        foreach ($campos as $ruta => [$claveCantidad, $nombre]) {
            $item = data_get($materiales, $ruta);

            $cantidad = is_array($item)
                ? ($item[$claveCantidad] ?? null)
                : null;

            $subtotal = is_array($item)
                ? ($item['precio_subtotal_bs'] ?? null)
                : null;

            // Tornillos para hoja conserva la clave histórica precio_linea_bs.
            $precio = is_array($item)
                ? (
                    $item['precio_lineal_bs']
                    ?? $item['precio_linea_bs']
                    ?? null
                )
                : null;

            if (
                !is_numeric($cantidad)
                || !is_finite((float) $cantidad)
                || (float) $cantidad < 0
                || !is_numeric($subtotal)
                || !is_finite((float) $subtotal)
                || (float) $subtotal < 0
            ) {
                throw new \UnexpectedValueException(
                    'La API devolvió cantidades o costos incompletos.'
                );
            }

            if ((float) $cantidad > 0) {
                if (
                    !is_numeric($precio)
                    || !is_finite((float) $precio)
                    || (float) $precio < 0
                ) {
                    $sinPrecio[] = $nombre;
                } elseif ((float) $precio === 0.0) {
                    $preciosCero[$ruta] = $nombre;
                } elseif ((float) $subtotal <= 0) {
                    $sinPrecio[] = $nombre;
                }
            }
        }

        if ($preciosCero !== []) {
            $sinPrecio = array_merge(
                $sinPrecio,
                $this->preciosCeroNoConfigurados(
                    $preciosCero,
                    $resultado
                )
            );
        }

        if ($sinPrecio !== []) {
            throw new \DomainException(
                'Revise los precios de estos materiales antes de cotizar: '
                . implode(', ', $sinPrecio)
                . '.'
            );
        }
    }

    /**
     * Consulta el catálogo solo cuando aparecen materiales utilizados con precio cero.
     */
    private function preciosCeroNoConfigurados(
        array $preciosCero,
        array $resultado
    ): array {
        $respuesta = $this->materiales_api->todos();

        $catalogo = is_array($respuesta)
            ? ($respuesta['materiales'] ?? null)
            : null;

        if (!is_array($catalogo)) {
            throw new \UnexpectedValueException(
                'No se pudieron verificar los precios cero.'
            );
        }

        $invalidos = [];

        $linea = (float) data_get(
            $resultado,
            'computos_metricos_cm.cabecera.linea',
            0
        );

        foreach ($preciosCero as $ruta => $nombre) {
            [$grupo, $clave] = explode('.', $ruta, 2);

            $esVidrio = $clave === 'vidrio_estructura';

            $tipo = $esVidrio
                ? 'revestimiento'
                : ($grupo === 'para_estructura' ? 'perfil' : 'accesorio');

            $campoNombre = $esVidrio
                ? 'tipo_vidrio'
                : ($tipo === 'perfil' ? 'estructura' : 'accesorio');

            $campoPrecio = $esVidrio
                ? 'precio'
                : 'precio_unitario';

            $buscado = $esVidrio
                ? data_get(
                    $resultado,
                    'presupuesto_ventana_p.body_materiales.para_estructura.vidrio_estructura.tipo_vidrio'
                )
                : (
                    $clave === 'tornillos_para_hoja'
                    ? 'tornillos_6x3/8_para_hoja'
                    : $clave
                );

            $filas = $catalogo[$tipo] ?? null;

            if (
                !is_array($filas)
                || !is_string($buscado)
                || isset($respuesta['errores'][$tipo])
            ) {
                $invalidos[] = $nombre;
                continue;
            }

            $coincidencias = array_values(
                array_filter(
                    $filas,
                    static fn ($fila) =>
                        is_array($fila)
                        && ($fila[$campoNombre] ?? null) === $buscado
                        && empty($fila['deleted_at'])
                )
            );

            if (count($coincidencias) !== 1) {
                $invalidos[] = $nombre;
                continue;
            }

            $fila = $coincidencias[0];
            $base = $fila[$campoPrecio] ?? null;

            if (
                !is_numeric($base)
                || !is_finite((float) $base)
                || (float) $base < 0
            ) {
                $invalidos[] = $nombre;
                continue;
            }

            $precio = (float) $base;

            if ($esVidrio) {
                $divisor = $fila['dividir_el_precio'] ?? null;

                if (
                    !is_numeric($divisor)
                    || !is_finite((float) $divisor)
                    || (float) $divisor <= 0
                ) {
                    $invalidos[] = $nombre;
                    continue;
                }

                $precio /= (float) $divisor;
            } elseif (
                $tipo === 'perfil'
                && $clave !== 'perfil_union_de_hoja'
                && $linea === 20.0
            ) {
                $descuento = $fila['porcentaje_descuento_para_lineas_20'] ?? null;

                if (
                    !is_numeric($descuento)
                    || !is_finite((float) $descuento)
                    || (float) $descuento < 0
                    || (float) $descuento > 100
                ) {
                    $invalidos[] = $nombre;
                    continue;
                }

                $precio *= 1 - ((float) $descuento / 100);
            }

            if ($precio !== 0.0) {
                $invalidos[] = $nombre;
            }
        }

        return $invalidos;
    }

    public function quitarPreliminar(int $indice)
    {
        unset($this->preliminar[$indice]);

        $this->preliminar = array_values($this->preliminar);
        $this->indice_edicion = null;
    }

    public function guardarEnDetalle()
    {
        if (empty($this->preliminar)) {
            return;
        }

        foreach ($this->preliminar as $fila) {
            $this->dispatch(
                'cotizacion.ventana_agregada',
                array_merge(
                    $fila['resultado'],
                    [
                        'entrada' => [
                            'alto' => $fila['alto'],
                            'ancho' => $fila['ancho'],
                            'hojas' => $fila['hojas'],
                            'cantidad' => $fila['cantidad'],
                            'linea' => $fila['linea'],
                            'id_vidrio' => $fila['id_vidrio'],
                        ],
                    ]
                )
            );
        }

        $cantidad = count($this->preliminar);

        $this->preliminar = [];

        session()->flash(
            'exito',
            $cantidad === 1
                ? 'Se guardó 1 ventana en el detalle de cotización.'
                : "Se guardaron {$cantidad} ventanas en el detalle de cotización."
        );
    }

    public function render()
    {
        return view('livewire.cotizacion.body.formulario');
    }
}