<?php

namespace App\Livewire\Cotizacion\Body;

use App\Services\base\Cotizacion_api;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
    // datos del formlario para cliente (solo se usan nombre y celular)
    public string $ci = '';
    public string $nombre = '';
    public string $apellido_paterno = '';
    public string $apellido_materno = '';
    public string $celular = '';
    // id de la última cotización guardada (habilita el botón Imprimir)
    public ?int $ultima_cotizacion = null;
    // id de la cotización que se está editando (null = cotización nueva)
    public ?int $editando_id = null;



    // Al abrir la pantalla: si viene ?editar=ID, se carga esa cotización
    public function mount()
    {
        $id = (int) request()->query('editar', 0);

        if ($id > 0) {
            $this->cargar_para_editar($id);
        }
    }



    // Trae la cotización desde la API y la carga en la pantalla
    private function cargar_para_editar(int $id): void
    {
        try {
            $respuesta = $this->cotizacion_api->id_cotizacion($id);
            $datos = $respuesta['datos_cotizaciones'] ?? null;

            if (empty($datos)) {
                session()->flash('error', 'No se pudo cargar la cotización N° ' . $id . ' para editarla.');

                return;
            }

            $ventanas = $datos['ventanas'] ?? [];

            if (empty($ventanas)) {
                session()->flash('error', 'La cotización N° ' . $id . ' no tiene ventanas para editar.');

                return;
            }

            $cliente = $datos['clientes'] ?? [];

            $this->nombre = (string) ($cliente['nombre'] ?? '');
            $this->celular = (string) ($cliente['celular'] ?? '');

            $this->presupuesto = collect($ventanas)
                ->map(function ($ventana) {
                    return [
                        'computos_metricos_cm' => $ventana['computos_metricos_cm'] ?? [],
                        'presupuesto_ventana_p' => $ventana['presupuesto_ventana_p'] ?? [],
                        'informe_de_presupuesto' => $ventana['informe_de_presupuesto'] ?? [],
                    ];
                })
                ->values()
                ->all();

            $this->total = $this->calcular_total();
            $this->editando_id = $id;
            $this->ultima_cotizacion = null;
        } catch (\Throwable $e) {
            report($e);

            session()->flash('error', 'No se pudo conectar con la API para cargar la cotización N° ' . $id . '.');
        }
    }



    // suma del precio de todas las ventanas del detalle
    private function calcular_total(): float
    {
        return (float) collect($this->presupuesto)
            ->sum(fn($p) => $p['informe_de_presupuesto']['precio_unitario_bs'] ?? 0);
    }



    #[On('cotizacion.lista_actualizada')]
    public function actualizar(array $presupuesto)
    {
        // se guarda en un arreglo
        $this->presupuesto[] = $presupuesto;

        // hay una ventana nueva sin guardar: se debe guardar antes de imprimir
        $this->ultima_cotizacion = null;

        // se calcula el total
        $this->total = $this->calcular_total();
    }



    // Reemplaza una ventana del detalle (viene del modal de edición)
    #[On('cotizacion.detalle_reemplazada')]
    public function reemplazar(int $indice, array $ventana)
    {
        if (!isset($this->presupuesto[$indice])) {
            return;
        }

        $this->presupuesto[$indice] = $ventana;

        $this->total = $this->calcular_total();

        // la cotización cambió: se debe guardar de nuevo antes de imprimir
        $this->ultima_cotizacion = null;
    }



    // BTN Editar: envía la ventana al modal de edición
    public function editar_presupuesto(int $index)
    {
        $ventana = $this->presupuesto[$index] ?? null;

        if (!$ventana) {
            return;
        }

        $informe = $ventana['informe_de_presupuesto'] ?? [];
        $cabecera = $ventana['computos_metricos_cm']['cabecera'] ?? [];
        $entrada = $ventana['entrada'] ?? [];

        $this->dispatch(
            'cotizacion.editar_detalle',
            indice: $index,
            datos: [
                'alto' => $entrada['alto'] ?? ($informe['dimension_de_la_ventana']['alto'] ?? null),
                'ancho' => $entrada['ancho'] ?? ($informe['dimension_de_la_ventana']['ancho'] ?? null),
                'hojas' => $entrada['hojas'] ?? ($informe['nro_de_hojas'] ?? null),
                'cantidad' => $entrada['cantidad'] ?? ($informe['cantidad'] ?? null),
                'linea' => $entrada['linea'] ?? ($cabecera['linea'] ?? null),
                'id_vidrio' => $entrada['id_vidrio'] ?? null,
                'vidrio' => $cabecera['tipo_de_vidrio'] ?? null,
            ]
        );
    }



    // metodo para borrar un presupuesto del arreglo
    public function borrar_presupuesto(int $index){
        unset($this->presupuesto[$index]);

        // reindexamos el arreglo
        $this->presupuesto = array_values($this->presupuesto);

        // reclaculamos el total
        $this->total = $this->calcular_total();
    }



    // valida los datos del cliente (solo nombre y celular)
    private function validar_datos(): void
    {
        $this->validate(
            [
                'nombre' => 'required|string',
                'celular' => 'required|numeric',
            ],
            [
                'nombre.required' => 'El nombre es requerido.',
                'nombre.string' => 'El nombre debe ser solo letras.',
                'celular.required' => 'El celular es requerido.',
                'celular.numeric' => 'El celular debe ser solo números.',
            ]
        );
    }



    // arma el json que se envía a la API (mismo formato para guardar y para actualizar)
    private function armar_envio(): array
    {
        // datos del cotizador
        $usuario = Auth::user();
        $cotizacion = [
            'cotizador_id' => $usuario->id,
            'total_bs' => $this->total,
        ];

        // contrato de la API (mismas claves). Solo se cargan nombre y celular.
        $cliente = [
            'ci' => (string) $this->celular,
            'nombre' => $this->nombre,
            // La API (Laravel) convierte los textos vacíos en null y la tabla clientes no los acepta:
            // se envía un guion mientras la columna de la base de datos no admita vacíos.
            'apellido_paterno' => '-',
            'apellido_materno' => '-',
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

        return [
            'cliente' => $cliente,
            'cotizacion' => $cotizacion,
            'ventanas' => $cotizacion_ventana
        ];
    }



    // arma el texto del motivo cuando la API responde sin éxito
    private function motivo_error($respuesta): string
    {
        $motivo = is_array($respuesta)
            ? ($respuesta['message'] ?? $respuesta['mensaje'] ?? $respuesta['error'] ?? null)
            : null;

        // La API devuelve el detalle técnico en "error" (y la línea en "linea")
        if (is_array($respuesta) && !empty($respuesta['error']) && is_string($respuesta['error']) && $respuesta['error'] !== $motivo) {
            $motivo .= ' | Detalle: ' . $respuesta['error'];

            if (!empty($respuesta['linea'])) {
                $motivo .= ' (línea ' . $respuesta['linea'] . ' de la API)';
            }
        }

        if (is_array($respuesta) && !$motivo && !empty($respuesta['errors'])) {
            $motivo = json_encode($respuesta['errors'], JSON_UNESCAPED_UNICODE);
        }

        // Si la API no explica el motivo, se muestra su respuesta (recortada) para poder diagnosticar
        if (!$motivo) {
            $crudo = json_encode($respuesta, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
            $motivo = 'respuesta de la API: ' . mb_substr((string) $crudo, 0, 300);
        }

        return $motivo;
    }



    // BTN Guardar: guarda la cotización en la API y se queda en la pantalla
    public function guardar_cotizaciones()
    {
        $this->validar_datos();

        if (empty($this->presupuesto)) {
            session()->flash('error', 'Agregue al menos una ventana al detalle de cotización.');

            return;
        }

        try {
            // enviamos a la api con los datos del cliente y el json de las cotizaciones
            $respuesta = $this->cotizacion_api->guardar($this->armar_envio());

            // si la respuesta es true desde la api, recibimos el id de la cotizacion creada
            if (!empty($respuesta['success'])) {
                // recordamos la cotización guardada: habilita el botón Imprimir
                $this->ultima_cotizacion = (int) $respuesta['cotizaciones_id'];

                // vaciamos campos
                $this->reset([
                    'ci',
                    'nombre',
                    'apellido_paterno',
                    'apellido_materno',
                    'celular'
                ]);
                // vaciamos los campos de cotizacion
                $this->presupuesto = [];
                // vaciamos el total
                $this->total = 0;

                session()->flash('guardado', 'La cotización se guardó correctamente. Ya puede imprimirla.');

                return;
            }

            // La API respondió sin éxito: se registra la respuesta y se muestra el motivo
            Log::warning('La API no guardó la cotización', ['respuesta' => $respuesta]);

            session()->flash('error', 'No se pudo guardar la cotización. Motivo: ' . $this->motivo_error($respuesta));
        } catch (\Exception $e) {
            Log::error('Error al guardar la cotización: ' . $e->getMessage());

            session()->flash('error', $e->getMessage());
        }
    }



    // BTN Guardar cambios: actualiza la MISMA cotización (mismo N°)
    public function guardar_cambios()
    {
        if (!$this->editando_id) {
            return;
        }

        $this->validar_datos();

        if (empty($this->presupuesto)) {
            session()->flash('error', 'Agregue al menos una ventana al detalle de cotización.');

            return;
        }

        try {
            $id = $this->editando_id;

            $respuesta = $this->cotizacion_api->actualizar($id, $this->armar_envio());

            if (!empty($respuesta['success'])) {
                // habilita el botón Imprimir con el mismo N°
                $this->ultima_cotizacion = $id;

                $this->reset([
                    'ci',
                    'nombre',
                    'apellido_paterno',
                    'apellido_materno',
                    'celular'
                ]);
                $this->presupuesto = [];
                $this->total = 0;
                $this->editando_id = null;

                session()->flash('guardado', 'La cotización N° ' . $id . ' se actualizó correctamente. Ya puede imprimirla.');

                return;
            }

            Log::warning('La API no actualizó la cotización', ['respuesta' => $respuesta]);

            session()->flash('error', 'No se pudo actualizar la cotización. Motivo: ' . $this->motivo_error($respuesta));
        } catch (\Exception $e) {
            Log::error('Error al actualizar la cotización: ' . $e->getMessage());

            session()->flash('error', $e->getMessage());
        }
    }



    // BTN Cancelar edición: vuelve a la lista sin guardar nada
    public function cancelar_edicion()
    {
        $this->reset([
            'ci',
            'nombre',
            'apellido_paterno',
            'apellido_materno',
            'celular',
            'editando_id'
        ]);
        $this->presupuesto = [];
        $this->total = 0;

        return $this->redirect(route('ventanas.index'));
    }



    // renderizador de la vista
    public function render()
    {
        return view('livewire.cotizacion.body.resultado');
    }
}