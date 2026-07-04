<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    // headers
    protected function client()
    {
        return Http::withHeaders([
            'X-API-KEY' => env('API_KEY'),
            'Accept' => 'application/json',
        ]);
    }

    // get
    public function precioVidrios()
    {
        return $this->client()
            ->get(env('API_URL') . '/precio_vidrios')
            ->json(['precio_vidrios']);
    }

    // post
    public function cotizar(array $datos)
    {
        return $this->client()
            ->post(env('API_URL') . '/cotizar', $datos)
            ->json();
    }
}