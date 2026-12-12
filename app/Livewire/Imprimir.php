<?php

namespace App\Livewire;

use App\Services\base\Cotizacion_api;
use Carbon\Carbon;
use Livewire\Attributes\Url;
use Livewire\Component;

class Imprimir extends Component
{
    private const ZONA = 'America/La_Paz';
    private const POR_PAGINA = 8;

    // grupo => título, texto y los PDF que se pueden sacar (ruta => nombre)
    private const GRUPOS = [
        'cotizaciones' => [
            'titulo' => 'Cotizaciones',
            'texto'  => 'Busca la cotización y elige el documento que deseas imprimir.',
            'tipos'  => [
                'pdf.cotizacion'         => 'Cotización general',
                'pdf.cotizacion_cliente' => 'Cotización para el cliente',
            ],
        ],
        'informes' => [
            'titulo' => 'Informes',
            'texto'  => 'Busca la cotización y elige el informe de corte que deseas imprimir.',
            'tipos'  => [
                'pdf.ic_perfiles_y_vidrios' => 'Corte de perfiles y vidrios',
                'pdf.ic_perfiles'           => 'Corte de perfiles',
                'pdf.ic_vidrios'            => 'Corte de vidrios',
            ],
        ],
    ];

    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }

    #[Url]
    public string $grupo = 'cotizaciones';

    public array $cotizaciones = [];
    public string $buscar = '';
    public string $desde = '';
    public string $hasta = '';
    public string $error = '';
    public int $pagina = 1;

    // Vista previa
    public ?int $previo = null;
    public string $tipoDoc = '';

    public function mount(): void
    {
        if (!isset(self::GRUPOS[$this->grupo])) {
            $this->grupo = 'cotizaciones';
        }

        try {
            $datos = $this->cotizacion_api->cotizaciones() ?? [];

            $this->cotizaciones = collect($datos)->map(function ($c) {
                $cl = $c['clientes'] ?? [];
                $nombre = trim(($cl['nombre'] ?? '') . ' ' . ($cl['apellido_paterno'] ?? '') . ' ' . ($cl['apellido_materno'] ?? ''));
                $nombre = trim(preg_replace('/(\s+-)+\s*$/u', '', $nombre)) ?: '-';

                $fecha = !empty($c['created_at'])
                    ? Carbon::parse($c['created_at'])->setTimezone(self::ZONA)
                    : null;

                return [
                    'id'          => (int) ($c['id_cotizacion'] ?? 0),
                    'cliente'     => $nombre,
                    'celular'     => (string) ($cl['celular'] ?? ''),
                    'total'       => (float) ($c['total_bs'] ?? 0),
                    'created_at'  => (string) ($c['created_at'] ?? ''),
                    'dia'         => $fecha ? $fecha->format('Y-m-d') : '',
                    'fecha_texto' => $fecha ? $fecha->format('d/m/Y H:i') : '-',
                ];
            })->all();
        } catch (\Throwable $e) {
            report($e);
            $this->cotizaciones = [];
            $this->error = 'No se pudo conectar con la API para obtener las cotizaciones.';
        }
    }

    public function updatedBuscar(): void { $this->pagina = 1; }
    public function updatedDesde(): void { $this->pagina = 1; }
    public function updatedHasta(): void { $this->pagina = 1; }

    public function limpiar(): void
    {
        $this->reset(['buscar', 'desde', 'hasta']);
        $this->pagina = 1;
    }

    public function irPagina(int $pagina): void
    {
        $this->pagina = max(1, $pagina);
    }

    public function abrirVista(int $id): void
    {
        $this->previo = $id;
        $this->tipoDoc = array_key_first(self::GRUPOS[$this->grupo]['tipos']);
    }

    public function cerrarVista(): void
    {
        $this->previo = null;
    }

    public function render()
    {
        $q = mb_strtolower(trim($this->buscar));

        $lista = collect($this->cotizaciones)
            ->filter(function ($c) use ($q) {
                if ($q !== '' && !str_contains(mb_strtolower($c['cliente'] . ' ' . $c['celular'] . ' ' . $c['id']), $q)) {
                    return false;
                }
                if ($this->desde !== '' && $c['dia'] < $this->desde) return false;
                if ($this->hasta !== '' && $c['dia'] > $this->hasta) return false;
                return true;
            })
            ->sortByDesc('created_at')
            ->values();

        $total = $lista->count();
        $totalPaginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina = min($this->pagina, $totalPaginas);
        $items = $lista->slice(($pagina - 1) * self::POR_PAGINA, self::POR_PAGINA)->values()->all();

        $info = self::GRUPOS[$this->grupo];
        $tipos = $info['tipos'];
        $clave = array_key_exists($this->tipoDoc, $tipos) ? $this->tipoDoc : array_key_first($tipos);

        $doc = $this->previo
            ? collect($this->cotizaciones)->firstWhere('id', $this->previo)
            : null;

        return view('livewire.imprimir', [
            'info'         => $info,
            'tipos'        => $tipos,
            'clave'        => $clave,
            'items'        => $items,
            'total'        => $total,
            'pagina'       => $pagina,
            'totalPaginas' => $totalPaginas,
            'inicio'       => $total ? ($pagina - 1) * self::POR_PAGINA + 1 : 0,
            'fin'          => min($total, $pagina * self::POR_PAGINA),
            'doc'          => $doc,
            'urlPdf'       => $doc ? route($clave, $doc['id']) : null,
        ]);
    }
}