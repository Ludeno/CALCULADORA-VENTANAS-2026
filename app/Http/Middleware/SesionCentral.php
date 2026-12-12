<?php

namespace App\Http\Middleware;

use App\Services\ApiService;
use Closure;
use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SesionCentral
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if ($request->routeIs(
            'entrada',
            'login',
            'login.enviar',
            'logout',
            'archivos.sistema'
        )) {

            return $next($request);

        }

        if (!$request->session()->has('ludeno_token')) {

            return $this->volverLogin($request);

        }

        $super = ApiService::sesionSuperadmin();

        if ($super && !ApiService::superadminDisponible()) {

            return $this->volverLogin($request);

        }

        try {

            $r = app(ApiService::class)->enviar(
                'GET',
                $super ? '/superadmin/me' : '/me'
            );

        } catch (DecryptException $e) {

            return $this->volverLogin($request);

        } catch (ConnectionException $e) {

            abort(
                503,
                'No se pudo conectar con la API.'
            );

        }

        if (in_array($r->status(), [401, 403], true)) {

            return $this->volverLogin($request);

        }

        abort_unless(
            $r->ok(),
            503,
            'No se pudo verificar la sesion.'
        );

        $u = $r->json('usuario');

        $roles = $super
            ? ['superadministrador']
            : ['administrador', 'cliente'];

        abort_unless(
            is_array($u)
            && is_numeric($u['id'] ?? null)
            && (int) $u['id'] > 0
            && is_string($u['name'] ?? null)
            && is_string($u['email'] ?? null)
            && ($u['activo'] ?? false) === true
            && in_array($u['rol'] ?? null, $roles, true),
            503,
            'Respuesta de usuario invalida.'
        );

        Auth::shouldUse('web');

        Auth::guard('web')->setUser(
            new GenericUser([
                'id' => (int) $u['id'],
                'name' => $u['name'],
                'email' => $u['email'],
                'rol' => $u['rol'],
                'activo' => true,
            ])
        );

        // PERMISOS DEL SUPERADMINISTRADOR

        if ($super) {

            abort_unless(
                $request->routeIs(
                    'inicio',
                    'superadmin.panel',
                    'superadmin.pagos',
                    'superadmin.empresas.guardar',
                    'superadmin.empresas.renovar',
                    'superadmin.empresas.estado'
                ),
                403
            );

        } else {

            abort_if(
                $request->routeIs('superadmin.*'),
                403
            );

            // PERMISOS DEL CLIENTE

            if ($u['rol'] === 'cliente') {

                abort_unless(
                    $request->routeIs(
                        'inicio',
                        'portal.cotizaciones',
                        'portal.detalle',
                        'portal.pdf',
                        'profile.show',
                        'perfil.guardar'
                    ),
                    403,
                    'No tienes permiso para acceder a esta funcion.'
                );

            }

        }

        $respuesta = $next($request);

        $respuesta->headers->set(
            'Cache-Control',
            'no-store, private'
        );

        return $respuesta;
    }

    private function volverLogin(
        Request $request
    ): Response {

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}