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
}
