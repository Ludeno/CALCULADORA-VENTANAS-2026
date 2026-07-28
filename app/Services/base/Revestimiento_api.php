<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Revestimiento_api extends ApiService
{
    // get - todos los precios de los revestimeintos(vidrios)
    public function precioVidrios()
    {
        return $this->client()
            ->get($this->apiUrl() . '/precio_vidrios')
            ->json(['precio_vidrios']);
    }

    // patch - actualizamos todas los revestimeintos - enviamos a la api
    public function actualizarPreciosRevestimientos(array $revestimientos)
    {
        return $this->client()
            ->patch(
                $this->apiUrl() . "/update_precio_revestimientos",
                [
                    'revestimientos' => $revestimientos,
                ]
            )
            ->json();
    }

    // delete - eliminamos un revestimiento - enviamos a la api
    public function eliminarRevestimiento(int $id_eliminar_revestimiento)
    {
        return $this->client()
            ->delete(
                $this->apiUrl() . "/revestimiento/{$id_eliminar_revestimiento}"
            )
            ->json();
    }

    // post - creamos un revestimiento - enviamos a la api
    public function crearRevestimiento(array $nuevo_revestimiento)
    {
        return $this->client()
            ->post(
                $this->apiUrl() . '/crear_revestimiento',
                [
                    'nuevo_revestimiento' => $nuevo_revestimiento
                ]
            )
            ->json();
    }
}
