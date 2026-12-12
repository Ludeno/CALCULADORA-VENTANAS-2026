<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class CuentaCentralController extends Controller
{
    public function __construct(
        private ApiService $api
    ) {}

    // MOSTRAR LOGIN

    public function login()
    {
        return view('auth.login');
    }

    // INICIAR SESION SEGUN EL ROL

    public function entrar(Request $request)
    {
        $datos = $request->validate([

            'rol' => 'required|in:superadministrador,administrador,cliente',

            'email' => 'required|email|max:255',

            'password' => 'required|string|max:255',

        ], [

            'rol.required' =>
                'Debe seleccionar un tipo de usuario.',

            'rol.in' =>
                'El tipo de usuario seleccionado no es valido.',

            'email.required' =>
                'Debe ingresar su correo electronico.',

            'email.email' =>
                'Debe ingresar un correo electronico valido.',

            'password.required' =>
                'Debe ingresar su contrasena.',

        ]);

        // MOSTRAR MENSAJES DE ERROR

        $volver = function (
            string $mensaje,
            string $campo = 'email'
        ) use ($request) {

            return back()
                ->withErrors([
                    $campo => $mensaje,
                ])
                ->withInput(
                    $request->only('email', 'rol')
                );
        };

        $esSuper = $datos['rol'] === 'superadministrador';

        if ($esSuper && !ApiService::superadminDisponible()) {

            return $volver(
                'El acceso del Superadministrador esta deshabilitado.',
                'rol'
            );

        }

        // AUTENTICAR EN HOSTINGER

        try {

            $r = $this->api->enviar(
                'POST',
                $esSuper ? '/superadmin/login' : '/login',
                [
                    'email' => $datos['email'],
                    'password' => $datos['password'],
                ],
                false,
                $esSuper
            );

        } catch (ConnectionException $e) {

            return $volver(
                'No se pudo conectar con Hostinger.'
            );
        }

        // CONTROL DE INTENTOS

        if ($r->status() === 429) {

            return $volver(
                'Demasiados intentos. Intenta nuevamente en un minuto.'
            );
        }

        // VERIFICAR CREDENCIALES

        if (in_array($r->status(), [401, 403, 422], true)) {

            return $volver(
                'Correo o contrasena incorrectos, o cuenta desactivada.'
            );
        }

        if (!$r->ok()) {

            return $volver(
                'No se pudo iniciar sesion en la API.'
            );
        }

        // OBTENER EL TOKEN

        $token = $r->json('token');

        if (
            !is_string($token)
            || preg_match('/^[a-f0-9]{64}$/D', $token) !== 1
        ) {

            return $volver(
                'La API no devolvio una sesion valida.'
            );
        }

        // CERRAR UNA SESION ANTERIOR

        if ($request->session()->has('ludeno_token')) {

            try {

                $this->api->enviar(
                    'POST',
                    ApiService::sesionSuperadmin() ? '/superadmin/logout' : '/logout'
                );

            } catch (\Throwable $e) {

                // El token anterior tiene su propio vencimiento.

            }
        }

        // REGENERAR SESION LOCAL

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $request->session()->put(
            'ludeno_token',
            Crypt::encryptString($token)
        );

        $request->session()->put(
            'ludeno_rol',
            $datos['rol']
        );

        // COMPROBAR EL ROL REAL DEL USUARIO

        $autorizado = false;

        try {

            $respuestaUsuario = $this->api->enviar(
                'GET',
                $esSuper ? '/superadmin/me' : '/me'
            );

            if (!$respuestaUsuario->ok()) {

                return $volver(
                    'No se pudo verificar el usuario en Hostinger.'
                );
            }

            $usuario = $respuestaUsuario->json('usuario');

            if (
                !is_array($usuario)
                || ($usuario['activo'] ?? false) !== true
            ) {

                return $volver(
                    'El usuario no esta activo o no es valido.'
                );
            }

            $rolReal = $usuario['rol'] ?? null;

            $rolSeleccionado = $datos['rol'];

            // VALIDAR QUE LOS ROLES COINCIDAN

            if ($rolReal !== $rolSeleccionado) {

                return $volver(
                    'El tipo de usuario seleccionado no corresponde a su cuenta.',
                    'rol'
                );
            }

            // PERMITIR EL ACCESO

            $autorizado = true;

            return redirect()->route('inicio');

        } catch (ConnectionException $e) {

            return $volver(
                'No se pudo verificar el rol del usuario.'
            );

        } finally {

            // SI NO COINCIDE EL ROL, ELIMINAR LA SESION

            if (!$autorizado) {

                try {

                    $this->api->enviar(
                        'POST',
                        ApiService::sesionSuperadmin() ? '/superadmin/logout' : '/logout'
                    );

                } catch (\Throwable $e) {

                    // El token remoto tiene su propio vencimiento.

                }

                $request->session()->forget(
                    ['ludeno_token', 'ludeno_rol']
                );
            }
        }
    }

    // CERRAR SESION

    public function salir(Request $request)
    {
        $ok = true;

        if ($request->session()->has('ludeno_token')) {

            try {

                $r = $this->api->enviar(
                    'POST',
                    ApiService::sesionSuperadmin() ? '/superadmin/logout' : '/logout'
                );

                $ok = $r->successful()
                    || $r->status() === 401;

            } catch (\Throwable $e) {

                $ok = false;

            }
        }

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'status',
                $ok
                    ? 'Sesion cerrada.'
                    : 'Sesion local cerrada. No se pudo confirmar el cierre remoto.'
            );
    }

    // CONSULTAR API

    private function pedir(
        string $metodo,
        string $ruta,
        array $datos = []
    ): array {

        try {

            $r = $this->api->enviar(
                $metodo,
                $ruta,
                $datos
            );

        } catch (ConnectionException $e) {

            abort(
                503,
                'No se pudo conectar con Hostinger.'
            );
        }

        if ($r->status() === 401) {

            session()->invalidate();

            session()->regenerateToken();

            throw new HttpResponseException(
                redirect()
                    ->route('login')
                    ->with(
                        'status',
                        'Inicia sesion nuevamente.'
                    )
            );
        }

        if ($r->status() === 422) {

            $errores = $r->json('errors');

            throw ValidationException::withMessages(
                is_array($errores) && $errores
                    ? $errores
                    : [
                        'datos' =>
                            'Los datos enviados no son validos.',
                    ]
            );
        }

        if (in_array($r->status(), [403, 404, 429], true)) {

            abort($r->status());

        }

        $json = $r->json();

        abort_unless(
            $r->successful() && is_array($json),
            503,
            'Respuesta no disponible de la API.'
        );

        return $json;
    }

    // MOSTRAR PERFIL PERSONAL

    public function perfil()
    {
        return view('roles.perfil');
    }

    // ACTUALIZAR PERFIL PERSONAL

    public function guardarPerfil(Request $request)
    {
        $datos = $request->only([
            'name',
            'current_password',
            'password',
            'password_confirmation',
        ]);

        $r = $this->pedir(
            'PUT',
            '/perfil',
            $datos
        );

        if (($r['requiere_login'] ?? false) === true) {

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'status',
                    'Contrasena actualizada. Inicia sesion nuevamente.'
                );
        }

        abort_unless(
            ($r['success'] ?? false) === true,
            503,
            'No se confirmo la actualizacion.'
        );

        return back()->with(
            'success',
            'Perfil actualizado correctamente.'
        );
    }

    // MOSTRAR USUARIOS

    public function usuarios()
    {
        abort_unless(
            auth()->user()?->rol === 'administrador',
            403
        );

        $r = $this->pedir(
            'GET',
            '/usuarios'
        );

        abort_unless(
            is_array($r['usuarios'] ?? null),
            503
        );

        return view('roles.usuarios', [
            'usuarios' => $r['usuarios'],
        ]);
    }

    // CREAR O ACTUALIZAR USUARIO

    public function guardarUsuario(
        Request $request,
        ?int $id = null
    ) {

        abort_unless(
            auth()->user()?->rol === 'administrador',
            403
        );

        $datos = $request->only([
            'name',
            'email',
            'rol',
            'activo',
            'password',
            'password_confirmation',
        ]);

        $r = $this->pedir(

            $id === null ? 'POST' : 'PUT',

            $id === null
                ? '/usuarios'
                : '/usuarios/' . $id,

            $datos
        );

        abort_unless(
            ($r['success'] ?? false) === true,
            503,
            'No se confirmo el guardado.'
        );

        return redirect()
            ->route('roles.usuarios')
            ->with(
                'success',
                'Usuario guardado correctamente.'
            );
    }

    // LISTA DE COTIZACIONES DEL CLIENTE

    public function cotizaciones()
    {
        $r = $this->pedir(
            'GET',
            '/portal/cotizaciones'
        );

        abort_unless(
            is_array($r['cotizaciones'] ?? null),
            503
        );

        return view('roles.portal', [
            'modo' => 'lista',
            'cotizaciones' => $r['cotizaciones'],
        ]);
    }

    // CONSULTAR DATOS DE UNA COTIZACION

    private function datosCotizacion(int $id): array
    {
        $r = $this->pedir(
            'GET',
            '/portal/cotizaciones/' . $id
        );

        $datos = $r['datos_cotizaciones'] ?? null;

        abort_unless(
            is_array($datos)
            && is_array($datos['ventanas'] ?? null),
            503
        );

        return $datos;
    }

    // MOSTRAR DETALLE DE COTIZACION

    public function detalle(int $id)
    {
        return view('roles.portal', [
            'modo' => 'detalle',
            'datos' => $this->datosCotizacion($id),
        ]);
    }

    // GENERAR PDF COMERCIAL

    public function pdf(int $id)
    {
        $datos = $this->datosCotizacion($id);

        $ventanas = $datos['ventanas'];

        $fecha = Carbon::parse($datos['created_at'])
            ->locale('es')
            ->isoFormat(
                '[El Alto,] D [de] MMMM [de] YYYY'
            );

        return Pdf::loadView(
            'pdf.cotizacion_cliente',
            compact(
                'datos',
                'ventanas',
                'fecha'
            )
        )->stream(
            'cotizacion_cliente_' . $id . '.pdf'
        );
    }
}