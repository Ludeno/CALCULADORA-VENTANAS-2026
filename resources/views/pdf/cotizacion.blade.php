@php
    $config = \App\Models\ConfiguracionSistema::actual();

    $datos = $datos ?? [];
    $ventanas = $ventanas ?? ($datos['ventanas'] ?? []);
    $fecha = $fecha ?? '';

    // N.° de cotización (0008)
    $numero = $datos['id_cotizacion'] ?? ($datos['id'] ?? request()->route('cotizacion') ?? 0);
    $numero = str_pad((string) (is_scalar($numero) ? $numero : 0), 4, '0', STR_PAD_LEFT);

    // Empresa
    $empresa = \Illuminate\Support\Str::upper(
        $config->nombre_empresa ?: ($config->nombre_sistema ?: 'Carpintería en aluminio')
    );
    $logo = (is_string($config->logo) && str_starts_with($config->logo, 'data:image/')) ? $config->logo : null;

    // Cliente: se omiten apellidos vacíos o con "-"
    $cl = $datos['clientes'] ?? [];
    $nombreCliente = collect([$cl['nombre'] ?? '', $cl['apellido_paterno'] ?? '', $cl['apellido_materno'] ?? ''])
        ->map(fn ($v) => trim((string) $v))
        ->filter(fn ($v) => $v !== '' && $v !== '-')
        ->implode(' ');

    $n2 = fn ($v) => number_format((float) $v, 2, '.', ',');

    $totalUnidades = collect($ventanas)->sum(fn ($v) => (float) ($v['informe_de_presupuesto']['cantidad'] ?? 0));
    $totalBs = $datos['total_bs'] ?? collect($ventanas)->sum(fn ($v) => (float) ($v['informe_de_presupuesto']['precio_unitario_bs'] ?? 0));
@endphp
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cotización {{ $numero }} - Uso interno</title>
    <style>
        @page { margin: 28px 34px; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #102f65;
        }

        table { border-collapse: collapse; }

        /* ---------- Encabezado ---------- */
        .cabecera { width: 100%; }
        .cabecera td { vertical-align: top; }

        .empresa {
            font-size: 22px;
            font-weight: bold;
            color: #102f65;
            margin: 0;
        }

        .subtitulo {
            font-size: 10px;
            color: #2563bd;
            letter-spacing: 0.5px;
            margin-top: 5px;
        }

        .logo { height: 46px; margin-bottom: 6px; }

        .sello {
            border: 2px solid #1e52a5;
            color: #1e52a5;
            font-weight: bold;
            font-size: 11px;
            letter-spacing: 2px;
            padding: 6px 14px;
            text-align: center;
        }

        .numero {
            font-size: 15px;
            font-weight: bold;
            color: #102f65;
            text-align: right;
            margin-top: 10px;
        }

        .fecha {
            font-size: 9.5px;
            color: #17418b;
            text-align: right;
            margin-top: 4px;
        }

        .linea-1 { border-top: 5px solid #102f65; margin-top: 14px; }
        .linea-2 { border-top: 3px solid #468ed4; margin-top: 2px; margin-bottom: 12px; }

        /* ---------- Aviso ---------- */
        .aviso {
            background: #eaf3fc;
            border: 1px solid #468ed4;
            color: #17418b;
            font-weight: bold;
            font-size: 10px;
            padding: 7px 12px;
            margin-bottom: 14px;
        }

        /* ---------- Datos del cliente ---------- */
        .seccion {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #1e52a5;
            border-bottom: 1px solid #8ac9ed;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }

        .cliente { width: 100%; margin-bottom: 16px; }
        .cliente td { padding: 3px 0; font-size: 11px; }
        .cliente .et { color: #2563bd; font-weight: bold; width: 70px; }
        .cliente .et2 { color: #2563bd; font-weight: bold; width: 70px; padding-left: 20px; }

        /* ---------- Tabla ---------- */
        .tabla { width: 100%; margin-bottom: 16px; }

        .tabla th {
            background: #102f65;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 0.5px;
            padding: 8px 5px;
            border: 1px solid #17418b;
            text-align: center;
        }

        .tabla td {
            padding: 8px 6px;
            border: 1px solid #8ac9ed;
            text-align: center;
            font-size: 11px;
            color: #102f65;
        }

        .tabla tr.par td { background: #eaf3fc; }
        .tabla tr.impar td { background: #ffffff; }

        .tabla td.izq { text-align: left; }
        .tabla td.der { text-align: right; font-weight: bold; }

        /* ---------- Totales ---------- */
        .totales { width: 46%; }
        .totales td { padding: 8px 12px; font-size: 11px; }
        .totales .et-unidades { background: #eaf3fc; border: 1px solid #8ac9ed; font-weight: bold; color: #17418b; }
        .totales .val-unidades { background: #ffffff; border: 1px solid #8ac9ed; text-align: right; font-weight: bold; }
        .totales .et-total { background: #102f65; color: #ffffff; font-weight: bold; font-size: 12px; letter-spacing: 0.5px; }
        .totales .val-total { background: #102f65; color: #ffffff; font-weight: bold; font-size: 13px; text-align: right; }

        /* ---------- Firmas ---------- */
        .firmas { width: 100%; margin-top: 70px; }
        .firmas td { width: 33.33%; padding: 0 14px; text-align: center; }
        .firma-linea { border-top: 1px solid #468ed4; padding-top: 5px; font-size: 9.5px; color: #2563bd; }

        /* ---------- Pie ---------- */
        .pie {
            margin-top: 40px;
            border-top: 1px solid #8ac9ed;
            padding-top: 6px;
            font-size: 9px;
            color: #2563bd;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}
    <table class="cabecera">
        <tr>
            <td style="width: 62%;">
                @if ($logo)
                    <img class="logo" src="{{ $logo }}" alt="Logo"><br>
                @endif
                <p class="empresa">{{ $empresa }}</p>
                <div class="subtitulo">COTIZACIÓN DE VENTANAS CORREDIZAS · HOJA COMPLETA</div>
            </td>
            <td style="width: 38%;">
                <table align="right">
                    <tr><td class="sello">USO INTERNO</td></tr>
                </table>
                <div style="clear: both;"></div>
                <div class="numero">N.° {{ $numero }}</div>
                <div class="fecha">{{ $fecha }}</div>
            </td>
        </tr>
    </table>

    <div class="linea-1"></div>
    <div class="linea-2"></div>

    {{-- AVISO --}}
    <div class="aviso">
        Documento de control interno de la empresa. No se entrega al cliente: para el cliente use el PDF «Cliente».
    </div>

    {{-- DATOS DEL CLIENTE --}}
    <div class="seccion">DATOS DEL CLIENTE</div>
    <table class="cliente">
        <tr>
            <td class="et">Cliente:</td>
            <td>{{ $nombreCliente ?: '-' }}</td>
            <td class="et2">CI:</td>
            <td>{{ ($cl['ci'] ?? '') !== '' ? $cl['ci'] : '-' }}</td>
        </tr>
        <tr>
            <td class="et">Celular:</td>
            <td>{{ ($cl['celular'] ?? '') !== '' ? $cl['celular'] : '-' }}</td>
            <td class="et2">Dirección:</td>
            <td>{{ ($cl['direccion'] ?? '') !== '' ? $cl['direccion'] : '-' }}</td>
        </tr>
    </table>

    {{-- TABLA --}}
    <table class="tabla">
        <thead>
            <tr>
                <th style="width: 6%;">N.°</th>
                <th>ALTO (M)</th>
                <th>ANCHO (M)</th>
                <th>HOJAS</th>
                <th style="width: 24%;">VIDRIO</th>
                <th>CANT.</th>
                <th>ÁREA (M²)</th>
                <th style="width: 15%;">SUBTOTAL (BS)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ventanas as $i => $v)
                @php
                    $inf = $v['informe_de_presupuesto'] ?? [];
                    $dim = $inf['dimension_de_la_ventana'] ?? [];
                    $vidrio = $v['computos_metricos_cm']['cabecera']['tipo_de_vidrio']
                        ?? ($v['cotizacion_preliminar']['tipo_de_vidrio'] ?? '-');
                @endphp
                <tr class="{{ $i % 2 === 0 ? 'impar' : 'par' }}">
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $n2($dim['alto'] ?? 0) }}</td>
                    <td>{{ $n2($dim['ancho'] ?? 0) }}</td>
                    <td>{{ $inf['nro_de_hojas'] ?? '-' }}</td>
                    <td class="izq">{{ $vidrio }}</td>
                    <td>{{ $inf['cantidad'] ?? '-' }}</td>
                    <td>{{ $n2($inf['area_de_la_superficie_m2'] ?? 0) }}</td>
                    <td class="der">{{ $n2($inf['precio_unitario_bs'] ?? 0) }}</td>
                </tr>
            @endforeach

            @if (count($ventanas) === 0)
                <tr class="impar">
                    <td colspan="8">Esta cotización no tiene ventanas registradas.</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- TOTALES --}}
    <table class="totales" align="right">
        <tr>
            <td class="et-unidades">Total de ventanas (unidades)</td>
            <td class="val-unidades">{{ rtrim(rtrim(number_format($totalUnidades, 2, '.', ''), '0'), '.') }}</td>
        </tr>
        <tr>
            <td class="et-total">TOTAL EN BOLIVIANOS</td>
            <td class="val-total">Bs {{ $n2($totalBs) }}</td>
        </tr>
    </table>

    <div style="clear: both;"></div>

    {{-- FIRMAS --}}
    <table class="firmas">
        <tr>
            <td><div class="firma-linea">Elaborado por</div></td>
            <td><div class="firma-linea">Revisado por</div></td>
            <td><div class="firma-linea">Aprobado por</div></td>
        </tr>
    </table>

    {{-- PIE --}}
    @php
        $contacto = collect([
            $config->direccion,
            $config->celular ?: $config->telefono,
            $config->correo,
        ])->filter()->implode('  ·  ');
    @endphp
    @if ($contacto !== '')
        <div class="pie">{{ $contacto }}</div>
    @endif

</body>

</html>