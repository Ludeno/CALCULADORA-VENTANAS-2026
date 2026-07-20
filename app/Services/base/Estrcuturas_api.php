<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Estrcuturas_api extends ApiService
{
    // get
    public function precioEstructuras()
    {
        return $this->client()
            ->get($this->apiUrl() . '/precio_estructuras')
            ->json(['precio_estructuras']);
    }

    // patch - actualizamos todas las estructuras - enviamos a la api
    public function actualizarPreciosEstructuras(array $estructuras)
    {
        return $this->client()
            ->patch(
                $this->apiUrl() . "/update_precio_estructuras",
                [
                    'estructuras' => $estructuras,
                ]
            )
            ->json();
    }
}
