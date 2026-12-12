<?php

namespace App\Livewire\Informes;

use App\Services\base\Cotizacion_api;
use Carbon\Carbon;
use Livewire\Component;

class ListaCotizaciones extends Component
{
    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }

    // 'cotizaciones' muestra los PDF de cotización, 'cortes' el informe de cortes
    public string $modo = 'cotizaciones';

    public array $cotizaciones = [];
    public string $error = '';

    // Filtros y paginación
    public string $buscar = '';
    public string $desde = '';
    public string $hasta = '';
    public int $pagina = 1;
    public int $por_pagina = 10;

    public function mount(string $modo = 'cotizaciones')
    {
        $this->modo = $modo;

        try {
            $this->cotizaciones = $this->cotizacion_api->cotizaciones() ?? [];
        } catch (\Throwable $e) {
            report($e);
            $this->cotizaciones = [];
            $this->error = 'No se pudo conectar con la API para obtener las cotizaciones.';
        }
    }

    public function updatedBuscar() { $this->pagina = 1; }
    public function updatedDesde() { $this->pagina = 1; }
    public function updatedHasta() { $this->pagina = 1; }

    public function limpiar()
    {
        $this->reset(['buscar', 'desde', 'hasta']);
        $this->pagina = 1;
    }

    public function irAPagina(int $pagina)
    {
        $this->pagina = max(1, $pagina);
    }

    private function fecha(array $c): Carbon
    {
        return Carbon::parse($c['created_at'] ?? now())->setTimezone('America/La_Paz');
    }

    private function filtrar()
    {
        $q = mb_strtolower(trim($this->buscar));

        return collect($this->cotizaciones)
            ->filter(function ($c) use ($q) {
                $dia = $this->fecha($c)->toDateString();

                if ($this->desde !== '' && $dia < $this->desde) return false;
                if ($this->hasta !== '' && $dia > $this->hasta) return false;

                if ($q !== '') {
                    $cl = $c['clientes'] ?? [];
                    $texto = mb_strtolower(
                        ($cl['nombre'] ?? '') . ' ' .
                        ($cl['apellido_paterno'] ?? '') . ' ' .
                        ($cl['apellido_materno'] ?? '') . ' ' .
                        ($cl['celular'] ?? '') . ' ' .
                        ($c['id_cotizacion'] ?? '')
                    );
                    if (!str_contains($texto, $q)) return false;
                }

                return true;
            })
            ->sortByDesc(fn ($c) => $c['created_at'] ?? '')
            ->values();
    }

    public function render()
    {
        $todas = collect($this->cotizaciones);
        $ahora = now('America/La_Paz');

        $resumen = [
            'total' => $todas->count(),
            'mes' => $todas->filter(fn ($c) => $this->fecha($c)->isSameMonth($ahora))->count(),
            'monto' => $todas->sum(fn ($c) => (float) ($c['total_bs'] ?? 0)),
        ];

        $lista = $this->filtrar();
        $total_paginas = max(1, (int) ceil($lista->count() / $this->por_pagina));
        $pagina = min($this->pagina, $total_paginas);

        $items = $lista
            ->slice(($pagina - 1) * $this->por_pagina, $this->por_pagina)
            ->map(function ($c) {
                $c['fecha_texto'] = $this->fecha($c)->format('d/m/Y H:i');
                return $c;
            });

        return view('livewire.informes.lista-cotizaciones', [
            'items' => $items,
            'resumen' => $resumen,
            'filtradas' => $lista->count(),
            'pagina_actual' => $pagina,
            'total_paginas' => $total_paginas,
        ]);
    }
}