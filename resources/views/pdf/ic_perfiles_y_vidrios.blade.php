<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $titulo ?? 'Informe de Corte' }}</title>
    <style>
        /* ===================== VARIABLES ===================== */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--texto);
            background: white;
            margin: 0;
            padding: 0;
        }

        /* ===================== HOJA / CONTENEDOR ===================== */
        .hoja {
            width: 100%;
            background: #ffffff;
            margin: 0 auto;
            padding: 10px 14px 20px 14px;
        }

        h1 {
            text-align: center;
            font-size: 15px;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0 0 14px 0;
            letter-spacing: .5px;
        }

        /* ===================== FRANJA DE DATOS DEL CLIENTE ===================== */
        .datos-cliente {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 11px;
        }

        .datos-cliente td {
            border: 1px solid #4a6fa5;
            padding: 4px 6px;
            vertical-align: middle;
        }

        .datos-cliente .etiqueta {
            background: #a9c4e8;
            font-weight: bold;
            white-space: nowrap;
            width: 1%;
        }

        .datos-cliente .valor {
            background: #ffffff;
        }

        .datos-cliente .valor.corta {
            width: 120px;
        }

        /* ===================== TABLA PRINCIPAL - PERFILES ===================== */
        .tabla-principal {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            text-align: center;
        }

        .tabla-principal th,
        .tabla-principal td {
            border: 1px solid #4a6fa5;
            padding: 5px 4px;
        }

        .tabla-principal thead .titulo-grupo {
            background: #a9c4e8;
            font-size: 13px;
            font-weight: bold;
            padding: 6px;
        }

        .tabla-principal thead tr:nth-child(2) th {
            background: #a9c4e8;
            font-weight: bold;
            line-height: 1.2;
        }

        .tabla-principal thead .sub {
            font-weight: normal;
        }

        .tabla-principal tbody td {
            height: 22px;
            background: #ffffff;
        }

        .col-n {
            width: 26px;
            font-weight: bold;
        }


        /* ===================== TABLA DE VIDRIOS ===================== */
        .tabla-vidrios {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            text-align: center;
            margin-top: 10px;
        }

        .tabla-vidrios th,
        .tabla-vidrios td {
            border: 1px solid #4a6fa5;
            padding: 6px 4px;
        }

        .tabla-vidrios thead th {
            background: #a9c4e8;
            font-weight: bold;
        }

        .tabla-vidrios tbody td {
            height: 24px;
            background: #ffffff;
        }

        /* ===================== IMPRESION ===================== */
        /* @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .hoja {
                width: 100%;
                padding: 10px 20px;
            }

            .separador {
                page-break-after: always;
                height: 0;
                margin: 0;
                background: none;
            }
        } */
    </style>
</head>

<body>

    @php
        // Cliente: se omiten los apellidos vacíos o con "-"
        $nombreCliente = \Illuminate\Support\Str::upper(
            collect([
                $datos['clientes']['nombre'] ?? '',
                $datos['clientes']['apellido_paterno'] ?? '',
                $datos['clientes']['apellido_materno'] ?? '',
            ])->map(fn ($v) => trim((string) $v))
              ->filter(fn ($v) => $v !== '' && $v !== '-')
              ->implode(' ')
        );

        // Alto y ancho del proyecto: siempre con 2 decimales (2 -> 2.00)
        $dos = fn ($v) => number_format((float) $v, 2, '.', '');

        // Medidas de corte: máximo 2 decimales, sin ceros sobrantes (76.833333 -> 76.83, 150.00 -> 150)
        $med = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

        // Texto como "134.8cm x 78.133333cm": redondea cada número largo a 2 decimales
        $redondear = fn ($t) => preg_replace_callback(
            '/\d+\.\d{3,}/',
            fn ($m) => number_format((float) $m[0], 2, '.', ''),
            (string) $t
        );
    @endphp

    @if(($parte ?? 'todo') !== 'vidrios')
    <!-- ===================== INFORME DE CORTE DE PERFILES ===================== -->
    <div class="hoja">
        <h1>INFORME DE CORTE DE PERFILES</h1>

        <table class="datos-cliente">
            <tr>
                <td class="etiqueta">CLIENTE:</td>
                <td class="valor" colspan="1">
                    {{ $nombreCliente ?: '-' }}
                </td>
                <td class="etiqueta">PROYECTO:</td>
                <td class="valor">VENTANAS CORREDIZAS</td>
                <td class="etiqueta">FECHA:</td>
                <td class="valor corta">{{ $fecha }}</td>
            </tr>
        </table>

        <table class="tabla-principal">
            <thead>
                <tr>
                    <th colspan="3" class="titulo-grupo">DESCRIPCION</th>
                    <th colspan="10" class="titulo-grupo">MEDIDA DE CORTE DE PERFILES</th>
                </tr>
                <tr>
                    <th rowspan="2" class="col-n">N&deg;</th>
                    <th colspan="2">MEDIDAS DEL PROYECTO</th>
                    <th rowspan="2">CANTIDAD<br>DE HOJAS</th>
                    <th rowspan="2">CANT. DE<br>VENTANAS</th>
                    <th rowspan="2">RIEL<br>SUPERIOR</th>
                    <th rowspan="2">RIEL<br>INFERIOR</th>
                    <th rowspan="2">JAMBA</th>
                    <th rowspan="2">PARANTE</th>
                    <th rowspan="2">GANCHO</th>
                    <th rowspan="2">ZOCALO</th>
                    <th rowspan="2">UNION<br>DE HOJA</th>
                    <th rowspan="2">LINEA</th>
                </tr>
                <tr>
                    <th style="background: #a9c4e8;">ALTO</th>
                    <th style="background: #a9c4e8;">ANCHO</th>
                </tr>
            </thead>
            @for($i = 0; $i < count($ventanas); $i++)
                <tbody>
                @php $cv = max(1, (int) round((float) ($ventanas[$i]['computos_metricos_cm']['cabecera']['cantidad'] ?? ($ventanas[$i]['informe_de_presupuesto']['cantidad'] ?? 1)))); @endphp
                <tr>
                    <td class="col-n">{{ $i + 1 }}</td>
                    <td>
                        {{ $dos($ventanas[$i]['informe_de_presupuesto']['dimension_de_la_ventana']['alto']) }}
                    </td>
                    <td>
                        {{ $dos($ventanas[$i]['informe_de_presupuesto']['dimension_de_la_ventana']['ancho']) }}
                    </td>
                    <td>
                        {{ $ventanas[$i]['informe_de_presupuesto']['nro_de_hojas'] }}
                    </td>
                    <td>{{ $cv }}</td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['rs_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['rs_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['ri_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['ri_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['ja_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['ja_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['pa_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['pa_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['ga_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['ga_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['zo_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['zo_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $med($ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['longitud_descuento']['uh_md_longitud']) }}
                        =
                        {{ $ventanas[$i]['computos_metricos_cm']['cuerpo_computos_metricos']['cant_calculada']['uh_cc_cantidad'] * $cv }}
                    </td>
                    <td>
                        {{ $ventanas[$i]['computos_metricos_cm']['cabecera']['linea'] }}
                    </td>
                </tr>
                </tbody>
                @endfor
        </table>
    </div>
    @endif


    @if(($parte ?? 'todo') !== 'perfiles')
    <!-- ===================== INFORME DE CORTE DE VIDRIOS ===================== -->
    <div class="hoja">
        <h1>INFORME DE CORTE DE VIDRIOS</h1>

        <table class="datos-cliente">
            <tr>
                <td class="etiqueta">CLIENTE:</td>
                <td class="valor">
                    {{ $nombreCliente ?: '-' }}
                </td>
                <td class="etiqueta">PROYECTO:</td>
                <td class="valor">VENTANAS<br>CORREDIZAS</td>
                <td class="etiqueta">FECHA:</td>
                <td class="valor corta">{{ $fecha }}</td>
            </tr>
        </table>

        <table class="tabla-vidrios">
            <thead>
                <tr>
                    <th rowspan="2" class="col-n">N&deg;</th>
                    <th colspan="2">MEDIDA DEL PROYECTO</th>
                    <th rowspan="2">CANTIDAD DE HOJAS</th>
                    <th rowspan="2">CANT. DE VENTANAS</th>
                    <th rowspan="2">MEDIDA DE CORTE DE VIDRIOS</th>
                    <th rowspan="2">VIDRIO</th>
                </tr>
                <tr>
                    <th>ALTO</th>
                    <th>ANCHO</th>
                </tr>
            </thead>
            @for($i = 0; $i < count($ventanas); $i++)
                <tbody>
                @php $cv = max(1, (int) round((float) ($ventanas[$i]['computos_metricos_cm']['cabecera']['cantidad'] ?? ($ventanas[$i]['informe_de_presupuesto']['cantidad'] ?? 1)))); @endphp
                <tr>
                    <td class="col-n">{{ $i + 1 }}</td>
                    <td>
                        {{ $dos($ventanas[$i]['informe_de_presupuesto']['dimension_de_la_ventana']['alto']) }}
                    </td>
                    <td>
                        {{ $dos($ventanas[$i]['informe_de_presupuesto']['dimension_de_la_ventana']['ancho']) }}
                    </td>
                    <td>
                        {{ $ventanas[$i]['informe_de_presupuesto']['nro_de_hojas'] }}
                    </td>
                    <td>{{ $cv }}</td>
                    <td>
                        {{ $redondear($ventanas[$i]['computos_metricos_cm']['cuerpo_perfiles']['vidrio_medidas']) }}
                        =
                        {{ (int) $ventanas[$i]['informe_de_presupuesto']['nro_de_hojas'] * $cv }} PIEZAS
                    </td>
                    <td>
                        {{ $ventanas[$i]['computos_metricos_cm']['cabecera']['tipo_de_vidrio'] }}
                    </td>
                </tr>
                </tbody>
                @endfor
        </table>
    </div>
    @endif

</body>

</html>