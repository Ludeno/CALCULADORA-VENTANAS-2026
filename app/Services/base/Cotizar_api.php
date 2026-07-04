<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Cotizar_api extends ApiService
{
    // post
    public function cotizar(array $datos)
    {
        return $this->client()
            ->post($this->apiUrl() . '/cotizar', $datos)
            ->json();
    }
}
