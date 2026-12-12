<?php

namespace App\Services\base;

use App\Services\ApiService;
use Illuminate\Http\Client\Response;
use UnexpectedValueException;

class Cotizacion_api extends ApiService
{
    // Calcular utilizando la API.
    public function cotizacion(array $datos)
    {
        $resultado = $this->client()
            ->connectTimeout(10)
            ->timeout(30)
            ->post($this->apiUrl() . '/calcular', $datos)
            ->throw()
            ->json();

        if (
            !is_array($resultado)
            || !is_array($resultado['informe_de_presupuesto'] ?? null)
        ) {
            throw new \UnexpectedValueException(
                'La API no devolvió una cotización válida.'
            );
        }

        return $resultado;
    }

    // Guardar una cotización.
    public function guardar(array $cotizaciones_datos)
    {
        return $this->client()
            ->post($this->apiUrl() . '/guardar', $cotizaciones_datos)
            ->json();
    }

    // Actualizar una cotización conservando su número.
    public function actualizar(int $id_cotizacion, array $cotizaciones_datos)
    {
        return $this->client()
            ->put(
                $this->apiUrl() . '/cotizacion/' . $id_cotizacion,
                $cotizaciones_datos
            )
            ->json();
    }

    // Consultar los datos de una cotización.
    public function id_cotizacion(int $id_cotizacion)
    {
        return $this->client()
            ->post(
                $this->apiUrl() . '/id_cotizacion',
                ['id_cotizacion' => $id_cotizacion]
            )
            ->json();
    }

    // Cotizaciones activas.
    public function cotizaciones(): array
    {
        return $this->leerLista('/cotizaciones');
    }

    // Cotizaciones eliminadas.
    public function eliminadas(): array
    {
        return $this->leerLista('/cotizaciones_eliminadas');
    }

    // Eliminar una cotización.
    public function eliminar(int $id_cotizacion): bool
    {
        $respuesta = $this->client()
            ->connectTimeout(10)
            ->timeout(30)
            ->delete($this->apiUrl() . '/cotizacion/' . $id_cotizacion)
            ->throw();

        return $this->confirmarOperacion($respuesta);
    }

    // Restaurar una cotización eliminada.
    public function restaurar(int $id_cotizacion): bool
    {
        $respuesta = $this->client()
            ->connectTimeout(10)
            ->timeout(30)
            ->patch(
                $this->apiUrl() . '/restaurar_cotizacion/' . $id_cotizacion
            )
            ->throw();

        return $this->confirmarOperacion($respuesta);
    }

    private function leerLista(string $ruta): array
    {
        $respuesta = $this->client()
            ->connectTimeout(10)
            ->timeout(30)
            ->get($this->apiUrl() . $ruta)
            ->throw();

        $datos = $respuesta->json();

        if (
            !$respuesta->successful()
            || !is_array($datos)
            || (array_key_exists('success', $datos) && $datos['success'] !== true)
            || !is_array($datos['cotizaciones'] ?? null)
            || !array_is_list($datos['cotizaciones'])
        ) {
            throw new UnexpectedValueException(
                'La API devolvió una lista de cotizaciones inválida.'
            );
        }

        foreach ($datos['cotizaciones'] as $fila) {
            if (!is_array($fila)) {
                throw new UnexpectedValueException(
                    'La API devolvió una cotización con formato inválido.'
                );
            }

            $id = filter_var(
                $fila['id_cotizacion'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($id === false || $id < 1) {
                throw new UnexpectedValueException(
                    'La API devolvió una cotización sin identificador válido.'
                );
            }

            if (
                $ruta === '/cotizaciones_eliminadas'
                && empty($fila['deleted_at'])
            ) {
                throw new UnexpectedValueException(
                    'La API devolvió una cotización activa en la lista de eliminadas.'
                );
            }
        }

        return $datos['cotizaciones'];
    }

    private function confirmarOperacion(Response $respuesta): bool
    {
        $datos = $respuesta->json();

        if (
            !$respuesta->successful()
            || !is_array($datos)
            || !is_bool($datos['success'] ?? null)
        ) {
            throw new UnexpectedValueException(
                'La API no devolvió una confirmación válida de la operación.'
            );
        }

        return $datos['success'];
    }
}