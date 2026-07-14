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

    // post - guardamos datos - enviamos a la api
    public function guardar(array $cotizaciones_datos)
    {
        return $this->client()
            ->post($this->apiUrl() . '/guardar', $cotizaciones_datos)
            ->json();
    }

    // post - obtenemos los datos de las ventanas y su cotizacion apartir de el id_cotizacion
    public function id_cotizacion(int $id_cotizacion)
    {
        return $this->client()
            ->post($this->apiUrl() . '/id_cotizacion', ['id_cotizacion' => $id_cotizacion])
            ->json();
    }

    // get - obtenemos todas las cotizaciones
    public function cotizaciones()
    {
        return $this->client()
            ->get($this->apiUrl() . '/cotizaciones')
            ->json(['cotizaciones']);
    }
}
