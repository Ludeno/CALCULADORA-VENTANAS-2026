<div>
  <style>
[x-cloak] { display: none !important; }
.mp-card { --m1: #102f65; --m2: #17418b; --m3: #1e52a5; --m4: #2563bd; --m5: #468ed4; --m6: #8ac9ed; --m7: #d4e6f7; --m8: #eaf3fc; --m9: #f6fafe; border: 1px solid var(--m6); border-radius: 12px; overflow: hidden; }
.mp-card .card-header { background: linear-gradient(90deg, var(--m1), var(--m3)); border-bottom: 0; padding: 16px 20px; }
.mp-card .card-title { color: #fff; }
.mp-card .btn { font-weight: 700; min-height: 44px; font-size: 1.05rem; }
.mp-card .btn-primary, .mp-card .btn-success { background-color: var(--m3); border-color: var(--m3); color: #fff; }
.mp-card .btn-primary:hover, .mp-card .btn-success:hover { background-color: var(--m2); border-color: var(--m2); }
.mp-card .card-header .btn-primary, .mp-card .card-header .btn-success { background-color: #fff; border-color: #fff; color: var(--m1); }
.mp-card .card-header .btn-primary:hover, .mp-card .card-header .btn-success:hover { background-color: var(--m7); border-color: var(--m7); }
.mp-card .btn-outline-secondary { color: var(--m2); border-color: var(--m5); background-color: #fff; }
.mp-card .btn-outline-secondary:hover { background-color: var(--m7); color: var(--m1); }
.mp-card .btn-eliminar { background-color: #b00020; border-color: #b00020; color: #fff; }
.mp-card .btn-eliminar:hover { background-color: #8e001a; border-color: #8e001a; }
.mp-card .btn:disabled { opacity: .55; cursor: not-allowed; }
.mp-card .card-body { background: var(--m9); }
.mp-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
.mp-tab { display: inline-flex; align-items: center; gap: 8px; min-height: 46px; padding: 8px 18px; font-size: 1.1rem; font-weight: 800; color: var(--m2); background: #fff; border: 1.5px solid var(--m6); border-radius: 10px; cursor: pointer; }
.mp-tab:hover { background: var(--m8); }
.mp-tab.activa { background: var(--m2); border-color: var(--m2); color: #fff; }
.mp-tab .mp-cuenta { min-width: 28px; padding: 1px 8px; font-size: .9rem; text-align: center; border-radius: 999px; background: var(--m7); color: var(--m1); }
.mp-tab.activa .mp-cuenta { background: #fff; color: var(--m1); }
.mp-fila-tools { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.mp-ayuda { color: var(--m3); font-size: 1rem; margin: 0 0 12px; }
.mp-buscador { position: relative; flex: 1 1 320px; max-width: 480px; }
.mp-buscador i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--m4); font-size: 1.3rem; }
.mp-buscador input { width: 100%; min-height: 48px; padding-left: 44px; font-size: 1.1rem; color: var(--m1); border: 1.5px solid var(--m6); border-radius: 10px; background: #fff; }
.mp-buscador input:focus { outline: 3px solid var(--m5); outline-offset: 1px; border-color: var(--m4); }
.materia-prima-tabla { width: 100%; border-collapse: collapse; font-size: 1.15rem; color: var(--m1); background: #fff; }
.materia-prima-tabla th, .materia-prima-tabla td { border: 1px solid var(--m6); padding: 8px 12px; vertical-align: middle; background-color: #fff; }
.materia-prima-tabla tbody tr:nth-child(even) td { background-color: var(--m9); }
.materia-prima-tabla tbody tr:hover td { background-color: var(--m8); }
.materia-prima-tabla .fila-seccion th { background-color: var(--m2); color: #fff; font-weight: 800; text-transform: uppercase; letter-spacing: .02em; }
.materia-prima-tabla .col-numero { width: 70px; text-align: center; }
.materia-prima-tabla .col-nombre { font-weight: 700; text-transform: uppercase; }
.materia-prima-tabla .col-unidad { font-weight: 700; width: 24%; }
.materia-prima-tabla .col-precio { font-weight: 700; width: 22%; }
.materia-prima-tabla .col-acc { width: 150px; text-align: center; white-space: nowrap; }
.materia-prima-tabla input.form-control { min-height: 46px; font-size: 1.2rem; font-weight: 700; max-width: 220px; text-align: right; color: var(--m1); background-color: var(--m8); border: 1.5px solid var(--m6); border-radius: 8px; }
.materia-prima-tabla input.form-control:focus { outline: 3px solid var(--m5); outline-offset: 1px; border-color: var(--m4); background-color: #fff; }
.materia-prima-tabla input.form-control.mp-cambiado { background-color: var(--m7); border-color: var(--m4); box-shadow: inset 4px 0 0 var(--m4); }
.mp-antes { display: block; margin-top: 3px; font-size: .85rem; font-weight: 600; color: var(--m3); }
.materia-prima-tabla input.form-control:invalid { border-color: #b00020; background-color: #fff3f3; }
.materia-prima-tabla .fila-vacia td { text-align: center; color: var(--m3); padding: 18px; background: var(--m8); }
.mp-ico { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; font-size: 1.3rem; color: var(--m2); background: #fff; border: 1.5px solid var(--m5); border-radius: 8px; cursor: pointer; }
.mp-ico:hover { background: var(--m7); color: var(--m1); }
.mp-ico.mp-ico-rojo { color: #b00020; border-color: #e0a0ab; }
.mp-ico.mp-ico-rojo:hover { background: #fdecee; color: #8e001a; }
.mp-base { font-size: .95rem; font-weight: 700; color: var(--m3); }
.mp-barra { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; padding: 12px 16px; background: #fff; border: 1.5px solid var(--m6); border-radius: 12px; box-shadow: 0 -6px 18px rgba(16, 47, 101, .12); font-size: 1.1rem; color: var(--m1); }
.mp-barra .mp-aviso { color: #b00020; font-weight: 700; }
.mp-fondo { position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(9, 29, 62, .55); }
.mp-modal { width: 100%; max-width: 520px; max-height: 94vh; overflow-y: auto; background: #fff; border: 1.5px solid var(--m6); border-radius: 14px; box-shadow: 0 20px 50px rgba(9, 29, 62, .35); color: var(--m1); }
.mp-modal-cab { padding: 16px 20px; font-size: 1.3rem; font-weight: 800; color: #fff; background: linear-gradient(90deg, var(--m1), var(--m3)); }
.mp-modal-cab.mp-cab-rojo { background: #b00020; }
.mp-modal-cuerpo { padding: 20px; }
.mp-modal label.mp-et { display: block; margin-bottom: 4px; font-size: 1.05rem; font-weight: 800; }
.mp-modal .mp-campo { width: 100%; min-height: 48px; padding: 8px 12px; font-size: 1.15rem; color: var(--m1); background: #fff; border: 1.5px solid var(--m6); border-radius: 10px; }
.mp-modal .mp-campo:focus { outline: 3px solid var(--m5); outline-offset: 1px; border-color: var(--m4); }
.mp-modal .mp-nota { margin: 4px 0 0; font-size: .95rem; color: var(--m3); }
.mp-modal .mp-err { margin: 4px 0 0; font-size: 1rem; font-weight: 700; color: #b00020; }
.mp-modal .mp-grupo { margin-bottom: 16px; }
.mp-modal-pie { display: flex; justify-content: flex-end; gap: 10px; padding: 14px 20px; background: var(--m9); border-top: 1px solid var(--m7); }
  </style>

  <div
    class="card mp-card"
    x-data="{
      q: '',
      tab: 'est',
      cambios: 0,
      invalidos: 0,
      ver(s) {
        return this.q.trim() !== '' || this.tab === s;
      },
      mostrar(fila) {
        const texto = this.q.toLowerCase().trim();
        return texto === '' || (fila.dataset.nombre || '').includes(texto);
      },
      campos() {
        return [...document.querySelectorAll('.mp-card .mp-input')];
      },
      contar() {
        const c = this.campos();
        this.cambios = c.filter(e => Number(e.value) !== Number(e.dataset.original)).length;
        this.invalidos = c.filter(e => e.value === '' || isNaN(Number(e.value)) || Number(e.value) < 0).length;
      },
      siguiente(actual) {
        const c = this.campos().filter(e => e.closest('tr') && e.closest('tr').style.display !== 'none');
        const sig = c[c.indexOf(actual) + 1];
        if (sig) { sig.focus(); sig.select(); }
      }
    }"
    x-on:input="contar()"
    x-on:mp-tab.window="tab = $event.detail.tab; q = ''"
  >
    <div class="card-header">
      <div class="row align-items-center g-3 w-100">
        <div class="col-12 col-md text-md-center">
          <h3 class="card-title justify-content-md-center mb-0" style="font-size: 1.6rem; font-weight: 800;">
            PRECIOS DE MATERIA PRIMA
          </h3>
        </div>

        <div class="col-12 col-md-auto">
          @if(!$editando)
            <button type="button" class="btn btn-primary" wire:click="editar">
              <i class="ti ti-edit me-1"></i>
              Editar precios
            </button>
          @else
            <div class="btn-list">
              <button type="button" class="btn btn-outline-secondary" wire:click="cancelar">
                <i class="ti ti-x me-1"></i>
                Cancelar
              </button>

              <button
                type="button"
                class="btn btn-success"
                wire:click="guardar"
                wire:loading.attr="disabled"
                wire:target="guardar"
                x-bind:disabled="invalidos > 0 || cambios === 0"
              >
                <span wire:loading.remove wire:target="guardar">
                  <i class="ti ti-device-floppy me-1"></i>
                  Guardar
                </span>
                <span wire:loading wire:target="guardar">
                  Guardando...
                </span>
              </button>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="card-body">
      @if($mensaje)
        <div class="alert alert-success" role="alert">
          <i class="ti ti-circle-check me-2"></i>{{ $mensaje }}
        </div>
      @endif

      @if($error)
        <div class="alert alert-danger" role="alert">
          <i class="ti ti-alert-circle me-2"></i>{{ $error }}
        </div>
      @endif

      @if($editando)
        <div class="alert alert-info">
          Modifique los precios que necesite y presione <strong>Guardar</strong>.
          Si no desea guardar los cambios, presione <strong>Cancelar</strong>.
        </div>
      @endif

      <div class="mp-tabs">
        <button type="button" class="mp-tab" x-bind:class="{ 'activa': tab === 'est' }" x-on:click="tab = 'est'">
          <i class="ti ti-ruler-2"></i> Perfilería
          <span class="mp-cuenta">{{ count($estructuras) }}</span>
        </button>
        <button type="button" class="mp-tab" x-bind:class="{ 'activa': tab === 'acc' }" x-on:click="tab = 'acc'">
          <i class="ti ti-tool"></i> Accesorios
          <span class="mp-cuenta">{{ count($accesorios) }}</span>
        </button>
        <button type="button" class="mp-tab" x-bind:class="{ 'activa': tab === 'rev' }" x-on:click="tab = 'rev'">
          <i class="ti ti-layout-grid"></i> Revestimiento
          <span class="mp-cuenta">{{ count($revestimientos) }}</span>
        </button>
      </div>

      <div class="mp-fila-tools">
        <div class="mp-buscador">
          <i class="ti ti-search"></i>
          <input
            type="search"
            x-model="q"
            placeholder="Buscar perfil, accesorio o vidrio..."
            aria-label="Buscar en la tabla de precios"
          >
        </div>

        @if(!$editando)
          <button
            type="button"
            class="btn btn-primary"
            x-on:click="$wire.abrirNuevo(tab === 'est' ? 'perfil' : (tab === 'acc' ? 'accesorio' : 'revestimiento'))"
          >
            <i class="ti ti-plus me-1"></i>
            <span x-text="tab === 'est' ? 'Agregar perfil' : (tab === 'acc' ? 'Agregar accesorio' : 'Agregar revestimiento')"></span>
          </button>
        @endif
      </div>

      <p class="mp-ayuda" x-show="q.trim() === ''" x-cloak>
        <i class="ti ti-info-circle me-1"></i>
        Los materiales marcados <strong>Base</strong> solo permiten cambiar el precio con «Editar precios».
        Los que usted agregue se pueden <strong>editar</strong> y <strong>eliminar</strong>.
      </p>

      <p class="mp-ayuda" x-show="tab === 'est'" x-cloak>
        El cálculo aplica estos precios por metro de perfil, con el descuento de la línea cuando corresponde.
      </p>

      <div class="table-responsive">
        <table class="materia-prima-tabla">
          @php
            $cAcc = $claveAcc;
          @endphp

          <thead x-show="ver('est')">
            <tr class="fila-seccion">
              <th class="col-numero">N°</th>
              <th>PERFILERÍA</th>
              <th>UNIDAD / MEDIDA</th>
              <th>PRECIO UNITARIO</th>
              <th class="col-acc">ACCIONES</th>
            </tr>
          </thead>

          <tbody x-show="ver('est')">
            @php $n = 0; @endphp

            @forelse($estructuras as $i => $fila)
              @php
                $n++;
                $idFila = $this->idDe($fila);
                $esMio = true;
              @endphp

              <tr
                wire:key="mp-est-{{ $i }}"
                data-nombre="{{ mb_strtolower($this->nombreLegible($fila['estructura'] ?? '')) }}"
                x-show="mostrar($el)"
              >
                <td class="col-numero">{{ $n }}</td>
                <td class="col-nombre">{{ $this->nombreLegible($fila['estructura'] ?? '') }}</td>
                <td class="col-unidad">METRO (precio de cálculo)</td>

                <td class="col-precio">
                  @if($editando)
                    <div
                      x-data="{ cambiado: false, antes: '' }"
                      x-init="antes = $refs.i.value; $refs.i.dataset.original = antes; $nextTick(() => contar())"
                      x-on:input="cambiado = Number($refs.i.value) !== Number(antes)"
                    >
                      <input
                        x-ref="i"
                        type="number"
                        step="0.01"
                        min="0"
                        inputmode="decimal"
                        required
                        class="form-control mp-input"
                        x-bind:class="{ 'mp-cambiado': cambiado }"
                        wire:model="estructuras.{{ $i }}.precio_unitario"
                        aria-label="Precio de {{ $this->nombreLegible($fila['estructura'] ?? '') }}"
                        x-on:focus="$el.select()"
                        x-on:keydown.enter.prevent="siguiente($el)"
                      >
                      <small class="mp-antes" x-show="cambiado" x-cloak>
                        Antes: <span x-text="antes"></span>
                      </small>
                    </div>
                  @else
                    {{ number_format((float) ($fila['precio_unitario'] ?? 0), 2, ',', '.') }}
                  @endif
                </td>

                <td class="col-acc">
                  @if(!$editando)
                    @if($esMio && $idFila)
                      <button
                        type="button"
                        class="mp-ico"
                        title="Editar nombre y precio"
                        wire:click="abrirEditar('perfil', {{ $idFila }})"
                      >
                        <i class="ti ti-edit"></i>
                      </button>
                      <button
                        type="button"
                        class="mp-ico mp-ico-rojo"
                        title="Eliminar"
                        wire:click="pedirEliminar('perfil', {{ $idFila }})"
                      >
                        <i class="ti ti-trash"></i>
                      </button>
                    @else
                      <span class="mp-base" title="Material base: solo se cambia el precio">
                        <i class="ti ti-lock"></i> Base
                      </span>
                    @endif
                  @endif
                </td>
              </tr>
            @empty
              <tr class="fila-vacia">
                <td colspan="5">No hay precios de perfilería disponibles.</td>
              </tr>
            @endforelse
          </tbody>

          <thead x-show="ver('acc')" x-cloak>
            <tr class="fila-seccion">
              <th class="col-numero">N°</th>
              <th>ACCESORIOS</th>
              <th>UNIDAD / MEDIDA</th>
              <th>PRECIO UNITARIO</th>
              <th class="col-acc">ACCIONES</th>
            </tr>
          </thead>

          <tbody x-show="ver('acc')" x-cloak>
            @php $n = 0; @endphp

            @forelse($accesorios as $i => $fila)
              @php
                $n++;
                $idFila = $this->idDe($fila);
                $esMio = true;
              @endphp

              <tr
                wire:key="mp-acc-{{ $i }}"
                data-nombre="{{ mb_strtolower($this->nombreLegible($fila[$cAcc['nombre']] ?? '')) }}"
                x-show="mostrar($el)"
              >
                <td class="col-numero">{{ $n }}</td>
                <td class="col-nombre">{{ $this->nombreLegible($fila[$cAcc['nombre']] ?? '') }}</td>

                @php
                  $unidadAcc = $cAcc['unidad'] !== '' ? ($fila[$cAcc['unidad']] ?? '') : '';
                @endphp

                <td class="col-unidad">{{ $unidadAcc !== '' ? $unidadAcc : '-' }}</td>

                <td class="col-precio">
                  @if($editando && $cAcc['precio'] !== '')
                    <div
                      x-data="{ cambiado: false, antes: '' }"
                      x-init="antes = $refs.i.value; $refs.i.dataset.original = antes; $nextTick(() => contar())"
                      x-on:input="cambiado = Number($refs.i.value) !== Number(antes)"
                    >
                      <input
                        x-ref="i"
                        type="number"
                        step="0.01"
                        min="0"
                        inputmode="decimal"
                        required
                        class="form-control mp-input"
                        x-bind:class="{ 'mp-cambiado': cambiado }"
                        wire:model="accesorios.{{ $i }}.{{ $cAcc['precio'] }}"
                        aria-label="Precio de {{ $this->nombreLegible($fila[$cAcc['nombre']] ?? '') }}"
                        x-on:focus="$el.select()"
                        x-on:keydown.enter.prevent="siguiente($el)"
                      >
                      <small class="mp-antes" x-show="cambiado" x-cloak>
                        Antes: <span x-text="antes"></span>
                      </small>
                    </div>
                  @else
                    {{ $cAcc['precio'] !== '' ? number_format((float) ($fila[$cAcc['precio']] ?? 0), 2, ',', '.') : '-' }}
                  @endif
                </td>

                <td class="col-acc">
                  @if(!$editando)
                    @if($esMio && $idFila)
                      <button
                        type="button"
                        class="mp-ico"
                        title="Editar nombre y precio"
                        wire:click="abrirEditar('accesorio', {{ $idFila }})"
                      >
                        <i class="ti ti-edit"></i>
                      </button>
                      <button
                        type="button"
                        class="mp-ico mp-ico-rojo"
                        title="Eliminar"
                        wire:click="pedirEliminar('accesorio', {{ $idFila }})"
                      >
                        <i class="ti ti-trash"></i>
                      </button>
                    @else
                      <span class="mp-base" title="Material base: solo se cambia el precio">
                        <i class="ti ti-lock"></i> Base
                      </span>
                    @endif
                  @endif
                </td>
              </tr>
            @empty
              <tr class="fila-vacia">
                <td colspan="5">No hay precios de accesorios disponibles.</td>
              </tr>
            @endforelse
          </tbody>

          <thead x-show="ver('rev')" x-cloak>
            <tr class="fila-seccion">
              <th class="col-numero">N°</th>
              <th>REVESTIMIENTO</th>
              <th>UNIDAD / MEDIDA</th>
              <th>PRECIO UNITARIO</th>
              <th class="col-acc">ACCIONES</th>
            </tr>
          </thead>

          <tbody x-show="ver('rev')" x-cloak>
            @php $n = 0; @endphp

            @forelse($revestimientos as $i => $fila)
              @php
                $n++;
                $idFila = $this->idDe($fila);
                $esMio = true;
              @endphp

              <tr
                wire:key="mp-rev-{{ $i }}"
                data-nombre="{{ mb_strtolower($this->nombreLegible($fila['tipo_vidrio'] ?? '')) }}"
                x-show="mostrar($el)"
              >
                <td class="col-numero">{{ $n }}</td>
                <td class="col-nombre">{{ $this->nombreLegible($fila['tipo_vidrio'] ?? '') }}</td>
                <td class="col-unidad">LÁMINA</td>

                <td class="col-precio">
                  @if($editando)
                    <div
                      x-data="{ cambiado: false, antes: '' }"
                      x-init="antes = $refs.i.value; $refs.i.dataset.original = antes; $nextTick(() => contar())"
                      x-on:input="cambiado = Number($refs.i.value) !== Number(antes)"
                    >
                      <input
                        x-ref="i"
                        type="number"
                        step="0.01"
                        min="0"
                        inputmode="decimal"
                        required
                        class="form-control mp-input"
                        x-bind:class="{ 'mp-cambiado': cambiado }"
                        wire:model="revestimientos.{{ $i }}.precio"
                        aria-label="Precio de {{ $this->nombreLegible($fila['tipo_vidrio'] ?? '') }}"
                        x-on:focus="$el.select()"
                        x-on:keydown.enter.prevent="siguiente($el)"
                      >
                      <small class="mp-antes" x-show="cambiado" x-cloak>
                        Antes: <span x-text="antes"></span>
                      </small>
                    </div>
                  @else
                    {{ number_format((float) ($fila['precio'] ?? 0), 2, ',', '.') }}
                  @endif
                </td>

                <td class="col-acc">
                  @if(!$editando)
                    @if($esMio && $idFila)
                      <button
                        type="button"
                        class="mp-ico"
                        title="Editar nombre y precio"
                        wire:click="abrirEditar('revestimiento', {{ $idFila }})"
                      >
                        <i class="ti ti-edit"></i>
                      </button>
                      <button
                        type="button"
                        class="mp-ico mp-ico-rojo"
                        title="Eliminar"
                        wire:click="pedirEliminar('revestimiento', {{ $idFila }})"
                      >
                        <i class="ti ti-trash"></i>
                      </button>
                    @else
                      <span class="mp-base" title="Material base: solo se cambia el precio">
                        <i class="ti ti-lock"></i> Base
                      </span>
                    @endif
                  @endif
                </td>
              </tr>
            @empty
              <tr class="fila-vacia">
                <td colspan="5">No hay precios de revestimientos disponibles.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($editando)
        <div class="mp-barra">
          <div>
            <strong x-text="cambios"></strong>
            <span x-text="cambios === 1 ? 'precio modificado' : 'precios modificados'"></span>
            <span class="mp-aviso" x-show="invalidos > 0" x-cloak>
              · Hay campos vacíos o con valores negativos
            </span>
          </div>

          <div class="btn-list">
            <button type="button" class="btn btn-outline-secondary" wire:click="cancelar">
              <i class="ti ti-x me-1"></i>
              Cancelar
            </button>
            <button
              type="button"
              class="btn btn-success"
              wire:click="guardar"
              wire:loading.attr="disabled"
              wire:target="guardar"
              x-bind:disabled="invalidos > 0 || cambios === 0"
            >
              <span wire:loading.remove wire:target="guardar">
                <i class="ti ti-device-floppy me-1"></i>
                Guardar cambios
              </span>
              <span wire:loading wire:target="guardar">
                Guardando...
              </span>
            </button>
          </div>
        </div>
      @endif

      @if($formTipo !== '')
        <div class="mp-fondo" wire:keydown.escape.window="cerrarForm">
          <div class="mp-modal" role="dialog" aria-modal="true">
            <div class="mp-modal-cab">
              <i class="ti ti-{{ $formId === null ? 'plus' : 'edit' }} me-1"></i>
              {{ $formId === null ? 'Agregar' : 'Editar' }}
              {{ ['perfil' => 'perfil', 'accesorio' => 'accesorio', 'revestimiento' => 'revestimiento'][$formTipo] }}
            </div>

            <div class="mp-modal-cuerpo">
              <div class="mp-grupo">
                <label class="mp-et" for="nuevoNombre">Nombre del material</label>
                <input
                  id="nuevoNombre"
                  type="text"
                  class="mp-campo"
                  maxlength="100"
                  placeholder="{{ $formTipo === 'perfil' ? 'Ejemplo: Travesaño' : ($formTipo === 'accesorio' ? 'Ejemplo: Tornillo' : 'Ejemplo: Vidrio azul 4 mm') }}"
                  wire:model="nuevoNombre"
                  wire:keydown.enter="guardarMaterial"
                  x-init="$nextTick(() => $el.focus())"
                >
                @error('nuevoNombre')
                  <p class="mp-err">{{ $message }}</p>
                @enderror
              </div>

              <div class="mp-grupo">
                <label class="mp-et" for="nuevoPrecio">Precio unitario (Bs)</label>
                <input
                  id="nuevoPrecio"
                  type="number"
                  step="0.01"
                  min="0"
                  inputmode="decimal"
                  class="mp-campo"
                  placeholder="0.00"
                  wire:model="nuevoPrecio"
                  wire:keydown.enter="guardarMaterial"
                >
                @error('nuevoPrecio')
                  <p class="mp-err">{{ $message }}</p>
                @enderror
              </div>

              @if($formTipo === 'accesorio')
                <div class="mp-grupo">
                  <label class="mp-et" for="nuevaUnidad">Unidad / medida</label>
                  <input
                    id="nuevaUnidad"
                    type="text"
                    class="mp-campo"
                    maxlength="50"
                    placeholder="Ejemplo: METRO, UNIDAD, TUBO"
                    wire:model="nuevaUnidad"
                    wire:keydown.enter="guardarMaterial"
                  >
                </div>
              @endif

              @if($formTipo === 'perfil')
                <div class="mp-grupo">
                  <label class="mp-et" for="nuevoDescuento">Descuento para línea 20 (%)</label>
                  <input
                    id="nuevoDescuento"
                    type="number"
                    step="0.01"
                    min="0"
                    max="100"
                    inputmode="decimal"
                    class="mp-campo"
                    wire:model="nuevoDescuento"
                    wire:keydown.enter="guardarMaterial"
                  >
                  <p class="mp-nota">
                    Déjelo en 0 si este perfil no tiene descuento en línea 20.
                  </p>
                  @error('nuevoDescuento')
                    <p class="mp-err">{{ $message }}</p>
                  @enderror
                </div>
              @endif

              @if($formTipo === 'revestimiento')
                <div class="mp-grupo">
                  <label class="mp-et" for="nuevoDividir">Dividir el precio</label>
                  <input
                    id="nuevoDividir"
                    type="number"
                    step="0.01"
                    min="0"
                    inputmode="decimal"
                    class="mp-campo"
                    wire:model="nuevoDividir"
                    wire:keydown.enter="guardarMaterial"
                  >
                  <p class="mp-nota">Déjelo en 4,20 (valor habitual).</p>
                  @error('nuevoDividir')
                    <p class="mp-err">{{ $message }}</p>
                  @enderror
                </div>
              @endif

              @if($formId === null)
                <p class="mp-nota">
                  <i class="ti ti-info-circle me-1"></i>
                  El material se guarda en la lista de precios. Su uso en el cálculo de las cotizaciones se activa en la siguiente fase.
                </p>
              @endif
            </div>

            <div class="mp-modal-pie">
              <button type="button" class="btn btn-outline-secondary" wire:click="cerrarForm">
                <i class="ti ti-x me-1"></i>
                Cancelar
              </button>
              <button
                type="button"
                class="btn btn-success"
                wire:click="guardarMaterial"
                wire:loading.attr="disabled"
                wire:target="guardarMaterial"
              >
                <span wire:loading.remove wire:target="guardarMaterial">
                  <i class="ti ti-device-floppy me-1"></i>
                  {{ $formId === null ? 'Agregar' : 'Guardar cambios' }}
                </span>
                <span wire:loading wire:target="guardarMaterial">
                  Guardando...
                </span>
              </button>
            </div>
          </div>
        </div>
      @endif

      @if($porEliminar)
        <div class="mp-fondo" wire:keydown.escape.window="cancelarEliminar">
          <div class="mp-modal" role="dialog" aria-modal="true">
            <div class="mp-modal-cab mp-cab-rojo">
              <i class="ti ti-trash me-1"></i>
              Eliminar material
            </div>

            <div class="mp-modal-cuerpo">
              <p style="font-size: 1.15rem; margin: 0;">
                ¿Desea eliminar <strong>{{ $porEliminar['nombre'] }}</strong> de la lista de precios?
              </p>
            </div>

            <div class="mp-modal-pie">
              <button type="button" class="btn btn-outline-secondary" wire:click="cancelarEliminar">
                <i class="ti ti-x me-1"></i>
                Cancelar
              </button>
              <button
                type="button"
                class="btn btn-eliminar"
                wire:click="eliminar"
                wire:loading.attr="disabled"
                wire:target="eliminar"
              >
                <span wire:loading.remove wire:target="eliminar">
                  <i class="ti ti-trash me-1"></i>
                  Sí, eliminar
                </span>
                <span wire:loading wire:target="eliminar">
                  Eliminando...
                </span>
              </button>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
</div>