<div>

    @php
        $limpiarNombre = fn ($t) => trim(preg_replace('/(\s+-)+\s*$/u', '', (string) $t)) ?: '-';
    @endphp

    <style>
        .inf { --a1:#091d3e; --a2:#102f65; --a3:#17418b; --a4:#1e52a5; --a5:#2563bd; --a6:#468ed4; --a7:#8ac9ed; --a8:#d4e6f7; --a9:#eaf3fc; --a10:#f6fafe; }

        /* Tarjetas de resumen */
        .inf .inf-res {
            display: flex; align-items: center; gap: 14px; background: #fff;
            border: 1px solid var(--a7); border-left: 5px solid var(--a5); border-radius: 12px; padding: 14px 16px; height: 100%;
        }
        .inf .inf-res .ico {
            width: 48px; height: 48px; border-radius: 12px; background: var(--a9); color: var(--a4);
            display: flex; align-items: center; justify-content: center; font-size: 24px; flex: 0 0 auto;
        }
        .inf .inf-res .t { font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: var(--a3); font-weight: 700; }
        .inf .inf-res .v { font-size: 26px; font-weight: 800; color: var(--a1); line-height: 1.1; }
        .inf .inf-res .s { font-size: 12px; color: #64748b; }

        /* Filtros */
        .inf .inf-filtros { background: var(--a10); border: 1px solid var(--a8); border-radius: 12px; padding: 14px 16px; }
        .inf .inf-filtros label { color: var(--a2); font-weight: 700; margin-bottom: 4px; }
        .inf .inf-filtros .form-control { border: 1px solid var(--a7); border-radius: 8px; }
        .inf .inf-filtros .form-control:focus { border-color: var(--a5); box-shadow: 0 0 0 3px var(--a8); }
        .inf .inf-ayuda { color: #64748b; font-size: 13px; margin-top: 8px; }
        .inf .btn-limpiar { background: #fff; border: 1px solid var(--a4); color: var(--a4); font-weight: 700; border-radius: 8px; }
        .inf .btn-limpiar:hover { background: var(--a9); color: var(--a2); }

        /* Tabla */
        .inf .inf-tabla { border: 1px solid var(--a7); border-radius: 12px; overflow: hidden; }
        .inf .inf-tabla thead th {
            background: var(--a2); color: #fff; font-size: 13px; text-transform: uppercase; letter-spacing: .4px; border: 0;
        }
        .inf .inf-tabla tbody tr:nth-child(even) { background: var(--a10); }
        .inf .inf-tabla tbody tr:hover { background: var(--a9); }
        .inf .inf-tabla thead th,
        .inf .inf-tabla tbody td { border-right: 1px solid var(--a8); }
        .inf .inf-tabla thead th { border-right-color: var(--a4); }
        .inf .inf-tabla thead th:last-child,
        .inf .inf-tabla tbody td:last-child { border-right: 0; }
        .inf .inf-cero { color: #b45309; font-weight: 700; }
        .inf .btn-inf { background: var(--a4); border-color: var(--a4); color: #fff; font-weight: 700; }
        .inf .btn-inf:hover { background: var(--a2); border-color: var(--a2); color: #fff; }
        .inf .btn-inf-sec { background: #fff; border: 1px solid var(--a4); color: var(--a4); font-weight: 700; }
        .inf .btn-inf-sec:hover { background: var(--a9); color: var(--a2); }

        /* Vacío */
        .inf .inf-vacio { text-align: center; padding: 40px 16px; color: #64748b; }
        .inf .inf-vacio .ico {
            width: 64px; height: 64px; margin: 0 auto 10px; border-radius: 50%; background: var(--a9); color: var(--a5);
            display: flex; align-items: center; justify-content: center; font-size: 30px;
        }
        .inf .inf-vacio b { display: block; color: var(--a2); font-size: 17px; margin-bottom: 2px; }

        /* Paginación */
        .inf .inf-pie { color: var(--a2); font-weight: 700; }
        .inf .inf-pag .btn { border: 1px solid var(--a4); color: var(--a4); background: #fff; font-weight: 700; }
        .inf .inf-pag .btn:hover:not(:disabled):not(.disabled) { background: var(--a9); }
        .inf .inf-pag .btn.disabled, .inf .inf-pag .btn:disabled { opacity: .55; }
    </style>

    <div class="inf">

        @if($error)
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        {{-- RESUMEN --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="inf-res">
                    <div class="ico"><i class="ti ti-files"></i></div>
                    <div>
                        <div class="t">Total de cotizaciones</div>
                        <div class="v">{{ $resumen['total'] }}</div>
                        <div class="s">Todas las registradas</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="inf-res">
                    <div class="ico"><i class="ti ti-calendar-month"></i></div>
                    <div>
                        <div class="t">Cotizaciones de este mes</div>
                        <div class="v">{{ $resumen['mes'] }}</div>
                        <div class="s">Del mes actual</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="inf-res">
                    <div class="ico"><i class="ti ti-cash"></i></div>
                    <div>
                        <div class="t">Monto total cotizado</div>
                        <div class="v">{{ number_format($resumen['monto'], 2) }} Bs</div>
                        <div class="s">Suma de todas las cotizaciones</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTROS --}}
        <div class="inf-filtros mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label">Buscar</label>
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                        <input type="text" class="form-control"
                               placeholder="Nombre, celular o N° de cotización"
                               wire:model.live.debounce.300ms="buscar">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Desde</label>
                    <input type="date" class="form-control" wire:model.live="desde">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">Hasta</label>
                    <input type="date" class="form-control" wire:model.live="hasta">
                </div>
                <div class="col-12 col-md-3">
                    <button type="button" class="btn btn-limpiar w-100" wire:click="limpiar">
                        <i class="ti ti-eraser me-1"></i> Limpiar
                    </button>
                </div>
            </div>
            <div class="inf-ayuda">
                <i class="ti ti-info-circle me-1"></i>
                La lista se actualiza sola mientras escribe o elige las fechas.
                @if($modo === 'cortes')
                    Use los botones de cada fila para abrir el PDF de cortes.
                @else
                    Use «Cliente» para abrir el PDF de la cotización.
                @endif
            </div>
        </div>

        {{-- TABLA --}}
        <div class="table-responsive inf-tabla">
            <table class="table table-vcenter card-table mb-0">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Celular</th>
                        <th class="text-end">Total (Bs)</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $c)
                        @php $totalBs = (float) ($c['total_bs'] ?? 0); @endphp
                        <tr wire:key="cot-{{ $modo }}-{{ $c['id_cotizacion'] }}">
                            <td class="fw-bold">{{ $c['id_cotizacion'] }}</td>
                            <td>{{ $c['fecha_texto'] }}</td>
                            <td>
                                {{ $limpiarNombre(trim(($c['clientes']['nombre'] ?? '') . ' ' . ($c['clientes']['apellido_paterno'] ?? '') . ' ' . ($c['clientes']['apellido_materno'] ?? ''))) }}
                            </td>
                            <td>{{ $c['clientes']['celular'] ?? '-' }}</td>
                            <td class="text-end {{ $totalBs <= 0 ? 'inf-cero' : '' }}"
                                @if($totalBs <= 0) title="Cotización sin total" @endif>{{ number_format($totalBs, 2) }}</td>
                            <td class="text-center">
                                <div class="btn-list justify-content-center flex-nowrap">
                                    @if($modo === 'cortes')
                                        <a href="{{ route('pdf.ic_perfiles_y_vidrios', ['cotizacion' => $c['id_cotizacion']]) }}"
                                           target="_blank" class="btn btn-inf btn-sm"
                                           title="Abrir el PDF de cortes de perfiles y vidrios">
                                            <i class="ti ti-ruler-measure me-1"></i> Cortes
                                        </a>
                                        <a href="{{ route('pdf.ic_perfiles', ['cotizacion' => $c['id_cotizacion']]) }}"
                                           target="_blank" class="btn btn-inf-sec btn-sm"
                                           title="Abrir solo el PDF de perfiles">
                                            <i class="ti ti-ruler-2 me-1"></i> Perfiles
                                        </a>
                                        <a href="{{ route('pdf.ic_vidrios', ['cotizacion' => $c['id_cotizacion']]) }}"
                                           target="_blank" class="btn btn-inf-sec btn-sm"
                                           title="Abrir solo el PDF de vidrios">
                                            <i class="ti ti-glass me-1"></i> Vidrios
                                        </a>
                                    @else
                                        <a href="{{ route('pdf.cotizacion_cliente', ['cotizacion' => $c['id_cotizacion']]) }}"
                                           target="_blank" class="btn btn-inf btn-sm"
                                           title="Abrir el PDF para entregar al cliente">
                                            <i class="ti ti-user me-1"></i> Cliente
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="inf-vacio">
                                    @if($resumen['total'] === 0)
                                        <div class="ico"><i class="ti ti-file-search"></i></div>
                                        <b>Aún no hay cotizaciones registradas</b>
                                        Cuando guarde una cotización, aparecerá aquí.
                                    @else
                                        <div class="ico"><i class="ti ti-search-off"></i></div>
                                        <b>No hay cotizaciones que coincidan</b>
                                        Pruebe con otro nombre o número, o presione «Limpiar» para ver todas.
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINACIÓN --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between mt-3 gap-2">
            <div class="inf-pie">
                {{ $filtradas }} {{ $filtradas === 1 ? 'resultado' : 'resultados' }}
            </div>

            @if($total_paginas > 1)
                <div class="btn-group inf-pag">
                    <button type="button" class="btn"
                            wire:click="irAPagina({{ $pagina_actual - 1 }})"
                            @if($pagina_actual <= 1) disabled @endif>
                        <i class="ti ti-chevron-left"></i> Anterior
                    </button>
                    <span class="btn disabled">
                        Página {{ $pagina_actual }} de {{ $total_paginas }}
                    </span>
                    <button type="button" class="btn"
                            wire:click="irAPagina({{ $pagina_actual + 1 }})"
                            @if($pagina_actual >= $total_paginas) disabled @endif>
                        Siguiente <i class="ti ti-chevron-right"></i>
                    </button>
                </div>
            @endif
        </div>

    </div>

</div>