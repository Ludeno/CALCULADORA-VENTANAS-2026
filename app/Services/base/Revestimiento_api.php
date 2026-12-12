<?php

namespace App\Services\base;

use App\Services\ApiService;

class Revestimiento_api extends ApiService
{
    // GET: obtener los precios de los vidrios.
    public function precioVidrios()
    {
        return $this->client()
            ->connectTimeout(10)
            ->timeout(30)
            ->get($this->apiUrl() . '/precio_vidrios')
            ->throw()
            ->json(['precio_vidrios']);
    }

    // PATCH: actualizar los precios de los revestimientos.
    public function actualizarPreciosRevestimientos(array $revestimientos)
    {
        return $this->client()
            ->patch(
                $this->apiUrl() . '/update_precio_revestimientos',
                [
                    'revestimientos' => $revestimientos,
                ]
            )
            ->json();
    }

    // DELETE: eliminar un revestimiento.
    public function eliminarRevestimiento(int $id_eliminar_revestimiento)
    {
        return $this->client()
            ->delete(
                $this->apiUrl() . "/revestimiento/{$id_eliminar_revestimiento}"
            )
            ->json();
    }

    // POST: crear un revestimiento.
    public function crearRevestimiento(array $nuevo_revestimiento)
    {
        return $this->client()
            ->post(
                $this->apiUrl() . '/crear_revestimiento',
                [
                    'nuevo_revestimiento' => $nuevo_revestimiento,
                ]
            )
            ->json();
    }
}