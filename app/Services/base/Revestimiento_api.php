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
}
