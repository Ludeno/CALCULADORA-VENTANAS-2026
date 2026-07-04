<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Revestimiento_api extends ApiService
{
    // get
    public function precioVidrios()
    {
        return $this->client()
            ->get($this->apiUrl() . '/precio_vidrios')
            ->json(['precio_vidrios']);
    }
}
