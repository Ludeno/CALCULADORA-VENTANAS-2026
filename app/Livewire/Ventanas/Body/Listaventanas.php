<?php

namespace App\Livewire\Ventanas\Body;

use App\Services\base\Cotizacion_api;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class Listaventanas extends Component
{
    protected Cotizacion_api $cotizacion_api;

    public function boot(Cotizacion_api $cotizacion_api)
    {
        $this->cotizacion_api = $cotizacion_api;
    }

    public array $todas = [];
    public array $eliminadas = [];

    public string $buscar = '';
    public string $fecha_inicial = '';
    public string $fecha_final = '';

    public string $error = '';
    public string $mensaje = '';

    public string $error_eliminadas = '';
    public bool $eliminadas_cargadas = false;

    public string $error_cotizaciones = '';
    public bool $cotizaciones_cargadas = false;

    public bool $ver_eliminadas = false;
    public int $id_por_eliminar = 0;
    public int $id_cotizacion = 0;

    private const LIMITE = 50;

    public function mount()
    {
        $this->cargarCotizaciones();
        $this->cargarEliminadas();
    }

    private function cargarCotizaciones(): bool
    {
        $this->error_cotizaciones = '';
        $this->cotizaciones_cargadas = false;

        try {
            $this->todas = $this->cotizacion_api->cotizaciones();
            $this->cotizaciones_cargadas = true;

            return true;
        } catch (\Throwable $e) {
            report($e);

            $this->todas = [];
            $this->error_cotizaciones =
                'No se pudieron cargar las cotizaciones desde la API. '
                . 'La lista no está disponible en este momento.';

            return false;
        }
    }

    private function cargarEliminadas(): bool
    {
        $this->error_eliminadas = '';
        $this->eliminadas_cargadas = false;

        try {
            $this->eliminadas = $this->cotizacion_api->eliminadas();
            $this->eliminadas_cargadas = true;

            return true;
        } catch (\Throwable $e) {
            report($e);

            $this->eliminadas = [];
            $this->error_eliminadas =
                'No se pudieron cargar las cotizaciones eliminadas desde la API. '
                . 'La papelera no está disponible en este momento.';

            return false;
        }
    }

    public function recargarCotizaciones(): void
    {
        $this->cargarCotizaciones();
    }

    public function recargarEliminadas(): void
    {
        $this->cargarEliminadas();
    }

    #[On('ventanas.filtrar')]
    public function filtrar(
        string $buscar = '',
        string $desde = '',
        string $hasta = ''
    ): void {
        $this->buscar = $buscar;
        $this->fecha_inicial = $desde;
        $this->fecha_final = $hasta;
    }

    public function alternarEliminadas(): void
    {
        $this->error = '';
        $this->mensaje = '';
        $this->ver_eliminadas = !$this->ver_eliminadas;

        if ($this->ver_eliminadas) {
            $this->cargarEliminadas();
        } elseif (!$this->cotizaciones_cargadas) {
            $this->cargarCotizaciones();
        }
    }

    public function editar(int $id): void
    {
        if ($id <= 0) {
            return;
        }

        $this->redirect(url('/dashboard') . '?editar=' . $id);
    }

    public function pedirEliminar(int $id): void
    {
        $this->error = '';
        $this->mensaje = '';
        $this->id_por_eliminar = $id;
    }

    public function cancelarEliminar(): void
    {
        $this->id_por_eliminar = 0;
    }

    public function eliminar(): void
    {
        $id = $this->id_por_eliminar;
        $this->id_por_eliminar = 0;

        if ($id <= 0) {
            return;
        }

        $this->error = '';
        $this->mensaje = '';

        try {
            if ($this->cotizacion_api->eliminar($id)) {
                $this->todas = array_values(array_filter(
                    $this->todas,
                    fn ($c) => (int) ($c['id_cotizacion'] ?? 0) !== $id
                ));

                $this->mensaje =
                    'La cotización N° ' . $id . ' fue eliminada.';

                $this->cargarEliminadas();
            } else {
                $this->error =
                    'No se pudo eliminar la cotización N° ' . $id . '.';
            }
        } catch (\Throwable $e) {
            report($e);

            $this->error =
                'No se pudo eliminar la cotización en la API. Intenta nuevamente.';
        }
    }

    public function restaurar(int $id): void
    {
        if ($id <= 0) {
            return;
        }

        $this->error = '';
        $this->mensaje = '';

        try {
            if (!$this->cotizacion_api->restaurar($id)) {
                $this->error =
                    'No se pudo restaurar la cotización N° ' . $id . '.';

                return;
            }
        } catch (\Throwable $e) {
            report($e);

            $this->error =
                'No se pudo restaurar la cotización en la API. Intenta nuevamente.';

            return;
        }

        $this->eliminadas = array_values(array_filter(
            $this->eliminadas,
            fn ($c) => (int) ($c['id_cotizacion'] ?? 0) !== $id
        ));

        $this->mensaje =
            'La cotización N° ' . $id . ' fue restaurada.';

        // La restauración ya tuvo éxito.
        // Un fallo posterior al consultar las listas tiene su propio mensaje.
        $this->cargarCotizaciones();
        $this->cargarEliminadas();
    }

    public function render()
    {
        $q = mb_strtolower(trim($this->buscar));
        $desde = $this->fecha($this->fecha_inicial);
        $hasta = $this->fecha($this->fecha_final);

        $filtradas = collect($this->todas)
            ->filter(function ($c) use ($q, $desde, $hasta) {
                if ($q !== '') {
                    $cl = $c['clientes'] ?? [];

                    $texto = mb_strtolower(
                        ($cl['nombre'] ?? '') . ' '
                        . ($cl['apellido_paterno'] ?? '') . ' '
                        . ($cl['apellido_materno'] ?? '') . ' '
                        . ($cl['celular'] ?? '') . ' '
                        . ($c['id_cotizacion'] ?? '')
                    );

                    if (!str_contains($texto, $q)) {
                        return false;
                    }
                }

                if ($desde || $hasta) {
                    $dia = Carbon::parse($c['created_at'] ?? now())
                        ->setTimezone('America/La_Paz')
                        ->toDateString();

                    if ($desde && $dia < $desde) {
                        return false;
                    }

                    if ($hasta && $dia > $hasta) {
                        return false;
                    }
                }

                return true;
            })
            ->sortByDesc(fn ($c) => $c['created_at'] ?? '')
            ->values();

        $total = $filtradas->count();

        $cotizaciones = $filtradas
            ->take(self::LIMITE)
            ->map(function ($c) {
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
            })
            ->all();

        $eliminadas_vista = collect($this->eliminadas)
            ->sortByDesc(fn ($c) => $c['deleted_at'] ?? '')
            ->values()
            ->map(function ($c) {
                $cl = $c['clientes'] ?? [];

                $c['fecha_texto'] = Carbon::parse($c['created_at'] ?? now())
                    ->setTimezone('America/La_Paz')
                    ->format('d/m/Y H:i');

                $c['eliminada_texto'] = !empty($c['deleted_at'])
                    ? Carbon::parse($c['deleted_at'])
                        ->setTimezone('America/La_Paz')
                        ->format('d/m/Y H:i')
                    : '-';

                $c['cliente_texto'] = trim(
                    ($cl['nombre'] ?? '') . ' '
                    . ($cl['apellido_paterno'] ?? '') . ' '
                    . ($cl['apellido_materno'] ?? '')
                ) ?: '-';

                return $c;
            })
            ->all();

        return view('livewire.ventanas.body.listaventanas', [
            'cotizaciones' => $cotizaciones,
            'eliminadas_vista' => $eliminadas_vista,
            'total' => $total,
            'limite' => self::LIMITE,
            'hay_filtro' => $q !== '' || $desde || $hasta,
        ]);
    }

    private function fecha(string $valor): ?string
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)
            ? $valor
            : null;
    }
}