<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SuperadministradorTest extends TestCase
{
    private const SUPER = 'https://superadmin.test.invalid/api/v1';

    private const NORMAL = 'https://normal.test.invalid/api/v1';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
            'session.driver' => 'array',
            'cache.default' => 'array',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',

            'ludeno.api_url' => self::NORMAL,
            'ludeno.api_key' => 'clave-normal-ficticia',

            'ludeno.superadmin_habilitado' => true,
            'ludeno.superadmin_api_url' => self::SUPER,
            'ludeno.superadmin_api_key' => 'clave-super-ficticia',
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

    public function test_acceso_panel_pagos_y_cierre_superadministrador(): void
    {
        $token = str_repeat('a', 64);

        Http::fake([

            self::SUPER.'/superadmin/login' =>
                Http::response(['token' => $token]),

            self::SUPER.'/superadmin/me' =>
                Http::response($this->usuario('superadministrador')),

            self::SUPER.'/superadmin/suscripciones*' =>
                Http::response([
                    'empresas' => [
                        'data' => [[
                            'empresa_id' => 1,
                            'nombre' => 'EMPRESA DEMO',
                            'activo' => false,
                            'estado' => 'deshabilitada',
                            'vencimiento_utc' => '2028-01-01 00:00:00',
                        ]],
                        'total' => 1,
                        'current_page' => 1,
                        'last_page' => 1,
                    ],
                ]),

            self::SUPER.'/superadmin/empresas/1/pagos*' =>
                Http::response([
                    'historial' => [
                        'data' => [[
                            'periodo' => 'mensual',
                            'importe' => '150.00',
                            'moneda' => 'BOB',
                            'medio' => 'qr',
                            'referencia' => 'DEMO-001',
                            'vencimiento_utc' => '2027-01-01 00:00:00',
                        ]],
                        'total' => 1,
                        'current_page' => 1,
                        'last_page' => 1,
                    ],
                ]),

            self::SUPER.'/superadmin/logout' =>
                Http::response(['success' => true]),

        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('value="superadministrador"', false);

        $this->post('/login', [
            'rol' => 'superadministrador',
            'email' => 'prueba@example.com',
            'password' => 'Contrasena-ficticia',
        ])
            ->assertRedirect(route('inicio'))
            ->assertSessionHas('ludeno_rol', 'superadministrador');

        $this->assertSame(
            $token,
            Crypt::decryptString(session('ludeno_token'))
        );

        $this->get('/inicio')
            ->assertRedirect(route('superadmin.panel'));

        $this->get('/superadministrador')
            ->assertOk()
            ->assertSee('EMPRESA DEMO');

        $this->get('/superadministrador/empresas/1/pagos')
            ->assertOk()
            ->assertSee('DEMO-001');

        $this->get('/dashboard')
            ->assertForbidden();

        $this->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionMissing('ludeno_token');

        Http::assertSent(
            fn ($r) =>
                $r->url() === self::SUPER.'/superadmin/logout'
                && $r->hasHeader('Authorization', 'Bearer '.$token)
        );

        foreach (Http::recorded() as [$r]) {

            $this->assertStringStartsWith(
                self::SUPER.'/',
                $r->url()
            );

            $this->assertTrue(
                $r->hasHeader(
                    'X-API-KEY',
                    'clave-super-ficticia'
                )
            );

        }
    }

    public function test_administrador_no_entra_al_panel_superadministrador(): void
    {
        Http::fake([
            self::NORMAL.'/login' =>
                Http::response(['token' => str_repeat('b', 64)]),

            self::NORMAL.'/me' =>
                Http::response($this->usuario('administrador')),
        ]);

        $this->post('/login', [
            'rol' => 'administrador',
            'email' => 'prueba@example.com',
            'password' => 'Contrasena-ficticia',
        ])->assertRedirect(route('inicio'));

        $this->get('/superadministrador')
            ->assertForbidden();

        Http::assertNotSent(
            fn ($r) => str_starts_with(
                $r->url(),
                self::SUPER
            )
        );
    }

    public function test_cliente_no_entra_a_modulos_administrativos(): void
    {
        Http::fake([
            self::NORMAL.'/login' =>
                Http::response(['token' => str_repeat('c', 64)]),

            self::NORMAL.'/me' =>
                Http::response($this->usuario('cliente')),
        ]);

        $this->post('/login', [
            'rol' => 'cliente',
            'email' => 'prueba@example.com',
            'password' => 'Contrasena-ficticia',
        ])->assertRedirect(route('inicio'));

        $this->get('/dashboard')
            ->assertForbidden();

        $this->get('/superadministrador')
            ->assertForbidden();
    }

    public function test_rol_incorrecto_no_conserva_token(): void
    {
        Http::fake([
            self::SUPER.'/superadmin/login' =>
                Http::response(['token' => str_repeat('d', 64)]),

            self::SUPER.'/superadmin/me' =>
                Http::response($this->usuario('administrador')),

            self::SUPER.'/superadmin/logout' =>
                Http::response(['success' => true]),
        ]);

        $this->from('/login')->post('/login', [
            'rol' => 'superadministrador',
            'email' => 'prueba@example.com',
            'password' => 'Contrasena-ficticia',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('rol')
            ->assertSessionMissing('ludeno_token')
            ->assertSessionMissing('ludeno_rol');
    }

    public function test_desactivado_no_envia_solicitud(): void
    {
        config([
            'ludeno.superadmin_habilitado' => false
        ]);

        Http::fake();

        $this->from('/login')->post('/login', [
            'rol' => 'superadministrador',
            'email' => 'prueba@example.com',
            'password' => 'Contrasena-ficticia',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('rol');

        Http::assertNothingSent();
    }
}