<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotización Preliminar de Ventanas Corredizas</title>
    <style>
        /* =========================================================
        COTIZACIÓN PRELIMINAR DE VENTANAS CORREDIZAS - ESTILOS
        ========================================================= */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0px;
            background: white;
            font-family: 'Calibri', 'Segoe UI', Arial, sans-serif;
            color: #1a1a1a;
        }

        .hoja {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px 32px 20px;
            /* border: 1px solid #cfcfcf; */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        /* ---------- ENCABEZADO ---------- */
        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-icono {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
        }

        .logo-texto {
            line-height: 1;
        }

        .logo-L {
            font-size: 34px;
            font-weight: 800;
            color: #c0392b;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .logo-nombre {
            font-size: 26px;
            font-weight: 800;
            color: #2d2d2d;
            font-family: Georgia, 'Times New Roman', serif;
            letter-spacing: 1px;
        }

        .logo-slogan {
            font-size: 9px;
            font-weight: 700;
            color: #444;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        .fecha {
            font-size: 13px;
            color: #1a1a1a;
            margin-top: 6px;
            white-space: nowrap;
        }

        /* ---------- DATOS DEL CLIENTE ---------- */
        .datos-cliente {
            margin: 10px 0 18px;
        }

        .campo {
            display: flex;
            gap: 6px;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .etiqueta {
            font-weight: 700;
            min-width: 55px;
        }

        .valor {
            color: #1a1a1a;
        }

        /* ---------- TITULO ---------- */
        .titulo-cotizacion {
            border: 1.5px solid #1a1a1a;
            background: #ffffff;
            text-align: center;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 0.5px;
            padding: 7px 10px;
            margin-bottom: 16px;
        }

        /* ---------- LINEA DE VENTANA ---------- */
        .linea-ventana {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .linea-caja {
            display: flex;
            align-items: center;
            border: 1.5px solid #1a1a1a;
            padding: 5px 10px;
            gap: 10px;
        }

        .linea-etiqueta {
            font-weight: 700;
            font-size: 13px;
        }

        .linea-valor {
            font-size: 13px;
            min-width: 24px;
            text-align: center;
            border-bottom: 1px solid #999;
        }

        /* ---------- TABLA ---------- */
        .tabla-cotizacion {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 16px;
        }

        .tabla-cotizacion th,
        .tabla-cotizacion td {
            border: 1px solid #7f7f7f;
            padding: 6px 5px;
            text-align: center;
            vertical-align: middle;
        }

        .tabla-cotizacion thead th {
            background: #d63939;
            color: #ffffff;
            font-weight: 700;
            font-size: 11.5px;
            line-height: 1.2;
        }

        .col-item {
            font-weight: 700;
            font-size: 14px;
        }

        .col-detalle {
            text-align: left;
            vertical-align: top;
            padding: 8px 10px;
            min-width: 230px;
        }

        .detalle-titulo {
            margin: 0 0 6px;
            font-weight: 800;
            text-decoration: underline;
            font-size: 12.5px;
        }

        .detalle-lista {
            margin: 0;
            padding-left: 16px;
        }

        .detalle-lista li {
            margin-bottom: 5px;
            font-size: 11.5px;
            line-height: 1.3;
        }

        /* Franjas alternadas tipo hoja de cálculo */
        .tabla-cotizacion tbody tr:nth-child(even) td:not(.col-item):not(.col-detalle) {
            background: #fff2cc;
        }

        .tabla-cotizacion tbody tr:nth-child(odd) td:not(.col-item):not(.col-detalle) {
            background: #ffffff;
        }

        .celda-error {
            color: #c00000;
            font-weight: 700;
            background: #ffe6e6 !important;
        }

        /* ---------- TOTALES ---------- */
        .tabla-cotizacion tfoot td {
            font-weight: 700;
            background: #ffffff;
        }

        .total-etiqueta {
            text-align: right;
            padding-right: 14px;
        }

        /* ---------- TABLA DE CONTRATO ---------- */
        .tabla-detalle {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 16px;
            text-align: justify;
        }

        .tabla-detalle th,
        .tabla-detalle td {
            border: 1px solid #7f7f7f;
            padding: 6px 5px;
            text-align: justify;
            vertical-align: middle;
        }

        .tabla-detalle thead th {
            background: #d63939;
            color: #ffffff;
            font-weight: 700;
            font-size: 11.5px;
            line-height: 1.2;
        }

        /* Franjas alternadas tipo hoja de cálculo */
        .tabla-detalle tbody tr:nth-child(even) td:not(.col-item):not(.col-detalle) {
            background: #fff2cc;
        }

        .tabla-detalle tbody tr:nth-child(odd) td:not(.col-item):not(.col-detalle) {
            background: #ffffff;
        }

        /* ---------- PIE DE PAGINA ---------- */
        .pie-pagina {
            border-top: 1px solid #bbb;
            padding-top: 10px;
            font-style: italic;
            font-size: 11px;
            color: #333;
        }

        .pie-pagina p {
            margin: 2px 0;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 700px) {
            .hoja {
                padding: 16px;
            }

            .encabezado {
                flex-direction: column;
                gap: 10px;
            }

            .tabla-cotizacion {
                font-size: 10px;
            }

            .col-detalle {
                min-width: 150px;
            }
        }
    </style>
</head>

<body>

    <div class="hoja">

        <!-- ENCABEZADO -->
        <header class="encabezado">
            <div class="logo">
                <svg class="logo-icono" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="46" width="10" height="14" fill="#c0392b" />
                    <rect x="6" y="10" width="4" height="40" fill="#c0392b" />
                    <rect x="4" y="8" width="34" height="4" fill="#c0392b" />
                    <rect x="34" y="8" width="4" height="10" fill="#c0392b" />
                    <polygon points="34,16 58,24 58,28 34,22" fill="#e8b23a" />
                    <rect x="54" y="24" width="4" height="20" fill="#2d2d2d" />
                    <line x1="8" y1="12" x2="34" y2="30" stroke="#2d2d2d" stroke-width="1.5" />
                </svg>
                <div class="logo-texto">
                    <span class="logo-L">L</span><span class="logo-nombre">UDEÑO</span>
                    <div class="logo-slogan">ARTE DISEÑO EN ALUMINIO</div>
                </div>
            </div>
            <div class="fecha">{{ $fecha }}</div>
        </header>

        <!-- DATOS DEL CLIENTE -->
        <section class="datos-cliente">
            <div class="campo"><span class="etiqueta">CI:</span>
                <span class="valor">
                    {{ $datos['clientes']['ci'] }}
                </span>
            </div>
            <div class="campo"><span class="etiqueta">Cliente:</span>
                <span class="valor">
                    {{ $datos['clientes']['nombre'] }}
                    {{ $datos['clientes']['apellido_paterno'] }}
                    {{ $datos['clientes']['apellido_materno'] }}
                </span>
            </div>
            <div class="campo"><span class="etiqueta">Cel.:</span>
                <span class="valor">
                    {{ $datos['clientes']['celular'] }}
                </span>
            </div>
        </section>

        <!-- TITULO -->
        <div class="titulo-cotizacion">COTIZACIÓN PRELIMINAR DE VENTANAS CORREDIZAS</div>

        <!-- LINEA DE VENTANA -->
        <!-- <div class="linea-ventana">
            <div class="linea-caja">
                <span class="linea-etiqueta">LÍNEA DE LA VENTANA:</span>
                <span class="linea-valor">20</span>
            </div>
        </div> -->


        <!-- TABLA -->
        <table class="tabla-cotizacion">
            <thead>
                <tr>
                    <th rowspan="2">ITEM</th>
                    <th rowspan="2">DETALLE</th>
                    <th rowspan="2">No.</th>
                    <th colspan="2">Dimensiones</th>
                    <th rowspan="2">Canidad.</th>
                    <th rowspan="2">Subtotal<br>(Bs)</th>
                </tr>
                <tr>
                    <th>Alto (m)</th>
                    <th>Ancho (m)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td rowspan="{{ max(12, count($datos['ventanas'])) }}" class="col-item">1</td>

                    <td rowspan="{{ max(12, count($datos['ventanas'])) }}" class="col-detalle">
                        <p class="detalle-titulo">VENTANA CORREDIZA</p>
                        <ul class="detalle-lista">
                            <li>Perfil de aluminio con 1.2 de espesor.</li>
                            <li>Color del perfil promo o champagne.</li>
                            <li>Vidrio de 4mm. Color a elección. Incoloros o reflectivos.</li>
                            <li>Sellado con silicona estructural SI.</li>
                            <li>Quincallería de primera calidad.</li>
                        </ul>
                    </td>

                    <!-- primara ventana -->
                    <td>1</td>
                    <td>{{ $ventanas[0]['informe_de_presupuesto']['dimension_de_la_ventana']['alto'] }}</td>
                    <td>{{ $ventanas[0]['informe_de_presupuesto']['dimension_de_la_ventana']['ancho'] }}</td>
                    <td>{{ $ventanas[0]['informe_de_presupuesto']['cantidad'] }}</td>
                    <td>{{ number_format($datos['ventanas'][0]['informe_de_presupuesto']['precio_unitario_bs'], 2, ',', '.') }}</td>
                </tr>

                <!-- resto de ventanas  -->
                @for($i = 1; $i < count($ventanas); $i++)
                    <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $ventanas[0]['informe_de_presupuesto']['dimension_de_la_ventana']['alto'] }}</td>
                    <td>{{ $ventanas[0]['informe_de_presupuesto']['dimension_de_la_ventana']['ancho'] }}</td>
                    <td>{{ $ventanas[0]['informe_de_presupuesto']['cantidad'] }}</td>
                    <td>{{ number_format($datos['ventanas'][0]['informe_de_presupuesto']['precio_unitario_bs'], 2, ',', '.') }}</td>
                    </tr>
                    @endfor

                    <!-- completar hasta 12 filas -->
                    @for($i = count($ventanas); $i < 12; $i++)
                        <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        </tr>
                        @endfor

            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="total-etiqueta">Costo Total en Bolivianos</td>
                    <td class="celda-error">{{ number_format($datos['total_bs'], 2, ',', '.') }}</td>
                </tr>
                <!-- <tr>
                    <td colspan="9" class="total-etiqueta">Costo Total en Dólares</td>
                    <td class="celda-error">######</td>
                </tr> -->
            </tfoot>
        </table>


        <!-- TABLA DE DETALLE DE CONTRATO -->
        <table class="tabla-detalle">
            <thead>
                <tr>
                    <th style="color: #d63939;" rowspan="2">DETALLE DE CONTRATO</th>
                    <th >DETALLE DE CONTRATO</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>GARANTIA. -</strong>La garantía por los servicios consta de 2 años en ventanas u otros. El trabajo es garantizado porque se cuenta con mano de obra calificada y verificada, garantizando el avance de la misma.<br>
                        <br>
                        <strong>FORMA DE PAGO. -</strong>La cancelación se realizará bajo el siguiente detalle.<br>
                        <strong>·        1°FASE.</strong> El 50 % a la firma del contrato.<br>
                        <strong>·        2°FASE.</strong> El 25 % al colocado de estructuras.<br>
                        <strong>·        3°FASE.</strong> El 25 % a la culminación de la obra.<br>
                        <strong>TIEMPO DE ENTREGA. -</strong> la obra se entregará en ... días hábiles después de la firma del contrato. (obra vendida)
                    </td>
                </tr>
            </tbody>

        </table>


        <!-- PIE DE PAGINA -->
        <footer class="pie-pagina">
            <p>Dirección: El Alto, Zona Villa Dolores Av. Antefagasta</p>
            <p>Esq. Calle 10 N° 328 Cel. 70147130_70546730</p>
            <p>Email ludenoruben@gmail.com</p>
        </footer>

    </div>

</body>

</html>