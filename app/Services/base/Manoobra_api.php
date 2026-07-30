<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Manoobra_api extends ApiService
{
    // get
    public function precioManoobra()
    {
        return $this->client()
            ->get($this->apiUrl() . '/precio_manoobra')
            ->json(['precio_mano_obra']);
    }

    // patch - actualizamos todos los campos de mano de obra - enviamos a la api
    public function actualizarPreciosManoobra(array $mano_obras)
    {
        return $this->client()
            ->patch(
                $this->apiUrl() . "/update_precio_manoobra",
                [
                    'mano_obras' => $mano_obras,
                ]
            )
            ->json();
    }
}
