<?php

namespace App\Http\Controllers;

use App\Models\SeguimientoCotizacion;
use App\Services\base\Cotizacion_api;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SeguimientoImprimirController extends Controller
{
    private const DIAS_ATENCION = 3;
    private const DIAS_URGENTE = 7;
    private const ZONA = 'America/La_Paz';

    public function __invoke(Request $request, Cotizacion_api $cotizacion_api)
    {
        $estado = in_array($request->query('estado'), ['todos', 'pendientes', 'urgentes', 'contactados'], true)
            ? $request->query('estado')
            : 'todos';
        $buscar = trim((string) $request->query('buscar', ''));

        $error = '';
        try {
            $datos = $cotizacion_api->cotizaciones() ?? [];
        } catch (\Throwable $e) {
            report($e);
            $datos = [];
            $error = 'No se pudo conectar con la API para obtener las cotizaciones. Detalle: ' . $e->getMessage();
        }

        try {
            $seg = SeguimientoCotizacion::all()->keyBy('id_cotizacion');
        } catch (\Throwable $e) {
            report($e);
            $seg = collect();
        }

        $hoy = now(self::ZONA)->startOfDay();

        $base = collect($datos)->map(function ($c) use ($seg, $hoy) {
            $cl = $c['clientes'] ?? [];
            $id = (int) ($c['id_cotizacion'] ?? 0);
            $s = $seg->get($id);
            $contactado = $s ? (bool) $s->contactado : false;

            $nombre = trim(($cl['nombre'] ?? '') . ' ' . ($cl['apellido_paterno'] ?? '') . ' ' . ($cl['apellido_materno'] ?? ''));
            $nombre = trim(preg_replace('/(\s+-)+\s*$/u', '', $nombre)) ?: '-';

            $fecha = !empty($c['created_at']) ? Carbon::parse($c['created_at'])->setTimezone(self::ZONA) : null;
            $dias = $fecha ? (int) floor(abs($fecha->copy()->startOfDay()->diffInDays($hoy))) : 0;
            $dias_texto = $dias === 0 ? 'Hoy' : ($dias === 1 ? 'Ayer' : 'Hace ' . $dias . ' días');

            if ($contactado) {
                $nivel = 'ok';
            } elseif ($dias >= self::DIAS_URGENTE) {
                $nivel = 'urgente';
            } elseif ($dias >= self::DIAS_ATENCION) {
                $nivel = 'atencion';
            } else {
                $nivel = 'reciente';
            }

            return [
                'id'               => $id,
                'cliente'          => $nombre,
                'celular'          => (string) ($cl['celular'] ?? ''),
                'total'            => (float) ($c['total_bs'] ?? 0),
                'created_at'       => (string) ($c['created_at'] ?? ''),
                'fecha_texto'      => $fecha ? $fecha->format('d/m/Y H:i') : '-',
                'dias_texto'       => $dias_texto,
                'nivel'            => $nivel,
                'contactado'       => $contactado,
                'contactado_texto' => ($s && $contactado && $s->contactado_el)
                    ? $s->contactado_el->copy()->setTimezone(self::ZONA)->format('d/m/Y H:i')
                    : '',
            ];
        });

        $total = $base->count();
        $n_contactados = $base->where('contactado', true)->count();
        $n_urgentes = $base->where('nivel', 'urgente')->count();
        $n_pendientes = $total - $n_contactados;

        $q = mb_strtolower($buscar);

        $filas = $base->filter(function ($f) use ($estado, $q) {
            if ($estado === 'pendientes' && $f['contactado']) return false;
            if ($estado === 'urgentes' && $f['nivel'] !== 'urgente') return false;
            if ($estado === 'contactados' && !$f['contactado']) return false;
            if ($q !== '' && !str_contains(mb_strtolower($f['cliente'] . ' ' . $f['celular'] . ' ' . $f['id']), $q)) return false;
            return true;
        })->sort(function ($a, $b) {
            if ($a['contactado'] !== $b['contactado']) {
                return $a['contactado'] <=> $b['contactado'];
            }
            return strcmp($a['created_at'], $b['created_at']);
        })->values()->all();

        return view('frontend.seguimiento.imprimir', [
            'filas'         => $filas,
            'estado'        => $estado,
            'buscar'        => $buscar,
            'error'         => $error,
            'total'         => $total,
            'n_pendientes'  => $n_pendientes,
            'n_urgentes'    => $n_urgentes,
            'n_contactados' => $n_contactados,
            'generado'      => now(self::ZONA)->format('d/m/Y H:i'),
        ]);
    }
}