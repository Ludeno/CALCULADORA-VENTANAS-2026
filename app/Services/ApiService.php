<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

class ApiService
{
    public static function superadminDisponible(): bool
    {
        return app()->environment('local', 'testing')
            && config('ludeno.superadmin_habilitado') === true;
    }

    public static function sesionSuperadmin(): bool
    {
        return session()->get('ludeno_rol') === 'superadministrador';
    }

    protected function clienteConClave(string $clave)
    {
        abort_if(
            $clave === '',
            503,
            'Falta configurar la API.'
        );

        return Http::acceptJson()
            ->asJson()
            ->connectTimeout(8)
            ->timeout(30)
            ->withOptions([
                'allow_redirects' => false,
            ])
            ->withHeaders([
                'X-API-KEY' => $clave,
            ]);
    }

    protected function conToken($cliente, bool $usarToken)
    {
        $token = session()->get('ludeno_token');

        if ($usarToken && is_string($token) && $token !== '') {

            $cliente = $cliente->withToken(
                Crypt::decryptString($token)
            );

        }

        return $cliente;
    }

    protected function client(bool $usarToken = true)
    {
        abort_if(
            $usarToken && self::sesionSuperadmin(),
            403
        );

        return $this->conToken(
            $this->clienteConClave(
                (string) config('ludeno.api_key')
            ),
            $usarToken
        );
    }

    protected function apiUrl()
    {
        $url = rtrim(
            (string) config('ludeno.api_url'),
            '/'
        );

        abort_unless(
            filter_var($url, FILTER_VALIDATE_URL)
            && parse_url($url, PHP_URL_SCHEME) === 'https',
            503,
            'La API debe utilizar HTTPS.'
        );

        return $url;
    }

    public function enviar(
        string $metodo,
        string $ruta,
        array $datos = [],
        bool $usarToken = true,
        ?bool $superadmin = null
    ): Response {

        $super = $superadmin ?? self::sesionSuperadmin();

        abort_if(
            $usarToken && $super !== self::sesionSuperadmin(),
            403
        );

        abort_unless(
            $super === str_starts_with($ruta, '/superadmin/'),
            403
        );

        if ($super) {

            abort_unless(
                self::superadminDisponible(),
                403
            );

            $url = rtrim(
                (string) config('ludeno.superadmin_api_url'),
                '/'
            );

            $host = strtolower(
                (string) parse_url($url, PHP_URL_HOST)
            );

            $hostNormal = strtolower(
                (string) parse_url(
                    (string) config('ludeno.api_url'),
                    PHP_URL_HOST
                )
            );

            abort_unless(
                filter_var($url, FILTER_VALIDATE_URL)
                && parse_url($url, PHP_URL_SCHEME) === 'https'
                && parse_url($url, PHP_URL_PATH) === '/api/v1'
                && !parse_url($url, PHP_URL_USER)
                && !parse_url($url, PHP_URL_PASS)
                && !parse_url($url, PHP_URL_QUERY)
                && !parse_url($url, PHP_URL_FRAGMENT)
                && $host !== $hostNormal
                && $host !== 'cal-ven.xn--ludeo-rta.com',
                503,
                'Configura la API independiente de pruebas.'
            );

            $cliente = $this->conToken(
                $this->clienteConClave(
                    (string) config('ludeno.superadmin_api_key')
                ),
                $usarToken
            );

        } else {

            $url = $this->apiUrl();

            $cliente = $this->client($usarToken);

        }

        return $cliente->send(
            $metodo,
            $url . $ruta,
            strtoupper($metodo) === 'GET'
                ? ['query' => $datos]
                : ['json' => $datos]
        );
    }
}