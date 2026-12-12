<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Accesorios_api extends ApiService
{
    // get
    public function precioAccesorios()
    {
        return $this->client()
            ->get($this->apiUrl() . '/precio_accesorios')
            ->json(['precio_accesorios']);
    }

    // patch - actualizamos todas las accesosrios - enviamos a la api
    public function actualizarPreciosAccesorios(array $accesorios)
    {
        return $this->client()
            ->patch(
                $this->apiUrl() . "/update_precio_accesorios",
                [
                    'accesorios' => $accesorios,
                ]
            )
            ->json();
    }

    // post - creamos un accesorio nuevo - enviamos a la api
    public function crearAccesorio(array $nuevo_accesorio)
    {
        return $this->client()
            ->post(
                $this->apiUrl() . '/crear_accesorio',
                [
                    'nuevo_accesorio' => $nuevo_accesorio,
                ]
            )
            ->json();
    }
}