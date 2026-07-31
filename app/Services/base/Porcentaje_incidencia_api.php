<?php

namespace App\Services\base;

// api
use App\Services\ApiService;

class Porcentaje_incidencia_api extends ApiService
{
    // get
    public function porcentajeIncidencia()
    {
        return $this->client()
            ->get($this->apiUrl() . '/porcentaje_incidencias')
            ->json(['porcentaje_incidencias']);
    }

    // patch - actualizamos todos los campos de mano de obra - enviamos a la api
    public function actualizarPorcentajeIncidencia(array $porcentaje_incidencias)
    {
        return $this->client()
            ->patch(
                $this->apiUrl() . "/update_porcentaje_incidencia",
                [
                    'porcentaje_incidencias' => $porcentaje_incidencias,
                ]
            )
            ->json();
    }
}
