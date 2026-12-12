<div wire:poll.visible.60s="recargar">

    <style>
        .seg { --a1:#091d3e; --a2:#102f65; --a3:#17418b; --a4:#1e52a5; --a5:#2563bd; --a7:#8ac9ed; --a8:#d4e6f7; --a9:#eaf3fc; --a10:#f6fafe; }

        /* Tarjetas (tambien son filtros) */
        .seg .kpi {
            width: 100%; height: 100%; text-align: left; display: flex; align-items: center; gap: 14px; background: #fff;
            border: 1px solid var(--a7); border-left: 5px solid var(--a5); border-radius: 12px; padding: 14px 16px; cursor: pointer;
            transition: box-shadow .15s, background .15s;
        }
        .seg .kpi:hover { box-shadow: 0 4px 12px rgba(16, 47, 101, .15); }
        .seg .kpi.activo { background: var(--a9); box-shadow: 0 0 0 2px var(--a4); }
        .seg .kpi.pend { border-left-color: #d97706; }
        .seg .kpi.urg { border-left-color: #c0392b; }
        .seg .kpi.ok { border-left-color: #1e8e5a; }
        .seg .kpi .ico {
            width: 46px; height: 46px; border-radius: 12px; background: var(--a9); color: var(--a4);
            display: flex; align-items: center; justify-content: center; font-size: 23px; flex: 0 0 auto;
        }
        .seg .kpi.pend .ico { background: #fff4e0; color: #b45309; }
        .seg .kpi.urg .ico { background: #fdecea; color: #c0392b; }
        .seg .kpi.ok .ico { background: #e8f7ef; color: #1e8e5a; }
        .seg .kpi .t { font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: var(--a3); font-weight: 700; }
        .seg .kpi .v { font-size: 26px; font-weight: 800; color: var(--a1); line-height: 1.1; }
        .seg .kpi .s { font-size: 12px; color: #64748b; }

        /* Avance */
        .seg .avance { background: #fff; border: 1px solid var(--a8); border-radius: 12px; padding: 12px 16px; }
        .seg .avance .top { display: flex; justify-content: space-between; color: var(--a2); font-weight: 700; margin-bottom: 6px; }
        .seg .barra { height: 12px; border-radius: 999px; background: var(--a8); overflow: hidden; }
        .seg .barra > div { height: 100%; background: linear-gradient(90deg, var(--a4), #1e8e5a); border-radius: 999px; transition: width .4s; }

        /* Filtros */
        .seg .seg-filtros { background: var(--a10); border: 1px solid var(--a8); border-radius: 12px; padding: 14px 16px; }
        .seg .seg-filtros .form-control { border: 1px solid var(--a7); border-radius: 8px; }
        .seg .seg-filtros .form-control:focus { border-color: var(--a5); box-shadow: 0 0 0 3px var(--a8); }
        .seg .btn-sec { background: #fff; border: 1px solid var(--a4); color: var(--a4); font-weight: 700; border-radius: 8px; }
        .seg .btn-sec:hover { background: var(--a9); color: var(--a2); }
        .seg .seg-ayuda { color: #64748b; font-size: 13px; margin-top: 10px; }

        /* Tabla */
        .seg .seg-tabla { border: 1px solid var(--a7); border-radius: 12px; overflow: hidden; }
        .seg .seg-tabla table { font-size: 15px; }
        .seg .seg-tabla thead th {
            background: var(--a2); color: #fff; font-size: 13px; text-transform: uppercase; letter-spacing: .4px;
            border: 0; padding: 15px 18px; white-space: nowrap;
        }
        .seg .seg-tabla tbody td { padding: 14px 18px; border-bottom: 1px solid var(--a8); vertical-align: middle; }
        .seg .seg-tabla tbody tr:nth-child(even) td { background: var(--a10); }
        .seg .seg-tabla tbody tr:hover td { background: var(--a9); }
        .seg .seg-tabla thead th,
        .seg .seg-tabla tbody td { border-right: 1px solid var(--a8); }
        .seg .seg-tabla thead th { border-right-color: var(--a4); }
        .seg .seg-tabla thead th:last-child,
        .seg .seg-tabla tbody td:last-child { border-right: 0; }
        .seg .c-num { width: 70px; font-weight: 800; color: var(--a2); }
        .seg .c-total { text-align: right; white-space: nowrap; font-weight: 700; }
        .seg .c-prio { width: 130px; text-align: center; }
        .seg .c-est { width: 210px; text-align: center; }
        .seg .c-con { width: 200px; text-align: center; white-space: nowrap; }
        .seg .cli-n { font-weight: 700; color: var(--a1); }
        .seg .sub { font-size: 12px; color: #64748b; margin-top: 2px; }

        /* Prioridad automatica */
        .seg .prio { display: inline-block; font-weight: 800; font-size: 13px; border-radius: 999px; padding: 4px 12px; }
        .seg .prio.urgente { background: #fdecea; color: #c0392b; }
        .seg .prio.atencion { background: #fff4e0; color: #b45309; }
        .seg .prio.reciente { background: var(--a9); color: var(--a4); }
        .seg .prio.ok { background: #e8f7ef; color: #1e8e5a; }

        /* Estado: interruptor con casilla */
        .seg .sw { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; margin: 0; user-select: none; }
        .seg .sw-in { position: absolute; opacity: 0; width: 0; height: 0; }
        .seg .sw-track {
            position: relative; width: 50px; height: 28px; border-radius: 999px; background: #f5c77e;
            border: 2px solid #d97706; transition: background .2s, border-color .2s; flex: 0 0 auto;
        }
        .seg .sw-knob {
            position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; border-radius: 50%; background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .35); transition: transform .2s;
            display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 900; color: #fff;
        }
        .seg .sw-in:checked + .sw-track { background: #1e8e5a; border-color: #17724a; }
        .seg .sw-in:checked + .sw-track .sw-knob { transform: translateX(22px); color: #1e8e5a; }
        .seg .sw-in:focus-visible + .sw-track { box-shadow: 0 0 0 3px var(--a8); }
        .seg .sw-in:disabled + .sw-track { opacity: .6; }
        .seg .sw-text { font-weight: 800; min-width: 92px; text-align: left; }
        .seg .sw-text.pend { color: #b45309; }
        .seg .sw-text.ok { color: #1e8e5a; }

        /* Contactar */
        .seg .contactar { display: inline-flex; gap: 6px; }
        .seg .btn-wa { background: #1e8e5a; border-color: #1e8e5a; color: #fff; font-weight: 700; border-radius: 8px; padding: 6px 12px; }
        .seg .btn-wa:hover { background: #17724a; border-color: #17724a; color: #fff; }
        .seg .btn-ll { background: #fff; border: 1px solid var(--a4); color: var(--a4); font-weight: 700; border-radius: 8px; padding: 6px 12px; }
        .seg .btn-ll:hover { background: var(--a9); color: var(--a2); }
        .seg .btn-off { background: #f1f5f9; border: 1px solid #cbd5e1; color: #94a3b8; font-weight: 600; border-radius: 8px; padding: 6px 12px; cursor: not-allowed; }

        /* Vacio */
        .seg .seg-vacio { text-align: center; padding: 44px 16px; color: #64748b; }
        .seg .seg-vacio .ico {
            width: 68px; height: 68px; margin: 0 auto 10px; border-radius: 50%; background: var(--a9); color: var(--a5);
            display: flex; align-items: center; justify-content: center; font-size: 32px;
        }
        .seg .seg-vacio b { display: block; color: var(--a2); font-size: 17px; margin-bottom: 2px; }
    </style>

    <div class="seg">

        @if ($error)
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        @if ($mensaje)
            <div class="alert alert-success">{{ $mensaje }}</div>
        @endif

        @if ($sin_tabla)
            <div class="alert alert-warning">
                Falta crear la tabla del seguimiento. Ejecute <b>php artisan migrate</b> en el proyecto.
            </div>
        @endif

        {{-- TARJETAS (cada una filtra la lista) --}}
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg-3">
                <button type="button" class="kpi {{ $estado === 'todos' ? 'activo' : '' }}" wire:click="filtrarEstado('todos')">
                    <div class="ico"><i class="ti ti-users"></i></div>
                    <div>
                        <div class="t">Todos</div>
                        <div class="v">{{ $total }}</div>
                        <div class="s">Una fila por cotización</div>
                    </div>
                </button>
            </div>
            <div class="col-6 col-lg-3">
                <button type="button" class="kpi pend {{ $estado === 'pendientes' ? 'activo' : '' }}" wire:click="filtrarEstado('pendientes')">
                    <div class="ico"><i class="ti ti-clock"></i></div>
                    <div>
                        <div class="t">Pendientes</div>
                        <div class="v">{{ $n_pendientes }}</div>
                        <div class="s">Aún sin contactar</div>
                    </div>
                </button>
            </div>
            <div class="col-6 col-lg-3">
                <button type="button" class="kpi urg {{ $estado === 'urgentes' ? 'activo' : '' }}" wire:click="filtrarEstado('urgentes')">
                    <div class="ico"><i class="ti ti-alert-triangle"></i></div>
                    <div>
                        <div class="t">Urgentes</div>
                        <div class="v">{{ $n_urgentes }}</div>
                        <div class="s">{{ $dias_urgente }} o más días sin contactar</div>
                    </div>
                </button>
            </div>
            <div class="col-6 col-lg-3">
                <button type="button" class="kpi ok {{ $estado === 'contactados' ? 'activo' : '' }}" wire:click="filtrarEstado('contactados')">
                    <div class="ico"><i class="ti ti-circle-check"></i></div>
                    <div>
                        <div class="t">Contactados</div>
                        <div class="v">{{ $n_contactados }}</div>
                        <div class="s">Ya coordinados</div>
                    </div>
                </button>
            </div>
        </div>

        {{-- AVANCE --}}
        <div class="avance mb-3">
            <div class="top">
                <span>Avance del seguimiento</span>
                <span>{{ $n_contactados }} de {{ $total }} contactados ({{ $porcentaje }}%)</span>
            </div>
            <div class="barra"><div style="width: {{ $porcentaje }}%"></div></div>
        </div>

        {{-- BUSCADOR --}}
        <div class="seg-filtros mb-3">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                        <input type="text" class="form-control"
                               placeholder="Buscar por nombre, celular o N° de cotización"
                               wire:model.live.debounce.300ms="buscar">
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <button type="button" class="btn btn-sec w-100" wire:click="limpiar">
                        <i class="ti ti-eraser me-1"></i> Limpiar
                    </button>
                </div>
                <div class="col-6 col-lg-3">
                    <button type="button" class="btn btn-sec w-100" wire:click="recargar" wire:loading.attr="disabled" wire:target="recargar">
                        <i class="ti ti-refresh me-1"></i> Actualizar lista
                    </button>
                </div>
                <div class="col-12 col-lg-2">
                    <a href="{{ route('seguimiento.imprimir', ['estado' => $estado, 'buscar' => $buscar]) }}"
                       target="_blank"
                       class="btn btn-sec w-100">
                        <i class="ti ti-printer me-1"></i> Imprimir
                    </a>
                </div>
            </div>

            <div class="seg-ayuda">
                <i class="ti ti-info-circle me-1"></i>
                Prioridad automática: <b>Reciente</b> (0 a {{ $dias_atencion - 1 }} días), <b>Atención</b> ({{ $dias_atencion }} a {{ $dias_urgente - 1 }} días)
                y <b>Urgente</b> ({{ $dias_urgente }} o más días sin contactar).
                Cuando se comunique con un cliente, <b>active el interruptor</b> de la columna Estado para pasarlo a <b>Contactado</b>.
                La lista se actualiza sola cada minuto.
            </div>
        </div>

        {{-- TABLA --}}
        <div class="table-responsive seg-tabla">
            <table class="table table-vcenter mb-0">
                <thead>
                    <tr>
                        <th class="c-num">N°</th>
                        <th>Cliente</th>
                        <th>Cotizada</th>
                        <th class="text-end">Total Bs</th>
                        <th class="c-prio">Prioridad</th>
                        <th class="c-est">Estado</th>
                        <th class="c-con">Contactar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lista as $f)
                        <tr wire:key="seg-{{ $f['id'] }}">
                            <td class="c-num">{{ $f['id'] }}</td>

                            <td>
                                <div class="cli-n">{{ $f['cliente'] }}</div>
                                <div class="sub"><i class="ti ti-phone me-1"></i>{{ $f['celular'] !== '' ? $f['celular'] : '-' }}</div>
                            </td>

                            <td>
                                {{ $f['fecha_texto'] }}
                                <div class="sub">{{ $f['dias_texto'] }}</div>
                            </td>

                            <td class="c-total">{{ number_format($f['total'], 2, ',', '.') }}</td>

                            <td class="c-prio">
                                <span class="prio {{ $f['nivel'] }}">
                                    @if ($f['nivel'] === 'urgente') Urgente
                                    @elseif ($f['nivel'] === 'atencion') Atención
                                    @elseif ($f['nivel'] === 'reciente') Reciente
                                    @else Atendido
                                    @endif
                                </span>
                            </td>

                            <td class="c-est">
                                <label class="sw" title="Active el interruptor cuando ya se comunicó con el cliente">
                                    <input type="checkbox" class="sw-in"
                                           @checked($f['contactado'])
                                           wire:click="alternar({{ $f['id'] }})"
                                           wire:loading.attr="disabled">
                                    <span class="sw-track"><span class="sw-knob">{{ $f['contactado'] ? '✓' : '' }}</span></span>
                                    @if ($f['contactado'])
                                        <span class="sw-text ok">Contactado</span>
                                    @else
                                        <span class="sw-text pend">Pendiente</span>
                                    @endif
                                </label>
                                @if ($f['contactado'] && $f['contactado_texto'] !== '')
                                    <div class="sub">{{ $f['contactado_texto'] }}</div>
                                @endif
                            </td>

                            <td class="c-con">
                                @if ($f['whatsapp'])
                                    <div class="contactar">
                                        <a href="{{ $f['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-wa"
                                           title="Abrir WhatsApp con el mensaje ya escrito">
                                            <i class="ti ti-brand-whatsapp me-1"></i> WhatsApp
                                        </a>
                                        <a href="{{ $f['llamar'] }}" class="btn btn-sm btn-ll" title="Llamar al cliente">
                                            <i class="ti ti-phone"></i>
                                        </a>
                                    </div>
                                @else
                                    <span class="btn btn-sm btn-off" title="El celular no es válido (se necesitan 8 dígitos)">
                                        Sin número válido
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="seg-vacio">
                                    @if ($total === 0)
                                        <div class="ico"><i class="ti ti-users"></i></div>
                                        <b>Aún no hay clientes para dar seguimiento</b>
                                        Cuando guarde una cotización, aparecerá aquí.
                                    @elseif ($estado === 'urgentes')
                                        <div class="ico"><i class="ti ti-circle-check"></i></div>
                                        <b>No hay clientes urgentes</b>
                                        Todo está al día.
                                    @else
                                        <div class="ico"><i class="ti ti-search-off"></i></div>
                                        <b>No hay resultados</b>
                                        Pruebe con otro nombre o presione «Limpiar» para ver todos.
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($restantes > 0)
            <div class="text-center mt-3">
                <button type="button" class="btn btn-sec" wire:click="verMas">
                    <i class="ti ti-chevrons-down me-1"></i> Mostrar más ({{ $restantes }} restantes)
                </button>
            </div>
        @endif

    </div>

</div>