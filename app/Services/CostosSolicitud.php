<?php

namespace App\Services;

use UnexpectedValueException;

/**
 * Valora los materiales de una ventana con el catálogo de la API.
 *
 * Los importes son por UNA ventana. Solicitudes aplica la cantidad una sola vez.
 * Este servicio no modifica ni guarda el presupuesto comercial original.
 */
class CostosSolicitud
{
    private const PERFILES = [
        'perfil_riel_superior' => 'Riel superior',
        'perfil_riel_inferior' => 'Riel inferior',
        'perfil_jamba' => 'Jamba',
        'perfil_parante' => 'Parante',
        'perfil_gancho' => 'Gancho',
        'perfil_zocalo' => 'Zócalo',
        'perfil_union_de_hoja' => 'Unión de hoja',
    ];

    // Clave del presupuesto => [nombre en catálogo, clave de cantidad, divisor CM].
    private const ACCESORIOS = [
        'silicona' => ['silicona', 'silicona', 1],
        'burlet' => ['burlet', 'burlet', 100],
        'felpa' => ['felpa', 'cantidad', 100],
        'rodamientos' => ['rodamientos', 'cantidad', 1],
        'pico_de_loro' => ['pico_de_loro', 'cantidad', 1],
        'tornillos_por_jamba' => ['tornillos_por_jamba', 'cantidad', 1],
        'tornillos_para_hoja' => ['tornillos_6x3/8_para_hoja', 'cantidad', 1],
        'tornillos_para_fijar' => ['tornillos_para_fijar', 'cantidad', 1],
        'tornillos_para_empotre' => ['tornillos_para_empotre', 'cantidad', 1],
        'ramplu' => ['ramplu', 'cantidad', 1],
    ];

    public function normalizarVentana(array $ventana): array
    {
        foreach (['computos_metricos_cm', 'presupuesto_ventana_p', 'informe_de_presupuesto'] as $campo) {
            $valor = $ventana[$campo] ?? [];

            // Eloquent normalmente devuelve arrays; admite JSON de exportaciones antiguas.
            for ($intento = 0; is_string($valor) && $intento < 2; $intento++) {
                try {
                    $valor = json_decode($valor, true, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new UnexpectedValueException('La ventana contiene un JSON inválido.', 0, $e);
                }
            }

            if (!is_array($valor)) {
                throw new UnexpectedValueException('Los datos de la ventana tienen un formato inválido.');
            }

            $ventana[$campo] = $valor;
        }

        if (empty($ventana['computos_metricos_cm'])) {
            throw new UnexpectedValueException('La ventana no contiene sus cómputos métricos.');
        }

        return $ventana;
    }

    public function catalogo(array $respuesta): array
    {
        if (($respuesta['success'] ?? false) !== true || !empty($respuesta['errores'])) {
            throw new UnexpectedValueException('No se pudieron obtener todos los precios vigentes. Intenta nuevamente.');
        }

        $materiales = $respuesta['materiales'] ?? null;
        if (!is_array($materiales)) {
            throw new UnexpectedValueException('La respuesta de precios está incompleta.');
        }

        foreach (['perfil', 'accesorio', 'revestimiento'] as $tipo) {
            if (!isset($materiales[$tipo]) || !is_array($materiales[$tipo])) {
                throw new UnexpectedValueException('La respuesta de precios está incompleta.');
            }
        }

        return $materiales;
    }

    public function opcionesVidrio(array $materiales): array
    {
        $opciones = [];
        $ids = [];

        foreach ($materiales['revestimiento'] ?? [] as $fila) {
            if (!is_array($fila) || !empty($fila['deleted_at'])) {
                continue;
            }

            $id = filter_var($fila['id_precio_vidrio'] ?? null, FILTER_VALIDATE_INT);

            if ($id === false || $id < 1 || isset($ids[$id])) {
                throw new UnexpectedValueException('El catálogo contiene un identificador de vidrio inválido o duplicado.');
            }

            $nombre = is_string($fila['tipo_vidrio'] ?? null) ? trim($fila['tipo_vidrio']) : '';

            if ($nombre === '') {
                throw new UnexpectedValueException('El catálogo contiene un vidrio sin nombre.');
            }

            $precio = $this->numero($fila['precio'] ?? null, 'el precio del vidrio ' . $nombre);
            $divisor = $this->numero($fila['dividir_el_precio'] ?? null, 'el divisor del vidrio ' . $nombre);

            if ($divisor <= 0) {
                throw new UnexpectedValueException('El divisor del precio del vidrio debe ser mayor que cero.');
            }

            if (!is_finite($precio / $divisor)) {
                throw new UnexpectedValueException('El precio por metro cuadrado del vidrio no es válido.');
            }

            $ids[$id] = true;

            $opciones[] = [
                'id' => $id,
                'nombre' => $nombre,
                'precio' => $precio,
                'divisor' => $divisor,
                'precio_m2' => $precio / $divisor,
            ];
        }

        return $opciones;
    }

    public function datosVidrio(array $ventana): array
    {
        $ventana = $this->normalizarVentana($ventana);
        $cm = $ventana['computos_metricos_cm'];
        $guardado = $ventana['presupuesto_ventana_p']['body_materiales']['para_estructura']['vidrio_estructura'] ?? [];
        $tipo = $cm['cabecera']['tipo_de_vidrio'] ?? $guardado['tipo_vidrio'] ?? '';

        return [
            'cantidad' => $this->cantidad(
                $cm['cuerpo_vidrio']['I_area_vidrio'] ?? null,
                $guardado['cantidad'] ?? null,
                1,
                'Vidrio'
            ),
            'tipo_vidrio' => is_string($tipo) && trim($tipo) !== '' ? trim($tipo) : 'Sin especificar',
        ];
    }

    public function idVidrioPorNombre(string $nombre, array $opciones): ?int
    {
        $ids = [];

        foreach ($opciones as $opcion) {
            if ($this->nombreNormalizado($opcion['nombre']) === $this->nombreNormalizado($nombre)) {
                $ids[] = $opcion['id'];
            }
        }

        // Nunca se eliminan espesores ni se reutiliza el ID de la antigua base local.
        return count($ids) === 1 ? $ids[0] : null;
    }

    private function nombreNormalizado(string $nombre): string
    {
        return mb_strtolower(
            preg_replace('/\s+/u', ' ', trim($nombre)) ?? trim($nombre),
            'UTF-8'
        );
    }

    public function cantidadVentanas(array $ventana): int
    {
        $ventana = $this->normalizarVentana($ventana);

        $cantidad = $this->numero(
            $ventana['computos_metricos_cm']['cabecera']['cantidad']
                ?? $ventana['informe_de_presupuesto']['cantidad']
                ?? null,
            'la cantidad de ventanas'
        );

        if ($cantidad < 1 || floor($cantidad) !== $cantidad || $cantidad >= PHP_INT_MAX) {
            throw new UnexpectedValueException('La cantidad de ventanas debe ser un entero mayor que cero.');
        }

        return (int) $cantidad;
    }

    public function calcular(array $ventana, array $materiales, ?int $idVidrioVigente = null): array
    {
        $ventana = $this->normalizarVentana($ventana);
        $cm = $ventana['computos_metricos_cm'];
        $mat = $ventana['presupuesto_ventana_p']['body_materiales'] ?? [];
        $cabecera = $cm['cabecera'] ?? [];

        $cantidad = $this->cantidadVentanas($ventana);

        $linea = $this->numero($cabecera['linea'] ?? null, 'la línea de la ventana');

        if (!in_array($linea, [20.0, 25.0], true)) {
            throw new UnexpectedValueException('La ventana debe pertenecer a la línea 20 o 25.');
        }

        $perfiles = [];

        foreach (self::PERFILES as $clave => $nombre) {
            $cantidadPerfil = $this->cantidad(
                $cm['cuerpo_perfiles'][$clave] ?? null,
                $mat['para_estructura'][$clave]['cantidad'] ?? null,
                100,
                $nombre
            );

            $precio = 0.0;

            if ($cantidadPerfil > 0) {
                $fila = $this->buscar($materiales['perfil'], 'estructura', $clave);
                $precio = $this->numero($fila['precio_unitario'] ?? null, 'el precio de ' . $nombre);

                if ($linea === 20.0 && $clave !== 'perfil_union_de_hoja') {
                    $descuento = $this->numero(
                        $fila['porcentaje_descuento_para_lineas_20'] ?? null,
                        'el descuento de ' . $nombre
                    );

                    if ($descuento > 100) {
                        throw new UnexpectedValueException(
                            'El descuento de ' . $nombre . ' no puede superar el 100 %.'
                        );
                    }

                    // Mismo orden de operaciones que los servicios de cálculo de la API.
                    $precio -= $precio * ($descuento / 100);
                }
            }

            $perfiles[$clave] = [
                'cantidad' => $cantidadPerfil,
                'precio_lineal_bs' => $precio,
                'precio_subtotal_bs' => $cantidadPerfil * $precio,
            ];
        }

        $accesorios = [];

        foreach (self::ACCESORIOS as $clave => [$nombreCatalogo, $campoCantidad, $divisor]) {
            // La API asigna un ramplú por cada tornillo para empotre.
            $claveCM = $clave === 'ramplu' ? 'tornillos_para_empotre' : $clave;

            $cantidadAccesorio = $this->cantidad(
                $cm['cuerpo_accesorios'][$claveCM] ?? null,
                $mat['accesorios'][$clave][$campoCantidad] ?? null,
                $divisor,
                str_replace('_', ' ', $nombreCatalogo)
            );

            $precio = 0.0;

            if ($cantidadAccesorio > 0) {
                $fila = $this->buscar($materiales['accesorio'], 'accesorio', $nombreCatalogo);

                $precio = $this->numero(
                    $fila['precio_unitario'] ?? null,
                    'el precio de ' . str_replace('_', ' ', $nombreCatalogo)
                );
            }

            $accesorios[$clave] = [
                'cantidad' => $cantidadAccesorio,
                'cantidad_solicitud' => $cantidadAccesorio * $divisor,
                'precio_lineal_bs' => $precio,
                'precio_subtotal_bs' => $cantidadAccesorio * $precio,
            ];
        }

        $datosVidrio = $this->datosVidrio($ventana);
        $area = $datosVidrio['cantidad'];
        $tipoVidrio = $datosVidrio['tipo_vidrio'];
        $tipoVigente = $tipoVidrio;
        $avisos = [];
        $costoVidrio = 0.0;

        if ($area > 0) {
            $opciones = $this->opcionesVidrio($materiales);
            $id = $idVidrioVigente ?? $this->idVidrioPorNombre($tipoVidrio, $opciones);
            $vigentes = array_column($opciones, null, 'id');

            if ($id === null || !isset($vigentes[$id])) {
                throw new UnexpectedValueException(
                    'Selecciona un vidrio vigente para "' . $tipoVidrio . '" en esta solicitud.'
                );
            }

            $fila = $vigentes[$id];
            $tipoVigente = $fila['nombre'];
            $costoVidrio = $area * $fila['precio_m2'];

            if ($this->nombreNormalizado($tipoVidrio) !== $this->nombreNormalizado($tipoVigente)) {
                $avisos[] = 'Vidrio valorado: "' . $tipoVigente
                    . '". Nombre guardado: "' . $tipoVidrio . '".';
            }
        }

        $total = array_sum(array_column($perfiles, 'precio_subtotal_bs'))
            + array_sum(array_column($accesorios, 'precio_subtotal_bs'))
            + $costoVidrio;

        if (!is_finite($total)) {
            throw new UnexpectedValueException('Los datos de la ventana producen un importe inválido.');
        }

        return [
            'cantidad_ventanas' => $cantidad,
            'perfiles' => $perfiles,
            'accesorios' => $accesorios,
            'vidrio' => [
                'cantidad' => $area,
                'precio_subtotal_bs' => $costoVidrio,
                'tipo_vidrio' => $tipoVigente,
            ],
            'total_materiales' => $total,
            'avisos' => $avisos,
        ];
    }

    private function cantidad(mixed $computo, mixed $presupuesto, int $divisor, string $nombre): float
    {
        // En cómputos los perfiles, burlet y felpa están en cm; en presupuesto ya son m.
        if ($computo !== null) {
            return $this->numero($computo, 'la cantidad de ' . $nombre) / $divisor;
        }

        return $this->numero($presupuesto, 'la cantidad de ' . $nombre);
    }

    private function buscar(array $filas, string $campo, string $nombre): ?array
    {
        $encontrada = null;

        foreach ($filas as $fila) {
            if (!is_array($fila) || !empty($fila['deleted_at']) || ($fila[$campo] ?? null) !== $nombre) {
                continue;
            }

            if ($encontrada !== null) {
                throw new UnexpectedValueException(
                    'Hay precios duplicados para ' . str_replace('_', ' ', $nombre) . '. Revisa Precios.'
                );
            }

            $encontrada = $fila;
        }

        return $encontrada;
    }

    private function numero(mixed $valor, string $nombre): float
    {
        if (!is_numeric($valor) || !is_finite((float) $valor) || (float) $valor < 0) {
            throw new UnexpectedValueException(
                'Falta un valor válido para ' . $nombre . '. Revisa Precios y los datos de la ventana.'
            );
        }

        return (float) $valor;
    }
}