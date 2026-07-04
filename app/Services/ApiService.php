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

    // url api
    protected function apiUrl(){
        return env('API_URL');
    }
}