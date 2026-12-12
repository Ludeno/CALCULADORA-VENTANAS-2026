<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;

class SuperadministradorController extends Controller
{
    public function __construct(
        private ApiService $api
    ) {}

    private function pedir(
        string $ruta,
        int $pagina = 1
    ): array {

        abort_unless(
            auth()->user()?->rol === 'superadministrador',
            403
        );

        try {

            $r = $this->api->enviar(
                'GET',
                $ruta,
                ['page' => $pagina]
            );

        } catch (ConnectionException $e) {

            abort(
                503,
                'No se pudo conectar con las APIs de pruebas.'
            );

        }

        if ($r->status() === 401) {

            session()->invalidate();

            session()->regenerateToken();

            abort(401, 'Inicia sesion nuevamente.');

        }

        if (in_array($r->status(), [403, 404, 429], true)) {

            abort($r->status());

        }

        $datos = $r->json();

        abort_unless(
            $r->ok() && is_array($datos),
            503
        );

        return $datos;
    }

    private function pagina(Request $request): int
    {
        return max(
            1,
            min(100000, (int) $request->query('page', 1))
        );
    }

    // REGISTRAR OPERACIONES EN LA API

    private function operar(
        string $metodo,
        string $ruta,
        array $datos,
        int $codigo,
        string $mensaje
    ) {

        abort_unless(
            auth()->user()?->rol === 'superadministrador',
            403
        );

        try {

            $r = $this->api->enviar(
                $metodo,
                $ruta,
                $datos
            );

        } catch (ConnectionException $e) {

            return redirect()
                ->route('superadmin.panel')
                ->withErrors([
                    'operacion' =>
                        'No se pudo confirmar la operacion. Revisa los registros antes de repetirla.',
                ]);

        }

        // SESION VENCIDA

        if ($r->status() === 401) {

            session()->invalidate();

            session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'status',
                    'Inicia sesion nuevamente.'
                );

        }

        // PERMISOS Y RECURSOS

        if (in_array(
            $r->status(),
            [403, 404, 429],
            true
        )) {

            abort($r->status());

        }

        // ERRORES DE VALIDACION

        if ($r->status() === 422) {

            $errores = $r->json('errors');

            return redirect()
                ->route('superadmin.panel')
                ->withErrors(
                    is_array($errores) && $errores
                        ? $errores
                        : [
                            'operacion' =>
                                'La operacion fue rechazada. Revisa los datos y el estado de la suscripcion.',
                        ]
                );

        }

        // REGISTROS DUPLICADOS

        if ($r->status() === 409) {

            return redirect()
                ->route('superadmin.panel')
                ->withErrors([
                    'operacion' =>
                        'El registro o la referencia ya existe. Verifica los datos.',
                ]);

        }

        // CONFIRMAR RESPUESTA

        abort_unless(
            $r->status() === $codigo
            && $r->json('success') === true,
            503,
            'No se pudo confirmar la operacion. Consulta los registros antes de repetirla.'
        );

        return redirect()
            ->route('superadmin.panel')
            ->with('success', $mensaje);
    }

    // REGISTRAR EMPRESA Y ADMINISTRADOR

    public function guardarEmpresa(Request $request)
    {
        $datos = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:150',
            ],

            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',
            ],

            'nit' => 'nullable|string|max:30',

            'correo' => 'nullable|email|max:255',

            'telefono' => 'nullable|string|max:30',

            'direccion' => 'nullable|string|max:255',

            'admin_nombre' => 'required|string|max:255',

            'admin_email' => 'required|email|max:255',

            'password' => [
                'required',
                'string',
                'min:16',
                'max:72',
                'confirmed',
                'regex:/\A[\x21-\x7E]+\z/',
            ],

            'password_confirmation' => [
                'required',
                'string',
            ],

        ]);

        return $this->operar(
            'POST',
            '/superadmin/empresas',
            $datos,
            201,
            'Empresa y administrador registrados correctamente. Registra un pago para habilitar el acceso.'
        );
    }

    // REGISTRAR PAGO Y RENOVAR SUSCRIPCION

    public function renovar(Request $request, int $id)
    {
        abort_if($id <= 0, 404);

        $datos = $request->validate([

            'periodo' => [
                'required',
                'in:mensual,anual',
            ],

            'importe' => [
                'required',
                'numeric',
                'min:0.01',
                'regex:/^\d{1,10}(?:\.\d{1,2})?$/D',
            ],

            'medio' => [
                'required',
                'in:qr,transferencia,efectivo,otro',
            ],

            'referencia' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9._-]+$/D',
            ],

            'observacion' => [
                'nullable',
                'string',
                'max:500',
            ],

        ]);

        $datos['importe'] = (string) $datos['importe'];

        return $this->operar(
            'POST',
            "/superadmin/empresas/$id/renovar",
            $datos,
            201,
            'Pago registrado y suscripcion renovada correctamente.'
        );
    }

    // HABILITAR O SUSPENDER EMPRESA

    public function estado(Request $request, int $id)
    {
        abort_if($id <= 0, 404);

        $request->validate([
            'activo' => 'required|boolean',
        ]);

        $activo = $request->boolean('activo');

        return $this->operar(
            'PATCH',
            "/superadmin/empresas/$id/estado",
            ['activo' => $activo],
            200,
            $activo
                ? 'Empresa habilitada correctamente.'
                : 'Empresa suspendida correctamente.'
        );
    }

    // LISTAR EMPRESAS Y SUSCRIPCIONES

    public function index(Request $request)
    {
        $r = $this->pedir(
            '/superadmin/suscripciones',
            $this->pagina($request)
        );

        $listado = $r['empresas'] ?? null;

        abort_unless(
            is_array($listado)
            && is_array($listado['data'] ?? null),
            503
        );

        return view('superadministrador.index', [
            'modo' => 'empresas',
            'listado' => $listado,
        ]);
    }

    public function pagos(Request $request, int $id)
    {
        $r = $this->pedir(
            "/superadmin/empresas/$id/pagos",
            $this->pagina($request)
        );

        $listado = $r['historial'] ?? null;

        abort_unless(
            is_array($listado)
            && is_array($listado['data'] ?? null),
            503
        );

        return view('superadministrador.index', [
            'modo' => 'pagos',
            'listado' => $listado,
            'empresaId' => $id,
        ]);
    }
}