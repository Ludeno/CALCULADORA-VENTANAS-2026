<?php

namespace App\Livewire\Seguimiento;

use App\Models\SeguimientoCotizacion;
use App\Services\base\Cotizacion_api;
use Carbon\Carbon;
use Livewire\Component;

class ListaSeguimiento extends Component
{
    // dias sin contactar para la prioridad automatica
    private const DIAS_ATENCION = 3;
    private const DIAS_URGENTE = 7;

    // filas que se muestran cada vez
    private const POR_PAGINA = 50;

    private const ZONA = 'America/La_Paz';

    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }

    // cotizaciones (solo los datos necesarios)
    public array $todas = [];

    // filtros
    public string $buscar = '';
    public string $estado = 'todos'; // todos | pendientes | urgentes | contactados
    public int $limite = self::POR_PAGINA;

    public string $error = '';
    public string $mensaje = '';

    public function mount()
    {
        $this->recargar();
    }

    // Consulta la API y guarda solo lo necesario (tambien se ejecuta solo cada 60 s)
    public function recargar(): void
    {
        try {
            $datos = $this->cotizacion_api->cotizaciones() ?? [];

            $this->todas = collect($datos)->map(function ($c) {
                $cl = $c['clientes'] ?? [];

                return [
                    'id_cotizacion' => (int) ($c['id_cotizacion'] ?? 0),
                    'created_at'    => $c['created_at'] ?? null,
                    'total_bs'      => (float) ($c['total_bs'] ?? 0),
                    'nombre'        => trim(
                        ($cl['nombre'] ?? '') . ' ' . ($cl['apellido_paterno'] ?? '') . ' ' . ($cl['apellido_materno'] ?? '')
                    ),
                    'celular'       => (string) ($cl['celular'] ?? ''),
                ];
            })->all();

            $this->error = '';
        } catch (\Throwable $e) {
            report($e);
            $this->error = 'No se pudo conectar con la API para actualizar las cotizaciones.';
        }
    }

    public function filtrarEstado(string $estado): void
    {
        $this->estado = in_array($estado, ['todos', 'pendientes', 'urgentes', 'contactados'], true) ? $estado : 'todos';
        $this->limite = self::POR_PAGINA;
    }

    public function updatedBuscar(): void
    {
        $this->limite = self::POR_PAGINA;
    }

    public function limpiar(): void
    {
        $this->buscar = '';
        $this->estado = 'todos';
        $this->limite = self::POR_PAGINA;
    }

    public function verMas(): void
    {
        $this->limite += self::POR_PAGINA;
    }

    // Cambia el estado: Pendiente <-> Contactado
    public function alternar(int $id): void
    {
        $this->error = '';
        $this->mensaje = '';

        try {
            $seguimiento = SeguimientoCotizacion::firstOrNew(['id_cotizacion' => $id]);
            $seguimiento->contactado = !$seguimiento->contactado;
            $seguimiento->contactado_el = $seguimiento->contactado ? now() : null;
            $seguimiento->save();

            $fila = collect($this->todas)->firstWhere('id_cotizacion', $id);
            $nombre = $this->limpiarNombre($fila['nombre'] ?? '');
            $etiqueta = 'N° ' . $id . ($nombre !== '-' ? ' (' . $nombre . ')' : '');

            $this->mensaje = $seguimiento->contactado
                ? 'Cotización ' . $etiqueta . ' marcada como contactada.'
                : 'Cotización ' . $etiqueta . ' volvió a pendiente.';
        } catch (\Throwable $e) {
            report($e);
            $this->error = 'No se pudo guardar el seguimiento. Verifique que la tabla exista.';
        }
    }

    private function limpiarNombre(string $t): string
    {
        return trim(preg_replace('/(\s+-)+\s*$/u', '', $t)) ?: '-';
    }

    public function render()
    {
        // estados guardados
        try {
            $seg = SeguimientoCotizacion::all()->keyBy('id_cotizacion');
            $sin_tabla = false;
        } catch (\Throwable $e) {
            report($e);
            $seg = collect();
            $sin_tabla = true;
        }

        $hoy = now(self::ZONA)->startOfDay();

        $base = collect($this->todas)->map(function ($c) use ($seg, $hoy) {
            $id = (int) $c['id_cotizacion'];
            $s = $seg->get($id);
            $contactado = $s ? (bool) $s->contactado : false;

            // fecha y dias desde la cotizacion
            $fecha = !empty($c['created_at']) ? Carbon::parse($c['created_at'])->setTimezone(self::ZONA) : null;
            $dias = $fecha ? (int) floor(abs($fecha->copy()->startOfDay()->diffInDays($hoy))) : 0;
            $dias_texto = $dias === 0 ? 'Hoy' : ($dias === 1 ? 'Ayer' : 'Hace ' . $dias . ' días');

            // prioridad automatica (solo para pendientes)
            if ($contactado) {
                $nivel = 'ok';
            } elseif ($dias >= self::DIAS_URGENTE) {
                $nivel = 'urgente';
            } elseif ($dias >= self::DIAS_ATENCION) {
                $nivel = 'atencion';
            } else {
                $nivel = 'reciente';
            }

            // cliente
            $cliente = $this->limpiarNombre($c['nombre'] ?? '');
            $total = (float) $c['total_bs'];

            // telefono (Bolivia: 8 digitos -> +591)
            $digitos = preg_replace('/\D+/', '', (string) $c['celular']);
            if (strlen($digitos) === 8) {
                $tel = '591' . $digitos;
            } elseif (strlen($digitos) === 11 && str_starts_with($digitos, '591')) {
                $tel = $digitos;
            } else {
                $tel = null;
            }

            // mensaje de WhatsApp ya escrito
            $primer = $cliente !== '-' ? explode(' ', $cliente)[0] : '';
            $texto = 'Hola' . ($primer !== '' ? ' ' . $primer : '')
                . ', le escribimos por su cotización N° ' . $id
                . ($total > 0 ? ' por Bs ' . number_format($total, 2, ',', '.') : '')
                . '. ¿Podemos coordinar los detalles?';

            return [
                'id'               => $id,
                'cliente'          => $cliente,
                'celular'          => $c['celular'],
                'total'            => $total,
                'created_at'       => $c['created_at'] ?? '',
                'fecha_texto'      => $fecha ? $fecha->format('d/m/Y H:i') : '-',
                'dias'             => $dias,
                'dias_texto'       => $dias_texto,
                'nivel'            => $nivel,
                'contactado'       => $contactado,
                'contactado_texto' => ($s && $contactado && $s->contactado_el)
                    ? $s->contactado_el->copy()->setTimezone(self::ZONA)->format('d/m/Y H:i')
                    : '',
                'contactado_ts'    => ($s && $contactado && $s->contactado_el)
                    ? $s->contactado_el->format('Y-m-d H:i:s')
                    : '',
                'whatsapp'         => $tel ? 'https://wa.me/' . $tel . '?text=' . rawurlencode($texto) : null,
                'llamar'           => $tel ? 'tel:+' . $tel : null,
            ];
        });

        // contadores
        $total = $base->count();
        $n_contactados = $base->where('contactado', true)->count();
        $n_pendientes = $total - $n_contactados;
        $n_urgentes = $base->where('nivel', 'urgente')->count();
        $porcentaje = $total > 0 ? (int) round($n_contactados * 100 / $total) : 0;

        // filtros
        $q = mb_strtolower(trim($this->buscar));

        $filtradas = $base->filter(function ($f) use ($q) {
            if ($this->estado === 'pendientes' && $f['contactado']) {
                return false;
            }
            if ($this->estado === 'urgentes' && $f['nivel'] !== 'urgente') {
                return false;
            }
            if ($this->estado === 'contactados' && !$f['contactado']) {
                return false;
            }
            if ($q !== '') {
                $texto = mb_strtolower($f['cliente'] . ' ' . $f['celular'] . ' ' . $f['id']);
                if (!str_contains($texto, $q)) {
                    return false;
                }
            }
            return true;
        })
            // orden automatico: pendientes mas antiguos primero; contactados al final (el mas reciente primero)
            ->sort(function ($a, $b) {
                if ($a['contactado'] !== $b['contactado']) {
                    return $a['contactado'] <=> $b['contactado'];
                }
                if (!$a['contactado']) {
                    return strcmp($a['created_at'], $b['created_at']);
                }
                return strcmp($b['contactado_ts'], $a['contactado_ts']);
            })
            ->values();

        $cantidad_filtradas = $filtradas->count();
        $lista = $filtradas->take($this->limite)->all();
        $restantes = max(0, $cantidad_filtradas - $this->limite);

        return view('livewire.seguimiento.lista-seguimiento', [
            'lista'          => $lista,
            'total'          => $total,
            'n_pendientes'   => $n_pendientes,
            'n_urgentes'     => $n_urgentes,
            'n_contactados'  => $n_contactados,
            'porcentaje'     => $porcentaje,
            'restantes'      => $restantes,
            'sin_tabla'      => $sin_tabla,
            'dias_atencion'  => self::DIAS_ATENCION,
            'dias_urgente'   => self::DIAS_URGENTE,
        ]);
    }
}