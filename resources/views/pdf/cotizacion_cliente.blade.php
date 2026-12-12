<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cotización</title>

    @php
        /* =====================================================
           AJUSTES RÁPIDOS DEL PDF
           ===================================================== */
        // true  = muestra Subtotal + IVA (13%) + Total, como en el modelo
        // false = muestra solo el Total (el valor que ya calcula el sistema)
        $mostrarIva = false;
        $porcentajeIva = 13;

        /* =====================================================
           DATOS
           ===================================================== */
        $cliente = $datos['clientes'] ?? [];
        $lista = $datos['ventanas'] ?? ($ventanas ?? []);

        // Nombre sin los "- -" sobrantes del final
        $nombreCliente = trim(
            ($cliente['nombre'] ?? '') . ' ' .
            ($cliente['apellido_paterno'] ?? '') . ' ' .
            ($cliente['apellido_materno'] ?? '')
        );
        $nombreCliente = trim(preg_replace('/(\s+-)+\s*$/u', '', $nombreCliente)) ?: '-';

        $numeroCotizacion = str_pad((string) ($datos['id_cotizacion'] ?? ''), 4, '0', STR_PAD_LEFT);

        $fechaTexto = \Carbon\Carbon::parse($datos['created_at'] ?? now())
            ->setTimezone('America/La_Paz')
            ->locale('es')
            ->isoFormat('DD [de] MMMM [de] YYYY');

        $dinero = fn ($n) => number_format((float) $n, 2, '.', ',');

        $subtotal = (float) ($datos['total_bs'] ?? 0);
        $iva = $subtotal * $porcentajeIva / 100;
        $totalFinal = $mostrarIva ? $subtotal + $iva : $subtotal;
    @endphp

    <style>
        /* Página A4 sin márgenes laterales: el encabezado y el pie ocupan todo el ancho */
        @page {
            margin: 56mm 0 30mm 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0 15mm;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #0b2b5c;
        }

        /* ---------- ENCABEZADO (se repite en cada página) ---------- */
        .encabezado {
            position: fixed;
            top: -56mm;
            left: 0;
            right: 0;
            height: 56mm;
        }

        .franja-gris {
            position: absolute;
            top: 14mm;
            left: 0;
            right: 0;
            height: 26mm;
            background: #dfe3ea;
        }

        .bloque-logo {
            position: absolute;
            top: 0;
            left: 15mm;
            width: 45mm;
            height: 42mm;
            background: #0b2b5c;
            color: #ffffff;
            text-align: center;
        }

        .logo-ventana {
            margin: 6mm auto 0;
            border-collapse: collapse;
        }

        .logo-ventana td {
            width: 7mm;
            height: 6mm;
            border: 1.4mm solid #ffffff;
            padding: 0;
        }

        .logo-nombre {
            margin-top: 2.5mm;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: .3px;
        }

        .logo-sub {
            margin-top: 1mm;
            font-size: 7px;
            font-weight: bold;
        }

        .titulo-doc {
            position: absolute;
            top: 19mm;
            right: 15mm;
            font-size: 31px;
            font-weight: bold;
            color: #0b1a33;
            text-align: right;
        }

        .datos-doc {
            position: absolute;
            top: 43mm;
            right: 15mm;
            text-align: right;
            font-size: 11px;
            color: #0b1a33;
            line-height: 1.55;
        }

        /* ---------- PIE (se repite en cada página) ---------- */
        .pie {
            position: fixed;
            bottom: -30mm;
            left: 0;
            right: 0;
            height: 30mm;
        }

        .pie-contacto {
            position: absolute;
            top: 0;
            left: 15mm;
            right: 15mm;
            border-top: 1px solid #9aa3b2;
            padding-top: 3mm;
        }

        .pie-contacto table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            color: #0b2b5c;
        }

        .pie-contacto td {
            padding: 0 3mm;
            vertical-align: middle;
        }

        .pie-contacto td + td {
            border-left: 1px solid #9aa3b2;
        }

        .pie-barra {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 11mm;
            background: #0b2b5c;
        }

        /* ---------- TÍTULOS DE SECCIÓN ---------- */
        .seccion {
            margin: 0 0 2mm;
            font-size: 15px;
            font-weight: bold;
            color: #0b1a33;
            text-transform: uppercase;
        }

        .subrayado {
            width: 16mm;
            height: 1.2mm;
            background: #0b2b5c;
            margin-bottom: 4mm;
        }

        /* ---------- CLIENTE ---------- */
        .tabla-cliente {
            border-collapse: collapse;
            font-size: 12px;
            color: #0b1a33;
            margin-bottom: 7mm;
        }

        .tabla-cliente td {
            padding: 1.2mm 0;
        }

        .tabla-cliente td.et {
            font-weight: bold;
            width: 27mm;
        }

        /* ---------- TABLA PRINCIPAL ---------- */
        .tabla-principal {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
            color: #0b1a33;
            margin-bottom: 7mm;
        }

        .tabla-principal th,
        .tabla-principal td {
            border: 1px solid #b4bccb;
            padding: 3mm 2mm;
            text-align: center;
            vertical-align: middle;
        }

        .tabla-principal thead th {
            background: #0b2b5c;
            color: #ffffff;
            font-size: 11.5px;
            text-transform: uppercase;
            border-color: #0b2b5c;
        }

        .tabla-principal thead th.sub {
            background: #d2d8e3;
            color: #0b2b5c;
            font-size: 10.5px;
            padding: 1.8mm 2mm;
            border-color: #b4bccb;
        }

        .tabla-principal td.desc {
            text-align: left;
            padding-left: 4mm;
        }

        .tabla-principal td.dinero {
            text-align: right;
            padding-right: 4mm;
        }

        /* ---------- DETALLE TÉCNICO + TOTALES ---------- */
        .bloque-doble {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 7mm;
        }

        .bloque-doble > tbody > tr > td {
            vertical-align: top;
        }

        .lista-tecnica {
            font-size: 11px;
            color: #0b1a33;
            border-collapse: collapse;
        }

        .lista-tecnica td {
            padding: 1.2mm 0;
            vertical-align: top;
        }

        .lista-tecnica td.ck {
            width: 6mm;
            color: #0b2b5c;
            font-weight: bold;
        }

        .col-totales {
            padding-left: 6mm;
            border-left: 1px solid #b4bccb;
        }

        .tabla-totales {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            color: #0b1a33;
        }

        .tabla-totales td {
            padding: 2.2mm 2mm;
        }

        .tabla-totales td.der {
            text-align: right;
        }

        .tabla-totales tr.fila-borde td {
            border-bottom: 1px solid #b4bccb;
        }

        .caja-total {
            background: #0b2b5c;
            color: #ffffff;
            font-weight: bold;
            font-size: 15px;
            padding: 3.5mm 4mm;
            margin-top: 2mm;
        }

        .caja-total table {
            width: 100%;
            border-collapse: collapse;
            color: #ffffff;
            font-size: 15px;
        }

        .caja-total td {
            padding: 0;
            border: 0;
        }

        /* ---------- CONDICIONES ---------- */
        .tabla-condiciones {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            color: #0b1a33;
        }

        .tabla-condiciones td {
            vertical-align: top;
            padding: 0 4mm;
            width: 33.3%;
        }

        .tabla-condiciones td + td {
            border-left: 1px solid #b4bccb;
        }

        .tabla-condiciones td:first-child {
            padding-left: 0;
        }

        .tabla-condiciones .cond-titulo {
            font-size: 12.5px;
            font-weight: bold;
            color: #0b2b5c;
            margin-bottom: 1.5mm;
        }

        .tabla-condiciones p {
            margin: 0 0 1mm;
            line-height: 1.4;
        }

        .no-cortar {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <!-- ENCABEZADO -->
    <div class="encabezado">
        <div class="franja-gris"></div>

        <div class="bloque-logo">
            {{-- Si tiene el logo en imagen, reemplace el contenido de este bloque por:
                 <img src="{{ public_path('images/logo-ludeno.png') }}" style="width:38mm; margin-top:6mm;"> --}}
            <table class="logo-ventana">
                <tr><td></td><td></td></tr>
                <tr><td></td><td></td></tr>
            </table>
            <div class="logo-nombre">Ludeño</div>
            <div class="logo-sub">Ventanas de Aluminio</div>
        </div>

        <div class="titulo-doc">COTIZACIÓN</div>

        <div class="datos-doc">
            Cotización N.° <strong>{{ $numeroCotizacion }}</strong><br>
            Fecha: <strong>{{ $fechaTexto }}</strong>
        </div>
    </div>

    <!-- PIE -->
    <div class="pie">
        <div class="pie-contacto">
            <table>
                <tr>
                    <td><strong>Dirección:</strong> El Alto, Zona Villa Exaltación 2da Sección</td>
                    <td><strong>Cel.:</strong> 70147130 - 7054673F</td>
                    <td><strong>Email:</strong> sistemaslud1@gmail.com</td>
                </tr>
            </table>
        </div>
        <div class="pie-barra"></div>
    </div>

    <!-- INFORMACIÓN DEL CLIENTE -->
    <div class="no-cortar">
        <div class="seccion">Información del cliente</div>
        <div class="subrayado"></div>

        <table class="tabla-cliente">
            
            <tr><td class="et">Cliente:</td><td>{{ $nombreCliente }}</td></tr>
            <tr><td class="et">Celular:</td><td>{{ $cliente['celular'] ?? '' }}</td></tr>
            @if(!empty($cliente['direccion']))
                <tr><td class="et">Dirección:</td><td>{{ $cliente['direccion'] }}</td></tr>
            @endif
        </table>
    </div>

    <!-- TABLA DE VENTANAS -->
    <table class="tabla-principal">
        <thead>
            <tr>
                <th rowspan="2" style="width: 40%;">Descripción</th>
                <th colspan="2">Dimensiones (m)</th>
                <th rowspan="2">Cantidad</th>
                <th rowspan="2">Subtotal (Bs)</th>
            </tr>
            <tr>
                <th class="sub">Alto</th>
                <th class="sub">Ancho</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lista as $v)
                @php
                    $informe = $v['informe_de_presupuesto'] ?? [];
                    $dim = $informe['dimension_de_la_ventana'] ?? [];
                @endphp
                <tr>
                    <td class="desc">Ventana Corrediza</td>
                    <td>{{ $dinero($dim['alto'] ?? 0) }}</td>
                    <td>{{ $dinero($dim['ancho'] ?? 0) }}</td>
                    <td>{{ $informe['cantidad'] ?? '' }}</td>
                    <td class="dinero">{{ $dinero($informe['precio_unitario_bs'] ?? 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- DETALLE TÉCNICO Y TOTALES -->
    <table class="bloque-doble no-cortar">
        <tr>
            <td style="width: 56%;">
                <div class="seccion">Detalle técnico</div>
                <div class="subrayado"></div>

                <table class="lista-tecnica">
                    <tr><td class="ck">&#10004;</td><td>Perfil de aluminio con 1.2 de espesor.</td></tr>
                    <tr><td class="ck">&#10004;</td><td>Color del perfil promo o champagne.</td></tr>
                    <tr><td class="ck">&#10004;</td><td>Vidrio de 4 mm. Color a elección.</td></tr>
                    <tr><td class="ck">&#10004;</td><td>Sellado con silicona estructural SI.</td></tr>
                    <tr><td class="ck">&#10004;</td><td>Quincallería de primera calidad.</td></tr>
                </table>
            </td>

            <td class="col-totales">
                <table class="tabla-totales">
                    @if($mostrarIva)
                        <tr class="fila-borde">
                            <td><strong>Subtotal:</strong></td>
                            <td class="der">Bs {{ $dinero($subtotal) }}</td>
                        </tr>
                        <tr>
                            <td><strong>IVA ({{ $porcentajeIva }}%):</strong></td>
                            <td class="der">Bs {{ $dinero($iva) }}</td>
                        </tr>
                    @endif
                </table>

                <div class="caja-total">
                    <table>
                        <tr>
                            <td>TOTAL:</td>
                            <td style="text-align:right;">Bs {{ $dinero($totalFinal) }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- CONDICIONES DEL CONTRATO -->
    <div class="no-cortar">
        <div class="seccion">Condiciones del contrato</div>
        <div class="subrayado"></div>

        <table class="tabla-condiciones">
            <tr>
                <td>
                    <div class="cond-titulo">Garantía</div>
                    <p>2 años por los servicios.</p>
                </td>
                <td>
                    <div class="cond-titulo">Forma de Pago</div>
                    <p>50% a la firma del contrato.</p>
                    <p>25% al colocado de estructuras.</p>
                    <p>25% a la culminación de la obra.</p>
                </td>
                <td>
                    <div class="cond-titulo">Tiempo de Entrega</div>
                    <p>... días hábiles después de la firma del contrato (obra vendida).</p>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>