<?php

namespace App\Livewire\Configuraciones\Body;
use Livewire\Component;
use App\Services\base\Estrcuturas_api;
use App\Services\base\Accesorios_api;
use App\Services\base\Revestimiento_api;
use App\Services\base\Materiales_api;

class MateriaPrima extends Component
{
    protected Estrcuturas_api $estructuras_api;
    protected Accesorios_api $accesorios_api;
    protected Revestimiento_api $revestimiento_api;
    protected Materiales_api $materiales_api;

    public function boot(
        Estrcuturas_api $estructuras_api,
        Accesorios_api $accesorios_api,
        Revestimiento_api $revestimiento_api,
        Materiales_api $materiales_api
    ) {
        $this->estructuras_api = $estructuras_api;
        $this->accesorios_api = $accesorios_api;
        $this->revestimiento_api = $revestimiento_api;
        $this->materiales_api = $materiales_api;
    }

    // Datos tal como los devuelve la API (se guardan con la misma estructura)
    public array $estructuras = [];
    public array $accesorios = [];
    public array $revestimientos = [];

    // ids de los materiales agregados por el usuario
    public array $personalizados = ['perfil' => [], 'accesorio' => [], 'revestimiento' => []];

    // Nombres de los campos de accesorios (se detectan al cargar)
    public array $claveAcc = ['nombre' => '', 'precio' => '', 'unidad' => ''];

    public bool $editando = false;
    public string $mensaje = '';
    public string $error = '';

    // Ventana "Agregar / Editar material"
    public string $formTipo = '';   // '' (cerrada) | perfil | accesorio | revestimiento
    public ?int $formId = null;     // null = material nuevo
    public string $nuevoNombre = '';
    public string $nuevoPrecio = '';
    public string $nuevaUnidad = '';
    public string $nuevoDividir = '4.20';
    public string $nuevoDescuento = '0';

    // Ventana "Eliminar material"
    public ?array $porEliminar = null;

    public function mount()
    {
        $this->cargarDatos();
    }

    private function cargarDatos()
    {
        $this->error = '';
        $this->personalizados = ['perfil' => [], 'accesorio' => [], 'revestimiento' => []];

        // 1) Lectura directa de las 3 tablas desde la API de materiales
        $r = null;

        try {
            $r = $this->materiales_api->todos();
        } catch (\Throwable $ex) {
            report($ex);
        }

        if (is_array($r) && isset($r['materiales']) && is_array($r['materiales'])) {
            $m = $r['materiales'];

            $this->estructuras = array_values((array) ($m['perfil'] ?? []));
            $this->accesorios = array_values((array) ($m['accesorio'] ?? []));
            $this->revestimientos = array_values((array) ($m['revestimiento'] ?? []));

            $this->detectarClavesAccesorios();
            $this->marcarPersonalizados();

            $problemas = [];

            foreach ((array) ($r['errores'] ?? []) as $tipo => $msg) {
                $problemas[] = $tipo . ': ' . mb_substr((string) $msg, 0, 200);
            }

            foreach ((array) ($r['avisos'] ?? []) as $tipo => $msg) {
                $problemas[] = $tipo . ': ' . mb_substr((string) $msg, 0, 200);
            }

            if (!empty($problemas)) {
                $this->error = 'La API reportó problemas con los materiales → ' . implode(' | ', $problemas);
            }

            return;
        }

        // 2) Respaldo: lecturas antiguas (si la API todavia no tiene /materiales)
        try {
            $e = $this->estructuras_api->precioEstructuras();
            $a = $this->accesorios_api->precioAccesorios();
            $v = $this->revestimiento_api->precioVidrios();

            $this->estructuras = is_array($e) ? array_values($e) : [];
            $this->accesorios = is_array($a) ? array_values($a) : [];
            $this->revestimientos = is_array($v) ? array_values($v) : [];
        } catch (\Throwable $ex) {
            report($ex);
            $this->error = 'No se pudo conectar con la API para obtener los precios.';
        }

        $this->detectarClavesAccesorios();
        $this->cargarPersonalizados();

        if (empty($this->estructuras) && empty($this->accesorios) && empty($this->revestimientos) && $this->error === '') {
            $detalle = (is_array($r) && !empty($r['message'])) ? ' Respuesta de la API: ' . mb_substr((string) $r['message'], 0, 200) : '';
            $this->error = 'La API no devolvió ningún material. Suba la API actualizada (MaterialesController y routes/api.php).' . $detalle;
        }
    }

    // Marca como "personalizados" las filas que traen es_personalizado = 1
    private function marcarPersonalizados()
    {
        $grupos = [
            'perfil'        => $this->estructuras,
            'accesorio'     => $this->accesorios,
            'revestimiento' => $this->revestimientos,
        ];

        foreach ($grupos as $tipo => $filas) {
            foreach ($filas as $fila) {
                $id = $this->idDe($fila);

                if ($id !== null && !empty($fila['es_personalizado'])) {
                    $this->personalizados[$tipo][] = $id;
                }
            }
        }
    }

    // Respaldo: ids de los materiales agregados por el usuario (endpoint aparte)
    private function cargarPersonalizados()
    {
        try {
            $r = $this->materiales_api->personalizados();

            if (is_array($r) && ($r['success'] ?? false)) {
                foreach (array_keys($this->personalizados) as $tipo) {
                    $this->personalizados[$tipo] = array_map('intval', (array) ($r['personalizados'][$tipo] ?? []));
                }
            }
        } catch (\Throwable $ex) {
            report($ex);
        }
    }

    private function detectarClavesAccesorios()
    {
        $fila = $this->accesorios[0] ?? [];

        $buscar = function (array $candidatas) use ($fila) {
            foreach ($candidatas as $c) {
                if (array_key_exists($c, $fila)) {
                    return $c;
                }
            }
            return '';
        };

        $nombre = $buscar(['accesorio', 'nombre', 'tipo_accesorio', 'descripcion']);

        // Si no coincide ningún nombre conocido, usa el primer campo de texto
        if ($nombre === '') {
            foreach ($fila as $k => $v) {
                if (
                    is_string($v) && !is_numeric($v)
                    && !str_starts_with($k, 'id')
                    && !in_array($k, ['created_at', 'updated_at', 'deleted_at'])
                ) {
                    $nombre = $k;
                    break;
                }
            }
        }

        $unidad = $buscar([
            'unidad', 'unidad_medida', 'unidad_de_medida', 'medida',
            'unidad_medidas', 'um', 'u_m', 'und',
        ]);

        // Si no coincide ninguno, busca cualquier campo que contenga "unid" o "medid"
        if ($unidad === '') {
            foreach (array_keys($fila) as $k) {
                $kl = mb_strtolower((string) $k);
                if (str_contains($kl, 'unid') || str_contains($kl, 'medid')) {
                    $unidad = (string) $k;
                    break;
                }
            }
        }

        $this->claveAcc = [
            'nombre' => $nombre,
            'precio' => $buscar(['precio_unitario', 'precio']),
            'unidad' => $unidad,
        ];

        // Si la lista esta vacia, usa los nombres por defecto de la API
        if (empty($fila)) {
            $this->claveAcc = ['nombre' => 'accesorio', 'precio' => 'precio_unitario', 'unidad' => ''];
        }
    }

    // ===== AYUDAS ===============================================

    // Id de una fila (primer campo "id" o "id_...")
    public function idDe(array $fila): ?int
    {
        foreach ($fila as $k => $v) {
            if (($k === 'id' || str_starts_with((string) $k, 'id_')) && is_numeric($v)) {
                return (int) $v;
            }
        }

        return null;
    }

    // true si el material lo agrego el usuario
    public function esPersonalizado(string $tipo, array $fila): bool
    {
        $id = $this->idDe($fila);

        return $id !== null && in_array($id, $this->personalizados[$tipo] ?? [], true);
    }

    private function filasDe(string $tipo): array
    {
        return match ($tipo) {
            'perfil'        => $this->estructuras,
            'accesorio'     => $this->accesorios,
            'revestimiento' => $this->revestimientos,
            default         => [],
        };
    }

    private function claveNombre(string $tipo): string
    {
        return match ($tipo) {
            'perfil'        => 'estructura',
            'accesorio'     => $this->claveAcc['nombre'] ?: 'accesorio',
            'revestimiento' => 'tipo_vidrio',
            default         => '',
        };
    }

    private function clavePrecio(string $tipo): string
    {
        return match ($tipo) {
            'perfil'        => 'precio_unitario',
            'accesorio'     => $this->claveAcc['precio'] ?: 'precio_unitario',
            'revestimiento' => 'precio',
            default         => '',
        };
    }

    private function buscarFila(string $tipo, int $id): ?array
    {
        foreach ($this->filasDe($tipo) as $fila) {
            if ($this->idDe($fila) === $id) {
                return $fila;
            }
        }

        return null;
    }

    // ===== EDITAR PRECIOS (todos los materiales) =================

    public function editar()
    {
        $this->mensaje = '';
        $this->error = '';
        $this->formTipo = '';
        $this->porEliminar = null;
        $this->editando = true;
    }

    public function cancelar()
    {
        $this->editando = false;
        $this->resetValidation();
        $this->cargarDatos();
    }

    private function preciosValidos(): bool
    {
        $grupos = [
            [$this->estructuras, 'precio_unitario'],
            [$this->accesorios, $this->claveAcc['precio']],
            [$this->revestimientos, 'precio'],
        ];

        foreach ($grupos as [$filas, $clave]) {
            foreach ($filas as $fila) {
                $valor = $fila[$clave] ?? null;
                if ($valor === null || $valor === '' || !is_numeric($valor) || (float) $valor < 0) {
                    return false;
                }
            }
        }

        return true;
    }

    private function exito($respuesta): bool
    {
        return is_array($respuesta) && ($respuesta['success'] ?? false);
    }

    // Mensaje de error de la API (solo si la API respondio con un mensaje propio)
    private function mensajeApi($respuesta, string $porDefecto): string
    {
        if (is_array($respuesta) && ($respuesta['success'] ?? null) === false && !empty($respuesta['message'])) {
            return (string) $respuesta['message'];
        }

        if (is_array($respuesta) && !empty($respuesta['message'])) {
            return $porDefecto . ' Respuesta de la API: ' . mb_substr((string) $respuesta['message'], 0, 200);
        }

        return $porDefecto;
    }

    public function guardar()
    {
        $this->mensaje = '';
        $this->error = '';

        if (!$this->preciosValidos()) {
            $this->error = 'Todos los precios deben ser números mayores o iguales a 0.';
            return;
        }

        try {
            $r1 = $this->estructuras_api->actualizarPreciosEstructuras($this->estructuras);
            $r2 = $this->accesorios_api->actualizarPreciosAccesorios($this->accesorios);
            $r3 = $this->revestimiento_api->actualizarPreciosRevestimientos($this->revestimientos);

            if ($this->exito($r1) && $this->exito($r2) && $this->exito($r3)) {
                $this->editando = false;
                $this->mensaje = 'Los precios se actualizaron correctamente.';

                $this->js('
                    setTimeout(() => {
                        $wire.set("mensaje", "");
                    }, 3000);
                ');
            } else {
                $this->error = 'No se pudieron guardar todos los precios. Revise e intente de nuevo.';
            }
        } catch (\Throwable $ex) {
            report($ex);
            $this->error = 'Ocurrió un error al guardar los precios.';
        }
    }

    // ===== AGREGAR / EDITAR MATERIAL =============================

    public function abrirNuevo(string $tipo)
    {
        if ($this->editando || !in_array($tipo, ['perfil', 'accesorio', 'revestimiento'], true)) {
            return;
        }

        $this->mensaje = '';
        $this->error = '';
        $this->porEliminar = null;
        $this->resetValidation();
        $this->formId = null;
        $this->nuevoNombre = '';
        $this->nuevoPrecio = '';
        $this->nuevaUnidad = '';
        $this->nuevoDividir = '4.20';
        $this->nuevoDescuento = '0';
        $this->formTipo = $tipo;
    }

    // Todos los materiales se pueden editar (la API protege el nombre de los
    // que usa el calculo de cotizaciones: de esos solo cambia el precio)
    public function abrirEditar(string $tipo, int $id)
    {
        if ($this->editando || !in_array($tipo, ['perfil', 'accesorio', 'revestimiento'], true)) {
            return;
        }

        $fila = $this->buscarFila($tipo, $id);

        if (!$fila) {
            $this->error = 'No se encontró el material. Recargue la página e intente de nuevo.';
            return;
        }

        $this->mensaje = '';
        $this->error = '';
        $this->porEliminar = null;
        $this->resetValidation();
        $this->formId = $id;
        $this->nuevoNombre = $this->nombreLegible($fila[$this->claveNombre($tipo)] ?? '');
        $this->nuevoPrecio = (string) ($fila[$this->clavePrecio($tipo)] ?? '');
        $this->nuevaUnidad = ($tipo === 'accesorio' && $this->claveAcc['unidad'] !== '')
            ? (string) ($fila[$this->claveAcc['unidad']] ?? '')
            : '';
        $this->nuevoDividir = (string) ($fila['dividir_el_precio'] ?? '4.20');
        $this->nuevoDescuento = (string) ($fila['porcentaje_descuento_para_lineas_20'] ?? '0');
        $this->formTipo = $tipo;
    }

    public function cerrarForm()
    {
        $this->formTipo = '';
        $this->formId = null;
        $this->resetValidation();
    }

    public function guardarMaterial()
    {
        $this->resetValidation();
        $this->mensaje = '';
        $this->error = '';

        $tipo = $this->formTipo;

        if (!in_array($tipo, ['perfil', 'accesorio', 'revestimiento'], true)) {
            return;
        }

        $nombre = trim(preg_replace('/\s+/u', ' ', $this->nuevoNombre));
        $precio = str_replace(',', '.', trim($this->nuevoPrecio));
        $dividir = str_replace(',', '.', trim($this->nuevoDividir));
        $descuento = str_replace(',', '.', trim($this->nuevoDescuento));

        $hayError = false;

        if ($nombre === '') {
            $this->addError('nuevoNombre', 'Escriba el nombre del material.');
            $hayError = true;
        } elseif (mb_strlen($nombre) > 100) {
            $this->addError('nuevoNombre', 'El nombre es demasiado largo (máximo 100 letras).');
            $hayError = true;
        } elseif ($this->nombreExiste($tipo, $nombre)) {
            $this->addError('nuevoNombre', 'Ya existe un material con ese nombre.');
            $hayError = true;
        }

        if ($precio === '' || !is_numeric($precio) || (float) $precio < 0) {
            $this->addError('nuevoPrecio', 'Escriba un precio válido (0 o mayor).');
            $hayError = true;
        }

        if ($tipo === 'revestimiento' && ($dividir === '' || !is_numeric($dividir) || (float) $dividir <= 0)) {
            $this->addError('nuevoDividir', 'Escriba un número mayor a 0.');
            $hayError = true;
        }

        if ($tipo === 'perfil' && ($descuento === '' || !is_numeric($descuento) || (float) $descuento < 0 || (float) $descuento > 100)) {
            $this->addError('nuevoDescuento', 'Escriba un porcentaje entre 0 y 100.');
            $hayError = true;
        }

        if ($hayError) {
            return;
        }

        $material = [
            'tipo'   => $tipo,
            'nombre' => $nombre,
            'precio' => (float) $precio,
        ];

        if ($tipo === 'revestimiento') {
            $material['dividir'] = (float) $dividir;
        }

        if ($tipo === 'perfil') {
            $material['descuento'] = (float) $descuento;
        }

        if ($tipo === 'accesorio') {
            $material['unidad'] = mb_substr(trim($this->nuevaUnidad), 0, 50);
        }

        $esNuevo = $this->formId === null;

        try {
            $respuesta = $esNuevo
                ? $this->materiales_api->crear($material)
                : $this->materiales_api->actualizar($tipo, $this->formId, $material);

            if ($this->exito($respuesta)) {
                $this->formTipo = '';
                $this->formId = null;
                $this->cargarDatos();

                $mensajeOk = 'Material «' . mb_strtoupper($nombre) . '» '
                    . ($esNuevo ? 'agregado' : 'actualizado') . ' correctamente.';

                // Si la API aviso que el nombre no cambio (material que usa el calculo), se muestra ese aviso
                if (!$esNuevo && is_array($respuesta) && !empty($respuesta['message'])
                    && str_contains((string) $respuesta['message'], 'nombre no cambio')) {
                    $mensajeOk = (string) $respuesta['message'];
                }

                if ($this->error === '') {
                    $this->mensaje = $mensajeOk;
                }

                if ($esNuevo) {
                    $pestana = ['perfil' => 'est', 'accesorio' => 'acc', 'revestimiento' => 'rev'][$tipo];
                    $this->dispatch('mp-tab', tab: $pestana);
                }

                $this->js('
                    setTimeout(() => {
                        $wire.set("mensaje", "");
                    }, 4000);
                ');
            } else {
                $this->error = $this->mensajeApi($respuesta, 'No se pudo guardar el material.');
            }
        } catch (\Throwable $ex) {
            report($ex);
            $this->error = 'Ocurrió un error al guardar el material.';
        }
    }

    private function nombreExiste(string $tipo, string $nombre): bool
    {
        $buscado = mb_strtolower($this->nombreLegible($nombre));
        $clave = $this->claveNombre($tipo);

        foreach ($this->filasDe($tipo) as $fila) {
            if ($this->formId !== null && $this->idDe($fila) === $this->formId) {
                continue;
            }

            if (mb_strtolower($this->nombreLegible($fila[$clave] ?? '')) === $buscado) {
                return true;
            }
        }

        return false;
    }

    // ===== ELIMINAR MATERIAL =====================================

    // Todos se pueden intentar eliminar (la API rechaza los que usa el calculo)
    public function pedirEliminar(string $tipo, int $id)
    {
        if ($this->editando || !in_array($tipo, ['perfil', 'accesorio', 'revestimiento'], true)) {
            return;
        }

        $fila = $this->buscarFila($tipo, $id);

        if (!$fila) {
            $this->error = 'No se encontró el material. Recargue la página e intente de nuevo.';
            return;
        }

        $this->mensaje = '';
        $this->error = '';
        $this->formTipo = '';
        $this->porEliminar = [
            'tipo'   => $tipo,
            'id'     => $id,
            'nombre' => $this->nombreLegible($fila[$this->claveNombre($tipo)] ?? ''),
        ];
    }

    public function cancelarEliminar()
    {
        $this->porEliminar = null;
    }

    public function eliminar()
    {
        if (!$this->porEliminar) {
            return;
        }

        $tipo = (string) $this->porEliminar['tipo'];
        $id = (int) $this->porEliminar['id'];
        $nombre = (string) $this->porEliminar['nombre'];

        try {
            $respuesta = $this->materiales_api->eliminar($tipo, $id);

            if ($this->exito($respuesta)) {
                $this->porEliminar = null;
                $this->cargarDatos();

                if ($this->error === '') {
                    $this->mensaje = 'Material «' . $nombre . '» eliminado correctamente.';
                }

                $this->js('
                    setTimeout(() => {
                        $wire.set("mensaje", "");
                    }, 4000);
                ');
            } else {
                $this->porEliminar = null;
                $this->error = $this->mensajeApi($respuesta, 'No se pudo eliminar el material.');
            }
        } catch (\Throwable $ex) {
            report($ex);
            $this->porEliminar = null;
            $this->error = 'Ocurrió un error al eliminar el material.';
        }
    }

    // Convierte "perfil_riel_superior" en "RIEL SUPERIOR"
    public function nombreLegible(?string $texto): string
    {
        $texto = (string) $texto;
        $texto = preg_replace('/^perfil_/i', '', $texto);
        $texto = str_replace('_', ' ', $texto);

        return mb_strtoupper(trim($texto));
    }

    public function render()
    {
        return view('livewire.configuraciones.body.materia-prima');
    }
}