<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotización Preliminar de Ventanas Corredizas</title>
     <style>
        {!! file_get_contents(public_path('css/pdf/style.css')) !!}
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
                    <div class="logo-slogan">INGENIERÍA CIVIL Y CARPINTERÍA METÁLICA</div>
                </div>
            </div>
            <div class="fecha">El Alto, 23 de Septiembre de 2022</div>
        </header>

        <!-- DATOS DEL CLIENTE -->
        <section class="datos-cliente">
            <div class="campo"><span class="etiqueta">Cliente:</span><span class="valor">-</span></div>
            <div class="campo"><span class="etiqueta">Cel.:</span><span class="valor">-</span></div>
            <div class="campo"><span class="etiqueta">Lugar:</span><span class="valor">-</span></div>
        </section>

        <!-- TITULO -->
        <div class="titulo-cotizacion">COTIZACIÓN PRELIMINAR DE VENTANAS CORREDIZAS</div>

        <!-- LINEA DE VENTANA -->
        <div class="linea-ventana">
            <div class="linea-caja">
                <span class="linea-etiqueta">LÍNEA DE LA VENTANA:</span>
                <span class="linea-valor">20</span>
            </div>
            <button class="boton-limpiar" type="button">LIMPIAR TABLA</button>
        </div>

        <!-- TABLA -->
        <table class="tabla-cotizacion">
            <thead>
                <tr>
                    <th rowspan="2">ITEM</th>
                    <th rowspan="2">DETALLE</th>
                    <th rowspan="2">No.</th>
                    <th colspan="2">Dimensiones</th>
                    <th rowspan="2">Nro<br>Hojas</th>
                    <th rowspan="2">Color de<br>Vidrios</th>
                    <th rowspan="2">Cant.</th>
                    <th rowspan="2">Área<br>(m2)</th>
                    <th rowspan="2">Subtotal<br>(Bs)</th>
                </tr>
                <tr>
                    <th>Alto (m)</th>
                    <th>Ancho (m)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td rowspan="12" class="col-item">1</td>
                    <td rowspan="12" class="col-detalle">
                        <p class="detalle-titulo">VENTANA CORREDIZA</p>
                        <ul class="detalle-lista">
                            <li>Perfil de aluminio con 1.2 de espesor.</li>
                            <li>Color del perfil promo o champagne.</li>
                            <li>Vidrio de 4mm. Color a elección. Incoloros o reflectivos.</li>
                            <li>Sellado con silicona estructural SI.</li>
                            <li>Quincallería de primera calidad.</li>
                        </ul>
                    </td>
                    <td>1</td>
                    <td>1.67</td>
                    <td>2.00</td>
                    <td>2</td>
                    <td>Incoloro</td>
                    <td>1.00</td>
                    <td>3.34</td>
                    <td>1,385.09</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>1.20</td>
                    <td>1.10</td>
                    <td>2</td>
                    <td>Incoloro</td>
                    <td>2.00</td>
                    <td>1.32</td>
                    <td>1,106.40</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>1.30</td>
                    <td>1.20</td>
                    <td>2</td>
                    <td>Incoloro</td>
                    <td>3.00</td>
                    <td>1.56</td>
                    <td>1,714.52</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>1.40</td>
                    <td>1.30</td>
                    <td>2</td>
                    <td>Incoloro</td>
                    <td>4.00</td>
                    <td>1.82</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>1.50</td>
                    <td>1.40</td>
                    <td>3</td>
                    <td>Incoloro</td>
                    <td>5.00</td>
                    <td>2.10</td>
                    <td>3,659.13</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>1.60</td>
                    <td>1.50</td>
                    <td>3</td>
                    <td>Incoloro</td>
                    <td>6.00</td>
                    <td>2.40</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>1.70</td>
                    <td>1.60</td>
                    <td>3</td>
                    <td>Incoloro</td>
                    <td>7.00</td>
                    <td>2.72</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>1.80</td>
                    <td>1.70</td>
                    <td>4</td>
                    <td>Incoloro</td>
                    <td>8.00</td>
                    <td>3.06</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>1.90</td>
                    <td>1.80</td>
                    <td>4</td>
                    <td>Incoloro</td>
                    <td>9.00</td>
                    <td>3.42</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>2.00</td>
                    <td>1.90</td>
                    <td>4</td>
                    <td>Incoloro</td>
                    <td>10.00</td>
                    <td>3.80</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>2.00</td>
                    <td>2.00</td>
                    <td>4</td>
                    <td>Incoloro</td>
                    <td>11.00</td>
                    <td>4.00</td>
                    <td>5,613.86</td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>1.00</td>
                    <td>1.00</td>
                    <td>4</td>
                    <td>Incoloro</td>
                    <td>12.00</td>
                    <td>0.00</td>
                    <td class="celda-error">######</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" class="total-etiqueta">Costo Total en Bolivianos</td>
                    <td class="celda-error">######</td>
                </tr>
                <tr>
                    <td colspan="8" class="total-etiqueta">Costo Total en Dólares</td>
                    <td class="celda-error">######</td>
                </tr>
            </tfoot>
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