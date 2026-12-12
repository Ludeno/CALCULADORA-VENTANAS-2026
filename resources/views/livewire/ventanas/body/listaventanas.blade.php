<div>
    @php
        $lista = $cotizaciones ?? [];
        $elim = $eliminadas_vista ?? [];
        $f = fn ($n) => number_format((float) $n, 2, ',', '.');
        $limpiar = fn ($t) => trim(preg_replace('/(\s+-)+\s*$/u', '', (string) $t)) ?: '-';
    @endphp

    <style>
        .lis-azul {
            --a2: #102f65;
            --a4: #1e52a5;
            --a5: #2563bd;
            --a7: #8ac9ed;
            --a8: #d4e6f7;
            --a9: #eaf3fc;
            --a10: #f6fafe;
            border: 1px solid var(--a7);
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        .lis-azul .lis-head {
            background: linear-gradient(90deg, var(--a2), var(--a4));
            color: #fff;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .lis-azul .lis-head h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
        }

        .lis-azul .lis-head small {
            color: var(--a8);
        }

        .lis-azul .lis-der {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .lis-azul .lis-cuenta {
            background: #fff;
            color: var(--a2);
            font-weight: 800;
            border-radius: 999px;
            padding: 4px 14px;
        }

        .lis-azul .btn-cab {
            background: transparent;
            color: #fff;
            border: 1px solid #fff;
            font-weight: 700;
            border-radius: 8px;
            padding: 6px 14px;
        }

        .lis-azul .btn-cab:hover,
        .lis-azul .btn-cab.activo {
            background: #fff;
            color: var(--a2);
        }

        .lis-azul table {
            font-size: 15px;
        }

        .lis-azul table thead th {
            background: var(--a9);
            color: var(--a2);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 2px solid var(--a7);
            padding: 16px 20px;
            white-space: nowrap;
        }

        .lis-azul table tbody td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--a8);
            vertical-align: middle;
        }

        .lis-azul table tbody tr:nth-child(even) td {
            background: var(--a10);
        }

        .lis-azul table tbody tr:hover td {
            background: var(--a9);
        }

        .lis-azul table thead th,
        .lis-azul table tbody td {
            border-right: 1px solid var(--a8);
        }

        .lis-azul table thead th:last-child,
        .lis-azul table tbody td:last-child {
            border-right: 0;
        }

        .lis-azul table thead th {
            border-right-color: var(--a7);
        }

        .lis-azul .c-num {
            width: 70px;
            font-weight: 800;
            color: var(--a2);
        }

        .lis-azul .c-fecha {
            width: 170px;
            white-space: nowrap;
        }

        .lis-azul .c-cel {
            width: 140px;
            white-space: nowrap;
        }

        .lis-azul .c-total {
            width: 140px;
            text-align: right;
            white-space: nowrap;
            font-weight: 700;
        }

        .lis-azul .c-acc {
            width: 330px;
            text-align: right;
            white-space: nowrap;
        }

        .lis-azul .c-acc-rest {
            width: 190px;
            text-align: right;
            white-space: nowrap;
        }

        .lis-azul .sol-cero {
            color: #b45309;
            font-weight: 700;
        }

        .lis-azul .acciones {
            display: inline-flex;
            gap: 8px;
        }

        .lis-azul .acciones .btn {
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 8px;
        }

        .lis-azul .btn-lis {
            background: var(--a4);
            border-color: var(--a4);
            color: #fff;
        }

        .lis-azul .btn-lis:hover {
            background: var(--a2);
            border-color: var(--a2);
            color: #fff;
        }

        .lis-azul .btn-lis-sec {
            background: #fff;
            border: 1px solid var(--a4);
            color: var(--a4);
        }

        .lis-azul .btn-lis-sec:hover:not(:disabled) {
            background: var(--a9);
            color: var(--a2);
        }

        .lis-azul .btn-lis-del {
            background: #fff;
            border: 1px solid #c0392b;
            color: #c0392b;
        }

        .lis-azul .btn-lis-del:hover:not(:disabled) {
            background: #fdecea;
            color: #922b21;
        }

        .lis-azul .acciones .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .lis-azul .lis-vacio {
            text-align: center;
            padding: 48px 20px;
        }

        .lis-azul .lis-vacio .ico {
            width: 72px;
            height: 72px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: var(--a9);
            color: var(--a5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
        }

        .lis-azul .lis-vacio h4 {
            color: var(--a2);
            font-weight: 800;
            margin-bottom: 6px;
        }

        .lis-azul .lis-vacio p {
            color: #64748b;
            margin: 0;
        }

        .mod-fondo {
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(9, 29, 62, .55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .mod-caja {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(9, 29, 62, .35);
            border: 1px solid #8ac9ed;
        }

        .mod-cab {
            background: linear-gradient(90deg, #102f65, #1e52a5);
            color: #fff;
            padding: 14px 20px;
            font-size: 18px;
            font-weight: 800;
        }

        .mod-cuerpo {
            padding: 24px 20px 8px;
            text-align: center;
        }

        .mod-ico {
            width: 68px;
            height: 68px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: #fdecea;
            color: #c0392b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .mod-cuerpo h4 {
            color: #102f65;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .mod-cuerpo p {
            color: #64748b;
            margin: 0;
        }

        .mod-pie {
            display: flex;
            gap: 10px;
            padding: 18px 20px 22px;
        }

        .mod-pie .btn {
            flex: 1;
            font-weight: 700;
            padding: 10px 14px;
            border-radius: 8px;
        }

        .mod-cancelar {
            background: #fff;
            border: 1px solid #1e52a5;
            color: #1e52a5;
        }

        .mod-cancelar:hover {
            background: #eaf3fc;
            color: #102f65;
        }

        .mod-aceptar {
            background: #c0392b;
            border: 1px solid #c0392b;
            color: #fff;
        }

        .mod-aceptar:hover {
            background: #922b21;
            border-color: #922b21;
            color: #fff;
        }
    </style>

    <div class="lis-azul">
        <div class="lis-head">
            <div>
                @if ($ver_eliminadas)
                    <h3>
                        <i class="ti ti-trash me-2"></i>
                        Cotizaciones eliminadas
                    </h3>
                    <small>Puede restaurarlas y volverán a su mismo lugar.</small>
                @else
                    <h3>
                        <i class="ti ti-file-check me-2"></i>
                        Cotizaciones Aprobadas
                    </h3>
                    <small>Aquí aparecen las cotizaciones ya guardadas.</small>
                @endif
            </div>

            <div class="lis-der">
                <button
                    type="button"
                    class="btn btn-cab {{ $ver_eliminadas ? 'activo' : '' }}"
                    wire:click="alternarEliminadas"
                    wire:loading.attr="disabled"
                >
                    @if ($ver_eliminadas)
                        <i class="ti ti-arrow-back-up me-1"></i>
                        Volver a cotizaciones
                    @else
                        <i class="ti ti-trash me-1"></i>
                        Ver eliminadas
                        @if ($eliminadas_cargadas)
                            ({{ count($elim) }})
                        @endif
                    @endif
                </button>

                <span class="lis-cuenta">
                    @if ($ver_eliminadas)
                        @if ($eliminadas_cargadas)
                            {{ count($elim) }}
                            {{ count($elim) == 1 ? 'eliminada' : 'eliminadas' }}
                        @else
                            Papelera no disponible
                        @endif
                    @else
                        @if ($cotizaciones_cargadas)
                            {{ $total ?? count($lista) }}
                            {{ ($total ?? count($lista)) == 1 ? 'cotización' : 'cotizaciones' }}
                        @else
                            Lista no disponible
                        @endif
                    @endif
                </span>
            </div>
        </div>

        @if (!empty($error))
            <div class="alert alert-danger m-3 mb-0">
                {{ $error }}
            </div>
        @endif

        @if (!empty($mensaje))
            <div class="alert alert-success m-3 mb-0">
                {{ $mensaje }}
            </div>
        @endif

        @if ($error_cotizaciones !== '')
            <div class="alert alert-warning m-3 mb-0" role="alert">
                <div>{{ $error_cotizaciones }}</div>
                <button
                    type="button"
                    class="btn btn-sm btn-lis-sec mt-2"
                    wire:click="recargarCotizaciones"
                    wire:loading.attr="disabled"
                >
                    <i class="ti ti-refresh me-1"></i>
                    Reintentar cotizaciones
                </button>
            </div>
        @endif

        @if ($error_eliminadas !== '')
            <div class="alert alert-warning m-3 mb-0" role="alert">
                <div>{{ $error_eliminadas }}</div>
                <button
                    type="button"
                    class="btn btn-sm btn-lis-sec mt-2"
                    wire:click="recargarEliminadas"
                    wire:loading.attr="disabled"
                >
                    <i class="ti ti-refresh me-1"></i>
                    Reintentar papelera
                </button>
            </div>
        @endif

        @if ($ver_eliminadas)
            @if (!$eliminadas_cargadas)
                <div class="lis-vacio">
                    <div class="ico">
                        <i class="ti ti-refresh"></i>
                    </div>
                    <h4>La papelera no se pudo cargar</h4>
                    <p>
                        Presione «Reintentar papelera» para consultar
                        las cotizaciones eliminadas.
                    </p>
                </div>
            @elseif (count($elim) > 0)
                <div class="table-responsive">
                    <table class="table table-vcenter mb-0">
                        <thead>
                            <tr>
                                <th class="c-num">N°</th>
                                <th class="c-fecha">Fecha</th>
                                <th>Cliente</th>
                                <th class="c-cel">Celular</th>
                                <th class="c-total">Total Bs</th>
                                <th class="c-fecha">Eliminada el</th>
                                <th class="c-acc-rest">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($elim as $c)
                                @php
                                    $id = data_get($c, 'id_cotizacion');
                                    $totalBs = (float) data_get($c, 'total_bs', 0);
                                @endphp

                                <tr wire:key="elim-{{ $id }}">
                                    <td class="c-num">{{ $id }}</td>
                                    <td class="c-fecha">
                                        {{ data_get($c, 'fecha_texto', '-') }}
                                    </td>
                                    <td>
                                        {{ $limpiar(data_get($c, 'cliente_texto', '-')) }}
                                    </td>
                                    <td class="c-cel">
                                        {{ data_get($c, 'clientes.celular', '-') }}
                                    </td>
                                    <td class="c-total">
                                        {{ $f($totalBs) }}
                                    </td>
                                    <td class="c-fecha">
                                        {{ data_get($c, 'eliminada_texto', '-') }}
                                    </td>
                                    <td class="c-acc-rest">
                                        <div class="acciones">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-lis"
                                                wire:click="restaurar({{ $id }})"
                                                wire:loading.attr="disabled"
                                                title="Restaurar esta cotización a su mismo lugar"
                                            >
                                                <i class="ti ti-arrow-back-up me-1"></i>
                                                Restaurar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="lis-vacio">
                    <div class="ico">
                        <i class="ti ti-trash-off"></i>
                    </div>
                    <h4>No hay cotizaciones eliminadas</h4>
                    <p>
                        Cuando elimine una cotización, aparecerá aquí
                        y podrá restaurarla.
                    </p>
                </div>
            @endif

        @elseif (!$cotizaciones_cargadas)
            <div class="lis-vacio">
                <div class="ico">
                    <i class="ti ti-refresh"></i>
                </div>
                <h4>La lista de cotizaciones no se pudo cargar</h4>
                <p>
                    Presione «Reintentar cotizaciones» para volver
                    a consultar la lista.
                </p>
            </div>

        @elseif (count($lista) > 0)
            <div class="table-responsive">
                <table class="table table-vcenter mb-0">
                    <thead>
                        <tr>
                            <th class="c-num">N°</th>
                            <th class="c-fecha">Fecha</th>
                            <th>Cliente</th>
                            <th class="c-cel">Celular</th>
                            <th class="c-total">Total Bs</th>
                            <th class="c-acc">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($lista as $c)
                            @php
                                $id = data_get($c, 'id_cotizacion', data_get($c, 'id'));
                                $totalBs = (float) data_get($c, 'total_bs', 0);
                            @endphp

                            <tr wire:key="cot-{{ $id }}">
                                <td class="c-num">{{ $id }}</td>

                                <td class="c-fecha">
                                    {{ data_get($c, 'fecha_texto', data_get($c, 'fecha', '-')) }}
                                </td>

                                <td>
                                    {{ $limpiar(data_get($c, 'cliente_texto', data_get($c, 'cliente', '-'))) }}
                                </td>

                                <td class="c-cel">
                                    {{ data_get($c, 'clientes.celular', '-') }}
                                </td>

                                <td
                                    class="c-total {{ $totalBs <= 0 ? 'sol-cero' : '' }}"
                                    @if ($totalBs <= 0) title="Cotización sin total" @endif
                                >
                                    {{ $f($totalBs) }}
                                </td>

                                <td class="c-acc">
                                    <div class="acciones">
                                        @if ($id && \Illuminate\Support\Facades\Route::has('pdf.cotizacion'))
                                            <a
                                                href="{{ route('pdf.cotizacion', ['cotizacion' => $id]) }}"
                                                target="_blank"
                                                class="btn btn-sm btn-lis"
                                                title="PDF completo de uso interno (no se entrega al cliente)"
                                            >
                                                <i class="ti ti-file-type-pdf me-1"></i>
                                                PDF completo
                                            </a>
                                        @endif

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-lis-sec"
                                            wire:click="editar({{ $id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="editar"
                                            title="Editar esta cotización"
                                        >
                                            <i class="ti ti-edit me-1"></i>
                                            Editar
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-lis-del"
                                            wire:click="pedirEliminar({{ $id }})"
                                            title="Eliminar esta cotización"
                                        >
                                            <i class="ti ti-trash me-1"></i>
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (isset($total, $limite) && $total > $limite)
                <div class="text-muted small p-3">
                    Se muestran {{ $limite }} de {{ $total }} cotizaciones.
                    Use el buscador para encontrar otra.
                </div>
            @endif

        @elseif (!empty($hay_filtro))
            <div class="lis-vacio">
                <div class="ico">
                    <i class="ti ti-search-off"></i>
                </div>
                <h4>No se encontraron cotizaciones</h4>
                <p>
                    Pruebe con otro nombre o número, o presione
                    «Limpiar» para ver todas.
                </p>
            </div>

        @else
            <div class="lis-vacio">
                <div class="ico">
                    <i class="ti ti-file-search"></i>
                </div>
                <h4>Todavía no hay cotizaciones para mostrar</h4>
                <p>
                    Cuando guarde una cotización, aparecerá aquí
                    y podrá buscarla o abrir su PDF.
                </p>
            </div>
        @endif
    </div>

    @if ($id_por_eliminar > 0)
        <div class="mod-fondo" wire:click="cancelarEliminar">
            <div class="mod-caja" wire:click.stop>
                <div class="mod-cab">
                    <i class="ti ti-trash me-2"></i>
                    Eliminar cotización
                </div>

                <div class="mod-cuerpo">
                    <div class="mod-ico">
                        <i class="ti ti-alert-triangle"></i>
                    </div>
                    <h4>
                        ¿Eliminar la cotización N° {{ $id_por_eliminar }}?
                    </h4>
                    <p>
                        Podrá restaurarla después desde «Ver eliminadas».
                    </p>
                </div>

                <div class="mod-pie">
                    <button
                        type="button"
                        class="btn mod-cancelar"
                        wire:click="cancelarEliminar"
                    >
                        Cancelar
                    </button>

                    <button
                        type="button"
                        class="btn mod-aceptar"
                        wire:click="eliminar"
                        wire:loading.attr="disabled"
                        wire:target="eliminar"
                    >
                        <i class="ti ti-trash me-1"></i>
                        Sí, eliminar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>