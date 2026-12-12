<?php

namespace App\Services\base;

// api
use App\Services\ApiService;
use Illuminate\Support\Facades\Log;

class Estrcuturas_api extends ApiService
{
    // get - lista de estructuras (perfiles)
    public function precioEstructuras()
    {
        $url = $this->apiUrl() . '/precio_estructuras';

        $respuesta = $this->client()
            ->acceptJson()
            ->get($url);

        $datos = $respuesta->json();

        // DEPURACION (quitar cuando funcione): que contesto realmente la API
        Log::info('Estrcuturas_api GET', [
            'url'    => $url,
            'status' => $respuesta->status(),
            'claves' => is_array($datos) ? array_keys($datos) : gettype($datos),
            'body'   => mb_substr($respuesta->body(), 0, 300),
        ]);

        return $this->extraerLista($datos, 'precio_estructuras');
    }

    // patch - actualizamos todas las estructuras - enviamos a la api
    public function actualizarPreciosEstructuras(array $estructuras)
    {
        $url = $this->apiUrl() . '/update_precio_estructuras';

        $respuesta = $this->client()
            ->asJson()
            ->acceptJson()
            ->patch($url, [
                'estructuras' => $estructuras,
            ]);

        Log::info('Estrcuturas_api PATCH', [
            'url'    => $url,
            'status' => $respuesta->status(),
            'body'   => mb_substr($respuesta->body(), 0, 300),
        ]);

        return $respuesta->json();
    }

    // Saca la lista de filas sin importar como la envuelva la API
    private function extraerLista($datos, string $clave): array
    {
        if (!is_array($datos)) {
            return [];
        }

        // 1) clave esperada, o envolturas comunes ({data: [...]}, {data: {data: [...]}})
        foreach ([$clave, 'data', 'estructuras', 'items', 'resultados'] as $k) {
            if (isset($datos[$k]) && is_array($datos[$k])) {
                $valor = $datos[$k];

                if (isset($valor['data']) && is_array($valor['data'])) {
                    $valor = $valor['data'];
                }

                return array_values($valor);
            }
        }

        // 2) la lista viene directamente en la raiz: [ {...}, {...} ]
        if (array_is_list($datos) && !empty($datos) && is_array($datos[0])) {
            return $datos;
        }

        // 3) primer valor que sea una lista de filas
        foreach ($datos as $valor) {
            if (is_array($valor) && !empty($valor) && is_array(reset($valor))) {
                return array_values($valor);
            }
        }

        return [];
    }
}