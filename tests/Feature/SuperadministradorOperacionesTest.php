<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SuperadministradorOperacionesTest extends TestCase
{
    private const SUPER =
        'https://superadmin.test.invalid/api/v1';

    private const NORMAL =
        'https://normal.test.invalid/api/v1';

    protected function setUp(): void
    {
        parent::setUp();

        config([

            'app.key' =>
                'base64:'.base64_encode(random_bytes(32)),

            'session.driver' => 'array',

            'cache.default' => 'array',

            'database.default' => 'sqlite',

            'database.connections.sqlite.database' =>
                ':memory:',

            'ludeno.api_url' => self::NORMAL,

            'ludeno.api_key' => 'clave-normal-ficticia',

            'ludeno.superadmin_habilitado' => true,

            'ludeno.superadmin_api_url' => self::SUPER,

            'ludeno.superadmin_api_key' =>
                'clave-super-ficticia',

        ]);

        Http::preventStrayRequests();
    }

    private function usuario(string $rol): array
    {
        return [
            'usuario' => [
                'id' => 1,
                'name' => 'Usuario de prueba',
                'email' => 'prueba@example.com',
                'rol' => $rol,
                'activo' => true,
            ],
        ];
    }

    private function sesion(
        string $rol = 'superadministrador'
    ): void {

        $this->withSession([
            'ludeno_rol' => $rol,
            'ludeno_token' => Crypt::encryptString(
                str_repeat('a', 64)
            ),
        ]);

    }

    // REGISTRAR EMPRESA

    public function test_registrar_empresa(): void
    {
        $this->sesion();

        Http::fake([

            self::SUPER.'/superadmin/me' =>
                Http::response(
                    $this->usuario('superadministrador')
                ),

            self::SUPER.'/superadmin/empresas' =>
                Http::response([
                    'success' => true,
                    'empresa' => ['id' => 1],
                ], 201),

        ]);

        $this->post('/superadministrador/empresas', [

            'nombre' => 'EMPRESA DEMO',

            'slug' => 'empresa-demo',

            'admin_nombre' => 'Administrador DEMO',

            'admin_email' => 'demo@example.com',

            'password' => 'ClaveFicticia2026!',

            'password_confirmation' =>
                'ClaveFicticia2026!',

        ])
            ->assertRedirect(route('superadmin.panel'))
            ->assertSessionHas('success');

        Http::assertSent(
            fn ($r) =>
                $r->url() === self::SUPER.'/superadmin/empresas'
                && $r->method() === 'POST'
                && $r['slug'] === 'empresa-demo'
                && $r['admin_email'] === 'demo@example.com'
                && $r->hasHeader(
                    'X-API-KEY',
                    'clave-super-ficticia'
                )
                && $r->hasHeader(
                    'Authorization',
                    'Bearer '.str_repeat('a', 64)
                )
        );

        Http::assertSentCount(2);
    }

    // RENOVACIONES MENSUALES Y ANUALES

    public function test_registrar_pagos_y_renovaciones(): void
    {
        $this->sesion();

        Http::fake([

            self::SUPER.'/superadmin/me' =>
                Http::response(
                    $this->usuario('superadministrador')
                ),

            self::SUPER.'/superadmin/empresas/1/renovar' =>
                Http::response([
                    'success' => true,
                ], 201),

        ]);

        foreach ([
            ['mensual', '150.00', 'DEMO-MENSUAL'],
            ['anual', '1500.00', 'DEMO-ANUAL'],
        ] as [$periodo, $importe, $referencia]) {

            $this->post(
                '/superadministrador/empresas/1/renovar',
                [
                    'periodo' => $periodo,
                    'importe' => $importe,
                    'medio' => 'qr',
                    'referencia' => $referencia,
                ]
            )
                ->assertRedirect(route('superadmin.panel'))
                ->assertSessionHas('success');

            Http::assertSent(
                fn ($r) =>
                    $r->url() === self::SUPER
                        .'/superadmin/empresas/1/renovar'
                    && $r->method() === 'POST'
                    && $r['periodo'] === $periodo
                    && $r['importe'] === $importe
                    && $r['referencia'] === $referencia
            );

        }

        Http::assertSentCount(4);
    }

    // HABILITACION Y SUSPENSION

    public function test_habilitar_y_suspender_empresa(): void
    {
        $this->sesion();

        Http::fake([

            self::SUPER.'/superadmin/me' =>
                Http::response(
                    $this->usuario('superadministrador')
                ),

            self::SUPER.'/superadmin/empresas/1/estado' =>
                Http::response([
                    'success' => true,
                ]),

        ]);

        foreach (['1', '0'] as $activo) {

            $this->patch(
                '/superadministrador/empresas/1/estado',
                ['activo' => $activo]
            )
                ->assertRedirect(route('superadmin.panel'))
                ->assertSessionHas('success');

            Http::assertSent(
                fn ($r) =>
                    $r->url() === self::SUPER
                        .'/superadmin/empresas/1/estado'
                    && $r->method() === 'PATCH'
                    && $r['activo'] === ($activo === '1')
            );

        }

        Http::assertSentCount(4);
    }

    // PAGO DUPLICADO

    public function test_rechazar_pago_duplicado(): void
    {
        $this->sesion();

        Http::fake([

            self::SUPER.'/superadmin/me' =>
                Http::response(
                    $this->usuario('superadministrador')
                ),

            self::SUPER.'/superadmin/empresas/1/renovar' =>
                Http::response([
                    'success' => false,
                ], 409),

        ]);

        $this->post(
            '/superadministrador/empresas/1/renovar',
            [
                'periodo' => 'mensual',
                'importe' => '150.00',
                'medio' => 'qr',
                'referencia' => 'DEMO-DUPLICADO',
            ]
        )
            ->assertRedirect(route('superadmin.panel'))
            ->assertSessionHasErrors('operacion')
            ->assertSessionMissing('success');

        Http::assertSentCount(2);
    }

    // IMPORTE INVALIDO

    public function test_rechazar_pago_invalido(): void
    {
        $this->sesion();

        Http::fake([

            self::SUPER.'/superadmin/me' =>
                Http::response(
                    $this->usuario('superadministrador')
                ),

        ]);

        $this->from('/superadministrador')->post(
            '/superadministrador/empresas/1/renovar',
            [
                'periodo' => 'mensual',
                'importe' => '0',
                'medio' => 'qr',
                'referencia' => 'DEMO-INVALIDO',
            ]
        )
            ->assertRedirect('/superadministrador')
            ->assertSessionHasErrors('importe');

        Http::assertSentCount(1);
    }

    // PROTECCION CONTRA OTROS ROLES

    public function test_otros_roles_no_pueden_modificar_empresas(): void
    {
        Http::fake([

            self::NORMAL.'/me' => Http::sequence()

                ->push(
                    $this->usuario('administrador')
                )

                ->push(
                    $this->usuario('cliente')
                ),

        ]);

        foreach ([
            'administrador',
            'cliente',
        ] as $rol) {

            $this->sesion($rol);

            $this->patch(
                '/superadministrador/empresas/1/estado',
                ['activo' => '0']
            )->assertForbidden();

        }

        Http::assertSentCount(2);

        Http::assertNotSent(
            fn ($r) =>
                str_starts_with(
                    $r->url(),
                    self::SUPER
                )
        );
    }

    // IMPEDIR CONEXION CON PRODUCCION

    public function test_bloquear_api_de_produccion(): void
    {
        $this->sesion();

        config([
            'ludeno.superadmin_api_url' =>
                'https://cal-ven.xn--ludeo-rta.com/api/v1',
        ]);

        Http::fake();

        $this->get('/superadministrador')
            ->assertStatus(503);

        Http::assertNothingSent();
    }
}