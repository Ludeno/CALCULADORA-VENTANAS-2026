<div>
  @php
    $f = fn ($n, $d = 2) => number_format((float) $n, $d, ',', '.');
    $dec = fn ($u) => $u === 'pza' ? 0 : 2;
    $limpiar = fn ($t) => trim(preg_replace('/(\s+-)+\s*$/u', '', (string) $t)) ?: '-';
  @endphp

  <style>
.sol { --a1: #091d3e; --a2: #102f65; --a3: #17418b; --a4: #1e52a5; --a5: #2563bd; --a6: #468ed4; --a7: #8ac9ed; --a8: #d4e6f7; --a9: #eaf3fc; --a10: #f6fafe; }
.sol .sol-card { border: 1px solid var(--a7); border-radius: 12px; overflow: hidden; }
.sol .sol-head { background: linear-gradient(90deg, var(--a2), var(--a4)); color: #fff; padding: 14px 20px; }
.sol .sol-head h3 { margin: 0; font-size: 18px; font-weight: 800; letter-spacing: .3px; }
.sol .sol-head small { color: var(--a8); }
.sol table.sol-lista thead th { background: var(--a9); color: var(--a2); font-size: 13px; text-transform: uppercase; letter-spacing: .4px; border-bottom: 2px solid var(--a7); }
.sol table.sol-lista tbody tr:hover { background: var(--a10); }
.sol .sol-cero { color: #b45309; font-weight: 700; }
.sol .btn-sol { background: var(--a4); border-color: var(--a4); color: #fff; font-weight: 700; }
.sol .btn-sol:hover { background: var(--a2); border-color: var(--a2); color: #fff; }
.sol .btn-sol-sec { background: #fff; border: 1px solid var(--a4); color: var(--a4); font-weight: 700; }
.sol .btn-sol-sec:hover { background: var(--a9); color: var(--a2); }
.sol .sol-dato { background: var(--a10); border: 1px solid var(--a8); border-left: 4px solid var(--a5); border-radius: 8px; padding: 8px 12px; }
.sol .sol-dato .t { font-size: 12px; text-transform: uppercase; color: var(--a3); font-weight: 700; }
.sol .sol-dato .v { font-size: 16px; font-weight: 800; color: var(--a1); }
.sol .sol-total { border-radius: 10px; padding: 12px 16px; color: #fff; text-align: center; }
.sol .sol-total .t { font-size: 12px; text-transform: uppercase; opacity: .9; font-weight: 700; }
.sol .sol-total .v { font-size: 22px; font-weight: 800; }
.sol .sol-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
.sol .sol-tab { padding: 8px 16px; border-radius: 8px; border: 1px solid var(--a4); background: #fff; color: var(--a4); font-weight: 700; cursor: pointer; }
.sol .sol-tab.activa { background: var(--a4); color: #fff; }
.sol .sol-tab:disabled { opacity: .55; cursor: not-allowed; }
.xl-wrap { overflow-x: auto; }
.xl-title { font-size: 24px; font-weight: 800; text-align: center; color: #102f65; margin: 6px 0 4px; }
.xl-lema { text-align: center; color: #64748b; margin-bottom: 16px; font-size: 14px; }
.xl-sub { font-size: 17px; font-weight: 800; color: #102f65; margin: 22px 0 8px; padding-left: 10px; border-left: 5px solid #2563bd; }
.xl-sub small { font-weight: 600; color: #64748b; font-size: 13px; }
table.xl { width: 100%; border-collapse: collapse; font-size: 14px; color: #0f172a; background: #fff; }
table.xl th, table.xl td { border: 1px solid #8ac9ed; padding: 5px 9px; white-space: nowrap; }
table.xl thead th { background: #102f65; color: #fff; font-weight: 700; }
table.xl .azul-n { background: #2563bd; width: 14px; padding: 0; }
table.xl .grupo-acc th { background: #17418b; }
table.xl .grupo-perf th { background: #102f65; }
table.xl tbody tr:nth-child(even) td { background-color: #f6fafe; }
table.xl tbody tr.grupo td { background-color: #d4e6f7; color: #102f65; font-weight: 800; }
table.xl tbody tr.grupo td.azul-n { background-color: #2563bd; }
table.xl .n { width: 34px; text-align: center; color: #64748b; }
table.xl .num { text-align: right; font-variant-numeric: tabular-nums; }
table.xl tbody tr.sumario td { background-color: #eaf3fc; font-weight: 800; color: #102f65; }
table.xl tbody tr.vacio td { text-align: center; color: #64748b; font-style: italic; }
table.xl-totales { width: 380px; max-width: 100%; margin: 24px auto 0; }
table.xl-totales td { font-weight: 700; }
table.xl-totales tbody tr.final td { background-color: #102f65; color: #fff; font-size: 16px; }
.sol .xl-ventana { border: 1px solid #8ac9ed; border-radius: 10px; padding: 14px; margin-bottom: 24px; }
.sol .chip { display: inline-block; background: #d4e6f7; color: #102f65; border-radius: 999px; padding: 2px 10px; font-size: 13px; font-weight: 700; margin: 2px 4px 2px 0; }
@media print {
  .d-print-none { display: none !important; }
  .xl-wrap { overflow: visible; }
  table.xl { font-size: 11px; }
  table.xl th, table.xl td { padding: 2px 4px; }
  .xl-ventana { page-break-inside: avoid; }
  .sol, .sol * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  .sol .sol-card { border: 0; }
}
  </style>

  <div class="sol">
    @if (!$id_seleccionada)
      <div class="sol-card shadow-sm mb-3 d-print-none bg-white">
        <div class="sol-head">
          <h3><i class="ti ti-clipboard-list me-2"></i>Elija una cotización</h3>
          <small>Busque la cotización y presione «Ver solicitud» para ver el material que necesita.</small>
        </div>

        <div class="p-4">
          <div class="row g-2 align-items-end mb-3">
            <div class="col-md-8">
              <label class="form-label fw-bold">Buscar cotización</label>
              <input
                type="text"
                class="form-control"
                placeholder="Cliente, celular o N° de cotización"
                wire:model.live.debounce.300ms="buscar"
              >
            </div>
            <div class="col-md-4">
              <button type="button" class="btn btn-sol-sec w-100" wire:click="$set('buscar', '')">
                <i class="ti ti-x me-1"></i> Limpiar
              </button>
            </div>
          </div>

          @if ($error)
            <div class="alert alert-danger mb-3">{{ $error }}</div>
          @endif

          <div class="table-responsive">
            <table class="table table-vcenter sol-lista mb-0">
              <thead>
                <tr>
                  <th>N°</th>
                  <th>Fecha</th>
                  <th>Cliente</th>
                  <th>Celular</th>
                  <th class="text-end">Total Bs</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($items as $c)
                  <tr wire:key="sol-{{ $c['id_cotizacion'] }}">
                    <td class="fw-bold">{{ $c['id_cotizacion'] }}</td>
                    <td>{{ $c['fecha_texto'] }}</td>
                    <td>{{ $limpiar($c['cliente_texto']) }}</td>
                    <td>{{ $c['clientes']['celular'] ?? '-' }}</td>
                    <td
                      class="text-end {{ (float) ($c['total_bs'] ?? 0) <= 0 ? 'sol-cero' : '' }}"
                      @if ((float) ($c['total_bs'] ?? 0) <= 0) title="Cotización sin total" @endif
                    >
                      {{ $f($c['total_bs'] ?? 0) }}
                    </td>
                    <td class="text-end">
                      <button
                        type="button"
                        class="btn btn-sol btn-sm"
                        wire:click="seleccionar({{ $c['id_cotizacion'] }})"
                        wire:loading.attr="disabled"
                      >
                        <i class="ti ti-clipboard-list me-1"></i>
                        Ver solicitud
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                      No hay cotizaciones para mostrar.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="text-muted small mt-2">
            @if ($total_filtradas > 8)
              Se muestran 8 de {{ $total_filtradas }} cotizaciones. Use el buscador para encontrar otra.
            @else
              {{ $total_filtradas }} {{ $total_filtradas == 1 ? 'cotización' : 'cotizaciones' }}.
            @endif
          </div>

          <div wire:loading wire:target="seleccionar" class="text-muted mt-2">
            Cargando solicitud...
          </div>
        </div>
      </div>
    @endif

    @if ($id_seleccionada)
      <div class="sol-card shadow-sm bg-white">
        <div class="p-4">
          <div class="d-print-none d-flex flex-wrap align-items-center gap-2 mb-3">
            <button type="button" class="btn btn-sol-sec" wire:click="cerrar">
              <i class="ti ti-arrow-left me-1"></i> Volver a la lista
            </button>

            <div class="sol-tabs ms-2">
              <button
                type="button"
                class="sol-tab {{ $vista === 'solicitud' ? 'activa' : '' }}"
                wire:click="$set('vista', 'solicitud')"
                wire:loading.attr="disabled"
                @disabled($pendienteVidrio)
              >
                <i class="ti ti-list-details me-1"></i> Resumen de material
              </button>
              <button
                type="button"
                class="sol-tab {{ $vista === 'construccion' ? 'activa' : '' }}"
                wire:click="$set('vista', 'construccion')"
                wire:loading.attr="disabled"
                @disabled($pendienteVidrio)
              >
                <i class="ti ti-layout-grid me-1"></i> Detalle por ventana
              </button>
            </div>

            <button
              type="button"
              class="btn btn-sol ms-auto"
              onclick="window.print()"
              wire:loading.attr="disabled"
              @disabled($pendienteVidrio)
            >
              <i class="ti ti-printer me-1"></i> Imprimir
            </button>
          </div>

          @if ($error)
            <div class="alert alert-danger d-print-none" role="alert">{{ $error }}</div>
          @endif

          @if ($vidriosPendientes)
            <div class="sol-dato mb-3 d-print-none">
              <h4 class="mb-2">Vidrio para calcular los precios vigentes</h4>

              <p class="text-muted mb-3">
                Seleccione el vidrio del catálogo que corresponde a cada ventana.
                La elección se aplica a esta solicitud de material; conserva las medidas y la cotización guardada.
              </p>

              @foreach ($vidriosPendientes as $pendiente)
                <div
                  class="row g-2 align-items-end mb-3"
                  wire:key="sol-vidrio-{{ $id_seleccionada }}-{{ $pendiente['id_ventana'] }}"
                >
                  <div class="col-md-5">
                    <div class="fw-bold">
                      Ventana {{ $pendiente['n'] }} · Cantidad {{ $f($pendiente['cantidad'], 0) }}
                    </div>
                    <div class="text-muted">
                      Vidrio guardado: {{ $pendiente['tipo_original'] }}
                    </div>
                  </div>

                  <div class="col-md-7">
                    <label class="form-label" for="sol-vidrio-{{ $pendiente['id_ventana'] }}">
                      Vidrio del catálogo vigente
                    </label>

                    <select
                      class="form-select"
                      id="sol-vidrio-{{ $pendiente['id_ventana'] }}"
                      wire:model.live="vidriosElegidos.{{ $pendiente['id_ventana'] }}"
                      wire:loading.attr="disabled"
                    >
                      <option value="">Seleccione un vidrio</option>

                      @foreach ($opcionesVidrio as $opcion)
                        <option value="{{ $opcion['id'] }}">
                          {{ $opcion['nombre'] }} · Bs {{ $f($opcion['precio_m2'], 4) }} / m²
                        </option>
                      @endforeach
                    </select>

                    @error('vidriosElegidos.' . $pendiente['id_ventana'])
                      <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              @endforeach

              @if ($pendienteVidrio)
                <p class="text-muted small mb-2">
                  Aplique la selección para mostrar los costos con los precios vigentes.
                </p>
              @else
                <p class="text-muted small mb-2">
                  Los resultados usan los vidrios seleccionados y sus precios vigentes.
                </p>
              @endif

              <button
                type="button"
                class="btn btn-sol"
                wire:click="aplicarVidrios"
                wire:loading.attr="disabled"
                @disabled(empty($opcionesVidrio))
              >
                <i class="ti ti-calculator me-1"></i> Aplicar precios vigentes
              </button>

              <span
                class="text-muted small ms-2"
                wire:loading
                wire:target="aplicarVidrios"
              >
                Calculando materiales...
              </span>
            </div>
          @endif

          @if (!$pendienteVidrio)
            @if ($aviso)
              <div class="alert alert-warning">{{ $aviso }}</div>
            @endif

            <div class="row g-2 mb-4">
              <div class="col-6 col-md-2">
                <div class="sol-dato">
                  <div class="t">Cotización</div>
                  <div class="v">N° {{ $cabecera['id'] ?? '' }}</div>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="sol-dato">
                  <div class="t">Cliente</div>
                  <div class="v">{{ $limpiar($cabecera['cliente'] ?? '-') }}</div>
                </div>
              </div>
              <div class="col-6 col-md-4">
                <div class="sol-dato">
                  <div class="t">Fecha</div>
                  <div class="v">{{ $cabecera['fecha'] ?? '' }}</div>
                </div>
              </div>
              <div class="col-6 col-md-2">
                <div class="sol-dato">
                  <div class="t">Ventanas</div>
                  <div class="v">{{ $cabecera['nro_ventanas'] ?? 0 }}</div>
                </div>
              </div>
            </div>

            @if ($vista === 'solicitud')
              <div class="xl-title">SOLICITUD DE MATERIAL</div>
              <div class="xl-lema">
                Material total que se necesita para todas las ventanas de la cotización.<br>
                Costos de material calculados con los precios vigentes del catálogo.
              </div>

              <div class="row g-2 mb-2">
                <div class="col-12 col-md-4">
                  <div class="sol-total" style="background:#17418b">
                    <div class="t">Total perfiles y vidrio</div>
                    <div class="v">Bs {{ $f($totales['perfiles'] ?? 0) }}</div>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="sol-total" style="background:#2563bd">
                    <div class="t">Total accesorios</div>
                    <div class="v">Bs {{ $f($totales['accesorios'] ?? 0) }}</div>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="sol-total" style="background:#091d3e">
                    <div class="t">Total general</div>
                    <div class="v">Bs {{ $f($totales['general'] ?? 0) }}</div>
                  </div>
                </div>
              </div>

              <div class="xl-sub">Perfiles <small>(cantidad y costo)</small></div>

              <div class="xl-wrap">
                <table class="xl">
                  <thead>
                    <tr class="grupo-perf">
                      <th class="azul-n"></th>
                      <th>PERFILES</th>
                      <th class="num">Cantidad total</th>
                      <th>Unidad</th>
                      <th class="num">Costo en Bs</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="grupo">
                      <td class="azul-n"></td>
                      <td colspan="4">PARA EL MARCO</td>
                    </tr>

                    @forelse ($perfiles['marco'] ?? [] as $r)
                      <tr>
                        <td class="n">{{ $r['n'] }}</td>
                        <td>{{ $r['etiqueta'] }}</td>
                        <td class="num">{{ $f($r['cant']) }}</td>
                        <td>{{ $r['unidad'] }}</td>
                        <td class="num">{{ $f($r['bs']) }}</td>
                      </tr>
                    @empty
                      <tr class="vacio">
                        <td colspan="5">Sin perfiles de marco</td>
                      </tr>
                    @endforelse

                    <tr class="grupo">
                      <td class="azul-n"></td>
                      <td colspan="4">PARA LA HOJA O PAÑO</td>
                    </tr>

                    @forelse ($perfiles['hoja'] ?? [] as $r)
                      <tr>
                        <td class="n">{{ $r['n'] }}</td>
                        <td>{{ $r['etiqueta'] }}</td>
                        <td class="num">{{ $f($r['cant']) }}</td>
                        <td>{{ $r['unidad'] }}</td>
                        <td class="num">{{ $f($r['bs']) }}</td>
                      </tr>
                    @empty
                      <tr class="vacio">
                        <td colspan="5">Sin perfiles de hoja o paño</td>
                      </tr>
                    @endforelse

                    <tr class="grupo">
                      <td class="azul-n"></td>
                      <td colspan="4">PARA EL VIDRIO</td>
                    </tr>

                    @if ($vidrio)
                      <tr>
                        <td class="n">{{ $vidrio['n'] }}</td>
                        <td>{{ $vidrio['etiqueta'] }}</td>
                        <td class="num">{{ $f($vidrio['cant']) }}</td>
                        <td>{{ $vidrio['unidad'] }}</td>
                        <td class="num">{{ $f($vidrio['bs']) }}</td>
                      </tr>
                    @else
                      <tr class="vacio">
                        <td colspan="5">Sin vidrio</td>
                      </tr>
                    @endif

                    <tr class="sumario">
                      <td></td>
                      <td colspan="3">TOTAL PERFILES Y VIDRIO</td>
                      <td class="num">{{ $f($totales['perfiles'] ?? 0) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="xl-sub">Accesorios <small>(cantidad y costo)</small></div>

              <div class="xl-wrap">
                <table class="xl">
                  <thead>
                    <tr class="grupo-acc">
                      <th class="azul-n"></th>
                      <th>ACCESORIOS</th>
                      <th class="num">Cantidad total</th>
                      <th>Unidad</th>
                      <th class="num">Costo en Bs</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($accesorios as $r)
                      <tr>
                        <td class="n">{{ $r['n'] }}</td>
                        <td>{{ $r['etiqueta'] }}</td>
                        <td class="num">{{ $f($r['cant'], $dec($r['unidad'])) }}</td>
                        <td>{{ $r['unidad'] }}</td>
                        <td class="num">{{ $f($r['bs']) }}</td>
                      </tr>
                    @empty
                      <tr class="vacio">
                        <td colspan="5">Sin accesorios</td>
                      </tr>
                    @endforelse

                    <tr>
                      <td class="n">{{ count($accesorios) + 1 }}</td>
                      <td>Cantidad de Hojas</td>
                      <td class="num">{{ $f($totales['hojas'] ?? 0, 0) }}</td>
                      <td></td>
                      <td></td>
                    </tr>

                    <tr class="sumario">
                      <td></td>
                      <td colspan="3">TOTAL ACCESORIOS</td>
                      <td class="num">{{ $f($totales['accesorios'] ?? 0) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <table class="xl xl-totales">
                <tbody>
                  <tr class="grupo">
                    <td colspan="2">RESUMEN DE COSTO EN Bs</td>
                  </tr>
                  <tr>
                    <td>TOTAL PERFILES Y VIDRIO</td>
                    <td class="num">{{ $f($totales['perfiles'] ?? 0) }}</td>
                  </tr>
                  <tr>
                    <td>TOTAL ACCESORIOS</td>
                    <td class="num">{{ $f($totales['accesorios'] ?? 0) }}</td>
                  </tr>
                  <tr class="final">
                    <td>TOTAL GENERAL</td>
                    <td class="num">{{ $f($totales['general'] ?? 0) }}</td>
                  </tr>
                </tbody>
              </table>
            @endif

            @if ($vista === 'construccion')
              <div class="xl-title">CONSTRUCCIÓN DE VENTANA CORREDIZA</div>
              <div class="xl-lema">Medidas y cortes de cada ventana de la cotización.</div>

              @foreach ($ventanas as $w)
                <div class="xl-ventana" wire:key="ven-{{ $w['n'] }}">
                  <div class="mb-2">
                    <span class="fw-bold fs-3" style="color:#102f65">Ventana {{ $w['n'] }}</span>
                    <div>
                      <span class="chip">{{ $f($w['alto']) }} x {{ $f($w['ancho']) }} cm</span>
                      <span class="chip">Línea {{ $w['linea'] }}</span>
                      <span class="chip">{{ $f($w['hojas'], 0) }} hojas</span>
                      <span class="chip">Cantidad {{ $f($w['cantidad'], 0) }}</span>
                      <span class="chip">Vidrio: {{ $w['tipo_vidrio'] }}</span>
                    </div>
                  </div>

                  <div class="xl-wrap">
                    <table class="xl">
                      <thead>
                        <tr class="grupo-perf">
                          <th class="azul-n"></th>
                          <th>PERFILERIA</th>
                          <th class="num">Longitud (cm)</th>
                          <th class="num">Descuento (cm)</th>
                          <th class="num">Longitud final (cm)</th>
                          <th class="num">Cantidad Pza</th>
                          <th class="num">Cantidad de Perfil</th>
                          <th>Unidad</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="grupo">
                          <td class="azul-n"></td>
                          <td colspan="7">PARA EL MARCO</td>
                        </tr>

                        @foreach ($w['perfiles']['marco'] as $r)
                          <tr>
                            <td class="n">{{ $r['n'] }}</td>
                            <td>{{ $r['etiqueta'] }}</td>
                            <td class="num">{{ $f($r['longitud']) }}</td>
                            <td class="num">{{ $f($r['descuento']) }}</td>
                            <td class="num">{{ $f($r['final']) }}</td>
                            <td class="num">{{ $f($r['pzas'], 0) }}</td>
                            <td class="num">{{ $f($r['total']) }}</td>
                            <td>{{ $r['unidad'] }}</td>
                          </tr>
                        @endforeach

                        <tr class="grupo">
                          <td class="azul-n"></td>
                          <td colspan="7">PARA LA HOJA O PAÑO</td>
                        </tr>

                        @foreach ($w['perfiles']['hoja'] as $r)
                          <tr>
                            <td class="n">{{ $r['n'] }}</td>
                            <td>{{ $r['etiqueta'] }}</td>
                            <td class="num">{{ $f($r['longitud']) }}</td>
                            <td class="num">{{ $f($r['descuento']) }}</td>
                            <td class="num">{{ $f($r['final']) }}</td>
                            <td class="num">{{ $f($r['pzas'], 0) }}</td>
                            <td class="num">{{ $f($r['total']) }}</td>
                            <td>{{ $r['unidad'] }}</td>
                          </tr>
                        @endforeach

                        <tr class="sumario">
                          <td></td><td></td><td></td><td></td><td></td>
                          <td>TOTAL LIN.</td>
                          <td class="num">{{ $f($w['total_lin']) }}</td>
                          <td>cm</td>
                        </tr>
                        <tr class="sumario">
                          <td></td><td></td><td></td><td></td><td></td>
                          <td>TOTAL CANT.</td>
                          <td class="num">{{ $f($w['total_barras']) }}</td>
                          <td>barras</td>
                        </tr>

                        <tr class="grupo">
                          <td class="azul-n"></td>
                          <td>PARA EL VIDRIO</td>
                          <td></td>
                          <td></td>
                          <td class="num">Alto(cm)</td>
                          <td class="num">Ancho(cm)</td>
                          <td class="num">Cantidad(Pza)</td>
                          <td class="num">Area(m2)</td>
                        </tr>
                        <tr>
                          <td class="n">8</td>
                          <td>Vidrio</td>
                          <td class="num">{{ $f($w['vidrio']['longitud']) }}</td>
                          <td class="num">{{ $f($w['vidrio']['descuento']) }}</td>
                          <td class="num">{{ $f($w['vidrio']['alto']) }}</td>
                          <td class="num">{{ $f($w['vidrio']['ancho']) }}</td>
                          <td class="num">{{ $f($w['vidrio']['pzas'], 0) }}</td>
                          <td class="num">{{ $f($w['vidrio']['area']) }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="xl-wrap mt-3">
                    <table class="xl">
                      <thead>
                        <tr class="grupo-acc">
                          <th class="azul-n"></th>
                          <th>ACCESORIOS</th>
                          <th class="num">Cantidad total</th>
                          <th>Unidad</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($w['accesorios'] as $r)
                          <tr>
                            <td class="n">{{ $r['n'] }}</td>
                            <td>{{ $r['etiqueta'] }}</td>
                            <td class="num">{{ $f($r['cant'], $dec($r['unidad'])) }}</td>
                            <td>{{ $r['unidad'] }}</td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>

                  <div class="xl-wrap mt-3">
                    <table class="xl">
                      <thead>
                        <tr class="grupo-perf">
                          <th class="azul-n"></th>
                          <th>RESUMEN DE PERFILES</th>
                          <th class="num">Cantidad total</th>
                          <th>Unidad</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php $k = 1; @endphp

                        @foreach (['marco', 'hoja'] as $g)
                          @foreach ($w['perfiles'][$g] as $r)
                            <tr>
                              <td class="n">{{ $k++ }}</td>
                              <td>Perfil {{ $r['etiqueta'] }}</td>
                              <td class="num">{{ $f($r['total']) }}</td>
                              <td>cm</td>
                            </tr>
                          @endforeach
                        @endforeach

                        <tr>
                          <td></td>
                          <td>Vidrio</td>
                          <td class="num">{{ $f($w['vidrio']['area']) }}</td>
                          <td>m2</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              @endforeach
            @endif
          @endif
        </div>
      </div>
    @endif
  </div>
</div>