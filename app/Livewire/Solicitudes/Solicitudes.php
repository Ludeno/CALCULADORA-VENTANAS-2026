<?php

namespace App\Livewire\Solicitudes;

use App\Services\base\Cotizacion_api;
use App\Services\base\Materiales_api;
use App\Services\CostosSolicitud;
use Carbon\Carbon;
use Livewire\Component;

class Solicitudes extends Component
{
    protected Cotizacion_api $cotizacion_api;
    protected Materiales_api $materiales_api;
    protected CostosSolicitud $costos_solicitud;

    public function boot(
        Cotizacion_api $cotizacion_api,
        Materiales_api $materiales_api,
        CostosSolicitud $costos_solicitud
    ) {
        $this->cotizacion_api = $cotizacion_api;
        $this->materiales_api = $materiales_api;
        $this->costos_solicitud = $costos_solicitud;
    }

    public array $cotizaciones = [];
    public string $buscar = '';
    public string $error = '';
    public string $aviso = '';

    public ?int $id_seleccionada = null;
    public string $vista = 'solicitud';

    public array $cabecera = [];
    public array $perfiles = [];
    public array $vidrio = [];
    public array $accesorios = [];
    public array $totales = [];
    public array $ventanas = [];

    public array $vidriosPendientes = [];
    public array $opcionesVidrio = [];
    public array $vidriosElegidos = [];
    public bool $pendienteVidrio = false;

    // [clave en estructura de costos, clave en longitud, etiqueta]
    private const PERFILES = [
        'marco' => [
            'rs' => ['perfil_riel_superior', 'riel_superior', 'Riel Superior'],
            'ri' => ['perfil_riel_inferior', 'riel_inferior', 'Riel Inferior'],
            'ja' => ['perfil_jamba', 'jamba', 'Jamba'],
        ],
        'hoja' => [
            'pa' => ['perfil_parante', 'parante', 'Parante'],
            'ga' => ['perfil_gancho', 'gancho', 'Gancho'],
            'zo' => ['perfil_zocalo', 'zocalo', 'Zocalo'],
            'uh' => ['perfil_union_de_hoja', 'union_hoja', 'Union de Hoja'],
        ],
    ];

    private const ACCESORIOS = [
        'silicona' => ['Silicona', 'Cartucho'],
        'burlet' => ['Burlet', 'cm'],
        'felpa' => ['Felpa', 'cm'],
        'rodamientos' => ['Rodamientos', 'pza'],
        'pico_de_loro' => ['Pico de Loro', 'pza'],
        'tornillos_por_jamba' => ['Tornillos por Jamba', 'pza'],
        'tornillos_para_hoja' => ['Tornillos 6x3/8 para hoja', 'pza'],
        'tornillos_para_fijar' => ['Tornillos Para Fijar', 'pza'],
        'tornillos_para_empotre' => ['Tornillos para empotre', 'pza'],
    ];

    public function mount()
    {
        try {
            $this->cotizaciones = $this->cotizacion_api->cotizaciones() ?? [];
        } catch (\Throwable $e) {
            report($e);
            $this->cotizaciones = [];
            $this->error = 'No se pudo conectar con la API para obtener las cotizaciones.';
        }
    }

    public function seleccionar(int $id): void
    {
        $this->cerrar();
        $this->id_seleccionada = $id;
        $this->cargar();
    }

    public function updatedVidriosElegidos(): void
    {
        $this->reset([
            'error', 'aviso', 'cabecera', 'perfiles',
            'vidrio', 'accesorios', 'totales', 'ventanas',
        ]);

        $this->pendienteVidrio = true;
    }

    public function aplicarVidrios(): void
    {
        if ($this->id_seleccionada !== null) {
            $this->vista = 'solicitud';
            $this->cargar();
        }
    }

    private function cargar(): void
    {
        $this->reset([
            'error', 'aviso', 'cabecera', 'perfiles',
            'vidrio', 'accesorios', 'totales', 'ventanas',
            'vidriosPendientes', 'opcionesVidrio', 'pendienteVidrio',
        ]);

        try {
            $respuesta = $this->cotizacion_api->id_cotizacion($this->id_seleccionada);
            $datos = $respuesta['datos_cotizaciones'] ?? null;

            if (!$datos) {
                throw new \RuntimeException('La API devolvió una respuesta vacía.');
            }

            if (!is_array($datos) || !is_array($datos['ventanas'] ?? null)) {
                throw new \UnexpectedValueException('La respuesta de la cotización está incompleta.');
            }

            $materiales = [];
            $idsVidrio = [];

            $elegidosSesion = session()->get(
                'solicitud_vidrios.' . $this->id_seleccionada,
                []
            );

            $elegidosSesion = is_array($elegidosSesion) ? $elegidosSesion : [];
            $guardarSesion = [];

            if (!empty($datos['ventanas'])) {
                $respuestaPrecios = $this->materiales_api->todos();

                if (!is_array($respuestaPrecios)) {
                    throw new \UnexpectedValueException(
                        'No se pudieron consultar los precios vigentes. Intenta nuevamente.'
                    );
                }

                $materiales = $this->costos_solicitud->catalogo($respuestaPrecios);
                $this->opcionesVidrio = $this->costos_solicitud->opcionesVidrio($materiales);
                $opciones = array_column($this->opcionesVidrio, null, 'id');
                $idsVentana = [];

                foreach (array_values($datos['ventanas']) as $i => $ventana) {
                    $ventana = $this->costos_solicitud->normalizarVentana($ventana);
                    $idVentana = filter_var($ventana['id_ventana'] ?? null, FILTER_VALIDATE_INT);

                    if ($idVentana === false || $idVentana < 1 || isset($idsVentana[$idVentana])) {
                        throw new \UnexpectedValueException(
                            'La cotización contiene una ventana sin identificador válido o duplicada.'
                        );
                    }

                    $idsVentana[$idVentana] = true;
                    $vidrio = $this->costos_solicitud->datosVidrio($ventana);

                    if ($vidrio['cantidad'] <= 0) {
                        continue;
                    }

                    $idVidrio = $this->costos_solicitud->idVidrioPorNombre(
                        $vidrio['tipo_vidrio'],
                        $this->opcionesVidrio
                    );

                    if ($idVidrio === null) {
                        if (empty($opciones)) {
                            throw new \UnexpectedValueException(
                                'El catálogo vigente no contiene vidrios disponibles. Revisa Precios.'
                            );
                        }

                        $this->vidriosPendientes[] = [
                            'id_ventana' => $idVentana,
                            'n' => $i + 1,
                            'tipo_original' => $vidrio['tipo_vidrio'],
                            'cantidad' => $this->costos_solicitud->cantidadVentanas($ventana),
                        ];

                        if (
                            !array_key_exists($idVentana, $this->vidriosElegidos)
                            && ($elegidosSesion[$idVentana]['tipo_original'] ?? null) === $vidrio['tipo_vidrio']
                        ) {
                            $this->vidriosElegidos[$idVentana] = $elegidosSesion[$idVentana]['id_vidrio'];
                        }

                        $elegido = filter_var(
                            $this->vidriosElegidos[$idVentana] ?? null,
                            FILTER_VALIDATE_INT
                        );

                        if ($elegido === false || !isset($opciones[$elegido])) {
                            $this->vidriosElegidos[$idVentana] = '';
                            $this->pendienteVidrio = true;
                            continue;
                        }

                        $idVidrio = $elegido;

                        $guardarSesion[$idVentana] = [
                            'tipo_original' => $vidrio['tipo_vidrio'],
                            'id_vidrio' => $idVidrio,
                        ];
                    }

                    $idsVidrio[$idVentana] = $idVidrio;
                }
            }

            if ($this->pendienteVidrio) {
                return;
            }

            $this->armar($datos, $materiales, $idsVidrio);

            session()->put(
                'solicitud_vidrios.' . $this->id_seleccionada,
                $guardarSesion
            );
        } catch (\UnexpectedValueException $e) {
            report($e);
            $this->cerrar();
            $this->error = $e->getMessage();
        } catch (\Throwable $e) {
            report($e);
            $this->cerrar();
            $this->error = 'No se pudo cargar la solicitud y sus precios vigentes. Intenta nuevamente.';
        }
    }

    public function cerrar(): void
    {
        $this->reset([
            'id_seleccionada', 'error', 'aviso', 'cabecera',
            'perfiles', 'vidrio', 'accesorios', 'totales', 'ventanas',
            'vidriosPendientes', 'opcionesVidrio', 'vidriosElegidos', 'pendienteVidrio',
        ]);

        $this->vista = 'solicitud';
    }

    /**
     * Suma todas las ventanas de la cotización.
     * Cada valor de una ventana se multiplica por su cantidad una sola vez.
     */
    private function armar(array $datos, array $materiales, array $idsVidrio): void
    {
        $ventanas = array_values($datos['ventanas'] ?? []);
        $cl = $datos['clientes'] ?? [];

        $this->cabecera = [
            'id' => $datos['id_cotizacion'] ?? $this->id_seleccionada,
            'cliente' => trim(
                ($cl['nombre'] ?? '') . ' '
                . ($cl['apellido_paterno'] ?? '') . ' '
                . ($cl['apellido_materno'] ?? '')
            ) ?: '-',
            'celular' => $cl['celular'] ?? '-',
            'fecha' => Carbon::parse($datos['created_at'] ?? now())
                ->setTimezone('America/La_Paz')
                ->format('d/m/Y H:i'),
            'nro_ventanas' => 0,
        ];

        $perf = [];

        foreach (self::PERFILES as $items) {
            foreach ($items as $cod => $def) {
                $perf[$cod] = ['cm' => 0.0, 'bs' => 0.0];
            }
        }

        $vid = ['m2' => 0.0, 'bs' => 0.0];
        $acc = [];

        foreach (self::ACCESORIOS as $k => $def) {
            $acc[$k] = ['cant' => 0.0, 'bs' => 0.0];
        }

        $acc['ramplu'] = ['cant' => 0.0, 'bs' => 0.0];

        $hojas = 0.0;
        $avisos = [];
        $detalles = [];

        foreach ($ventanas as $i => $v) {
            $v = $this->costos_solicitud->normalizarVentana($v);

            $costos = $this->costos_solicitud->calcular(
                $v,
                $materiales,
                $idsVidrio[$v['id_ventana']] ?? null
            );

            $cant = $costos['cantidad_ventanas'];
            $this->cabecera['nro_ventanas'] += $cant;
            $avisos = array_merge($avisos, $costos['avisos']);

            $cm = 'computos_metricos_cm.';
            $cmm = $cm . 'cuerpo_computos_metricos.';

            $nHojas = (float) data_get(
                $v,
                'informe_de_presupuesto.nro_de_hojas',
                data_get($v, $cm . 'cabecera.cantdad_de_hojas', 0)
            );

            $hojas += $nHojas * $cant;

            $filas = ['marco' => [], 'hoja' => []];
            $n = 1;
            $totalLin = 0.0;

            foreach (self::PERFILES as $grupo => $items) {
                foreach ($items as $cod => $def) {
                    [$claveCosto, $claveLong, $etiqueta] = $def;

                    $longitud = (float) data_get($v, $cmm . "longitud.$claveLong", 0);
                    $descuento = (float) data_get($v, $cmm . "descuento.{$cod}_descuento", 0);
                    $final = (float) data_get($v, $cmm . "longitud_descuento.{$cod}_md_longitud", 0);
                    $pzas = (float) data_get($v, $cmm . "cant_calculada.{$cod}_cc_cantidad", 0) * $cant;

                    $total = $costos['perfiles'][$claveCosto]['cantidad'] * 100 * $cant;
                    $costo = $costos['perfiles'][$claveCosto]['precio_subtotal_bs'] * $cant;

                    $perf[$cod]['cm'] += $total;
                    $perf[$cod]['bs'] += $costo;
                    $totalLin += $total;

                    $filas[$grupo][] = [
                        'n' => $n++,
                        'etiqueta' => $etiqueta,
                        'longitud' => $longitud,
                        'descuento' => $descuento,
                        'final' => $final,
                        'pzas' => $pzas,
                        'total' => $total,
                        'unidad' => 'cm',
                    ];
                }
            }

            $areaV = $costos['vidrio']['cantidad'] * $cant;
            $costoV = $costos['vidrio']['precio_subtotal_bs'] * $cant;

            $vid['m2'] += $areaV;
            $vid['bs'] += $costoV;

            $vidrioDet = [
                'longitud' => (float) data_get($v, $cm . 'cuerpo_vidrio.l_longitud', 0),
                'descuento' => (float) data_get($v, $cm . 'cuerpo_vidrio.l_descuento', 0),
                'alto' => (float) data_get($v, $cm . 'cuerpo_vidrio.l_alto_vidrio', 0),
                'ancho' => (float) data_get($v, $cm . 'cuerpo_vidrio.l_ancho_vidrio', 0),
                'pzas' => (float) data_get($v, $cm . 'cuerpo_vidrio.l_cantidad_pza', 0) * $cant,
                'area' => $areaV,
            ];

            $filasAcc = [];
            $m = 9;

            foreach (self::ACCESORIOS as $k => $def) {
                $c = $costos['accesorios'][$k]['cantidad_solicitud'] * $cant;
                $b = $costos['accesorios'][$k]['precio_subtotal_bs'] * $cant;

                $acc[$k]['cant'] += $c;
                $acc[$k]['bs'] += $b;

                $filasAcc[] = [
                    'n' => $m++,
                    'etiqueta' => $def[0],
                    'cant' => $c,
                    'unidad' => $def[1],
                ];
            }

            $acc['ramplu']['cant'] += $costos['accesorios']['ramplu']['cantidad_solicitud'] * $cant;
            $acc['ramplu']['bs'] += $costos['accesorios']['ramplu']['precio_subtotal_bs'] * $cant;

            $detalles[] = [
                'n' => $i + 1,
                'alto' => (float) data_get($v, 'informe_de_presupuesto.dimension_de_la_ventana.alto', 0),
                'ancho' => (float) data_get($v, 'informe_de_presupuesto.dimension_de_la_ventana.ancho', 0),
                'linea' => data_get($v, $cm . 'cabecera.linea', '-'),
                'cantidad' => $cant,
                'hojas' => $nHojas,
                'tipo_vidrio' => $costos['vidrio']['tipo_vidrio'],
                'perfiles' => $filas,
                'total_lin' => $totalLin,
                'total_barras' => $totalLin / 235,
                'vidrio' => $vidrioDet,
                'accesorios' => $filasAcc,
            ];
        }

        $this->perfiles = ['marco' => [], 'hoja' => []];
        $n = 1;
        $centavosPerfiles = 0;

        foreach (self::PERFILES as $grupo => $items) {
            foreach ($items as $cod => $def) {
                $centavos = $this->centavos($perf[$cod]['bs']);

                $this->perfiles[$grupo][] = [
                    'n' => $n++,
                    'etiqueta' => 'Perfil ' . $def[2],
                    'cant' => $perf[$cod]['cm'],
                    'unidad' => 'cm',
                    'bs' => $centavos / 100,
                ];

                $centavosPerfiles += $centavos;
            }
        }

        $centavosVidrio = $this->centavos($vid['bs']);

        $this->vidrio = [
            'n' => 8,
            'etiqueta' => 'Vidrio',
            'cant' => $vid['m2'],
            'unidad' => 'm²',
            'bs' => $centavosVidrio / 100,
        ];

        $centavosPerfiles += $centavosVidrio;

        $centavosAccesorios = 0;
        $m = 1;

        foreach (self::ACCESORIOS as $k => $def) {
            $centavos = $this->centavos($acc[$k]['bs']);

            $this->accesorios[] = [
                'n' => $m++,
                'etiqueta' => $def[0],
                'cant' => $acc[$k]['cant'],
                'unidad' => $def[1],
                'bs' => $centavos / 100,
            ];

            $centavosAccesorios += $centavos;
        }

        $centavosRamplu = $this->centavos($acc['ramplu']['bs']);

        $this->accesorios[] = [
            'n' => $m++,
            'etiqueta' => 'Ramplu',
            'cant' => $acc['ramplu']['cant'],
            'unidad' => 'pza',
            'bs' => $centavosRamplu / 100,
        ];

        $centavosAccesorios += $centavosRamplu;

        $this->totales = [
            'hojas' => $hojas,
            'perfiles' => $centavosPerfiles / 100,
            'accesorios' => $centavosAccesorios / 100,
            'general' => ($centavosPerfiles + $centavosAccesorios) / 100,
        ];

        $this->ventanas = $detalles;

        if (count($ventanas) === 0) {
            $this->aviso = 'Esta cotización no tiene ventanas registradas.';
        } elseif ($avisos) {
            $this->aviso = implode(' ', array_unique($avisos));
        }
    }

    private function centavos(float $importe): int
    {
        if (!is_finite($importe) || $importe < 0 || $importe >= PHP_INT_MAX / 100) {
            throw new \UnexpectedValueException('Los materiales producen un importe inválido.');
        }

        // Redondeo único por material, después de sumar todas las ventanas.
        return (int) round($importe * 100, 0, PHP_ROUND_HALF_UP);
    }

    public function render()
    {
        $q = mb_strtolower(trim($this->buscar));

        $items = collect($this->cotizaciones)
            ->filter(function ($c) use ($q) {
                if ($q === '') {
                    return true;
                }

                $cl = $c['clientes'] ?? [];

                $texto = mb_strtolower(
                    ($cl['nombre'] ?? '') . ' '
                    . ($cl['apellido_paterno'] ?? '') . ' '
                    . ($cl['apellido_materno'] ?? '') . ' '
                    . ($cl['celular'] ?? '') . ' '
                    . ($c['id_cotizacion'] ?? '')
                );

                return str_contains($texto, $q);
            })
            ->sortByDesc(fn ($c) => $c['created_at'] ?? '')
            ->values();

        $total = $items->count();

        $items = $items->take(8)->map(function ($c) {
            $cl = $c['clientes'] ?? [];

            $c['fecha_texto'] = Carbon::parse($c['created_at'] ?? now())
                ->setTimezone('America/La_Paz')
                ->format('d/m/Y H:i');

            $c['cliente_texto'] = trim(
                ($cl['nombre'] ?? '') . ' '
                . ($cl['apellido_paterno'] ?? '') . ' '
                . ($cl['apellido_materno'] ?? '')
            ) ?: '-';

            return $c;
        });

        return view('livewire.solicitudes.solicitudes', [
            'items' => $items,
            'total_filtradas' => $total,
        ]);
    }
}