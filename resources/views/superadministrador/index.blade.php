<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>LUDENO | Superadministrador</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5fb;
            color: #17346b;
            font: 16px/1.5 Arial, sans-serif;
        }

        .layout {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            min-height: 100vh;
        }

        aside {
            background: #102f65;
            color: white;
            padding: 24px 18px;
        }

        aside h2 {
            margin: 0 0 8px;
        }

        aside a,
        aside button {
            display: block;
            width: 100%;
            text-align: left;
            margin-top: 14px;
            background: #1d4e95;
            color: white;
            padding: 14px;
            border: 0;
            border-radius: 8px;
            text-decoration: none;
            font: inherit;
            cursor: pointer;
        }

        main {
            padding: 28px;
            min-width: 0;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 28px;
        }

        .card {
            background: white;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            margin: 22px 0;
            padding: 20px;
        }

        .tabla {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            text-align: left;
            padding: 13px;
            border-bottom: 1px solid #dbeafe;
        }

        th {
            background: #17418b;
            color: white;
            white-space: nowrap;
        }

        .btn {
            display: inline-block;
            background: #2563bd;
            color: white;
            padding: 9px 13px;
            border-radius: 7px;
            text-decoration: none;
            white-space: nowrap;
        }

        .estado {
            font-weight: bold;
        }

        .vigente {
            color: #166534;
        }

        .aviso {
            color: #9a3412;
        }

        .paginas {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-top: 18px;
        }

        .sa-titulo {
            font-weight: 700;
            font-size: 20px;
            cursor: pointer;
            color: #17418b;
        }

        .sa-grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(min(220px, 100%), 1fr));
            gap: 16px;
        }

        .sa-formulario label,
        .sa-acciones label {
            display: block;
            font-weight: 600;
        }

        .sa-formulario input,
        .sa-acciones input,
        .sa-acciones select,
        .sa-acciones textarea {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 9px;
            margin: 6px 0 12px;
            border: 1px solid #b8c8df;
            border-radius: 7px;
            font: inherit;
        }

        .sa-btn {
            display: inline-block;
            border: 0;
            border-radius: 7px;
            padding: 10px 14px;
            color: white;
            background: #2563bd;
            font: inherit;
            cursor: pointer;
        }

        .sa-verde {
            background: #166534;
        }

        .sa-rojo {
            background: #b91c1c;
        }

        .sa-acciones {
            display: grid;
            gap: 10px;
            margin-top: 10px;
        }

        .sa-renovar form {
            min-width: 210px;
            padding: 12px;
            margin-top: 8px;
            background: #eff6ff;
            border-radius: 8px;
        }

        .sa-ayuda {
            color: #475569;
            font-size: 14px;
        }

        .sa-alerta {
            padding: 14px;
            border-radius: 8px;
            margin: 16px 0;
            background: #dcfce7;
            color: #166534;
        }

        .sa-error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media(max-width: 760px) {

            .layout {
                grid-template-columns: 1fr;
            }

            main {
                padding: 14px;
            }

            .card {
                padding: 12px;
            }

        }

    </style>

</head>

<body>

<div class="layout">

    <aside>

        <h2>LUDENO</h2>

        <div>Superadministrador</div>

        <a href="{{ route('superadmin.panel') }}">
            Empresas y suscripciones
        </a>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button type="submit">
                Cerrar sesion
            </button>

        </form>

    </aside>

    <main>

        <h1>
            {{ $modo === 'empresas'
                ? 'Empresas y suscripciones'
                : 'Historial de pagos' }}
        </h1>

        <p>
            {{ auth()->user()->name }} | Entorno de pruebas
        </p>

        @php

            $pagina = max(
                1,
                (int) ($listado['current_page'] ?? 1)
            );

            $ultima = max(
                1,
                (int) ($listado['last_page'] ?? 1)
            );

            $ruta = $modo === 'empresas'
                ? 'superadmin.panel'
                : 'superadmin.pagos';

            $parametros = $modo === 'empresas'
                ? []
                : ['id' => $empresaId];

            $estados = [
                'interna' => 'Interna',
                'vigente' => 'Vigente',
                'vencida' => 'Vencida',
                'deshabilitada' => 'Deshabilitada',
                'sin_suscripcion' => 'Sin suscripcion',
            ];

        @endphp

        @if(session('success'))

            <div class="sa-alerta" role="status">

                {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="sa-alerta sa-error" role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        @if($modo === 'empresas')

            @include('superadministrador.alta')

        @endif

        @if($modo === 'pagos')

            <a class="btn"
               href="{{ route('superadmin.panel') }}">

                Volver a empresas

            </a>

            <p>Empresa N. {{ $empresaId }}</p>

        @endif

        <div class="card">

            <h2>
                {{ $modo === 'empresas'
                    ? 'Empresas registradas'
                    : 'Pagos registrados' }}:

                {{ $listado['total'] ?? count($listado['data']) }}
            </h2>

            <div class="tabla">

                <table>

                    @if($modo === 'empresas')

                        <thead>

                            <tr>
                                <th>Empresa</th>
                                <th>Acceso</th>
                                <th>Suscripcion</th>
                                <th>Vencimiento (UTC)</th>
                                <th>Acciones</th>
                            </tr>

                        </thead>

                        <tbody>

                        @forelse($listado['data'] as $e)

                            <tr>

                                <td>{{ $e['nombre'] }}</td>

                                <td>
                                    {{ $e['activo']
                                        ? 'Habilitada'
                                        : 'Deshabilitada' }}
                                </td>

                                <td class="estado {{ ($e['estado'] ?? '') === 'vigente' ? 'vigente' : 'aviso' }}">

                                    {{ $estados[$e['estado'] ?? '']
                                        ?? 'Sin informacion' }}

                                </td>

                                <td>
                                    {{ $e['vencimiento_utc'] ?? '-' }}
                                </td>

                                <td>

                                    @php

                                        $idFila = filter_var(
                                            $e['empresa_id'] ?? $e['id'] ?? null,
                                            FILTER_VALIDATE_INT,
                                            [
                                                'options' => [
                                                    'min_range' => 1,
                                                ],
                                            ]
                                        );

                                    @endphp

                                    @if($idFila !== false)

                                        <a class="btn"
                                           href="{{ route('superadmin.pagos', ['id' => $idFila]) }}">

                                            Ver pagos

                                        </a>

                                        @include(
                                            'superadministrador.acciones',
                                            [
                                                'empresa' => $e,
                                                'id' => $idFila,
                                            ]
                                        )

                                    @else

                                        Identificador no disponible

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5">
                                    No hay empresas registradas.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    @else

                        <thead>

                            <tr>
                                <th>Periodo</th>
                                <th>Importe</th>
                                <th>Medio</th>
                                <th>Referencia</th>
                                <th>Vencimiento (UTC)</th>
                            </tr>

                        </thead>

                        <tbody>

                        @forelse($listado['data'] as $p)

                            <tr>

                                <td>
                                    {{ ucfirst($p['periodo'] ?? '-') }}
                                </td>

                                <td>

                                    {{ isset($p['importe'])
                                        ? number_format((float) $p['importe'], 2, ',', '.') . ' ' . ($p['moneda'] ?? 'BOB')
                                        : '-' }}

                                </td>

                                <td>{{ $p['medio'] ?? '-' }}</td>

                                <td>{{ $p['referencia'] ?? '-' }}</td>

                                <td>
                                    {{ $p['vencimiento_utc'] ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">
                                    No hay pagos registrados.
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    @endif

                </table>

            </div>

            <div class="paginas">

                @if($pagina > 1)

                    <a class="btn"
                       href="{{ route($ruta, $parametros + ['page' => $pagina - 1]) }}">

                        Anterior

                    </a>

                @endif

                Pagina {{ $pagina }} de {{ $ultima }}

                @if($pagina < $ultima)

                    <a class="btn"
                       href="{{ route($ruta, $parametros + ['page' => $pagina + 1]) }}">

                        Siguiente

                    </a>

                @endif

            </div>

        </div>

    </main>

</div>

</body>

</html>