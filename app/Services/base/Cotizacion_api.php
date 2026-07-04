<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Cotizacion_api extends ApiService
{
    // post - envio de datos a la api
    public function cotizacion(array $datos)
    {
        return $this->client()
            ->post($this->apiUrl() . '/calcular', $datos)
            ->json();
    }
}
