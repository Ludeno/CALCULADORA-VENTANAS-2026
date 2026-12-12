<div class="p-3 p-lg-4">

    <style>
        .bq-azul { --a2:#102f65; --a4:#1e52a5; --a5:#2563bd; --a7:#8ac9ed; --a8:#d4e6f7; --a9:#eaf3fc; }
        .bq-azul .bq-titulo { color: var(--a2); font-weight: 800; }
        .bq-azul .bq-ayuda { color: #64748b; }
        .bq-azul label { color: var(--a2); font-weight: 700; margin-bottom: 4px; }
        .bq-azul .form-control { border: 1px solid var(--a7); border-radius: 8px; }
        .bq-azul .form-control:focus { border-color: var(--a5); box-shadow: 0 0 0 3px var(--a8); }
        .bq-azul .input-icon-addon { color: var(--a5); }
        .bq-azul .btn-limpiar {
            background: #fff; border: 1px solid var(--a4); color: var(--a4); font-weight: 700; border-radius: 8px;
        }
        .bq-azul .btn-limpiar:hover { background: var(--a9); color: var(--a2); }
    </style>

    <div class="bq-azul">

        <div class="mb-3">
            <h3 class="bq-titulo mb-1">
                <i class="ti ti-search me-2"></i>
                COTIZACIONES APROBADAS
            </h3>
            <p class="bq-ayuda mb-0">
                Escriba un nombre, celular o número y, si lo desea, elija un rango de fechas. La lista se actualiza sola.
            </p>
        </div>

        <form autocomplete="off" onsubmit="return false;">

            <div class="row g-3 align-items-end">

                <!-- BÚSQUEDA GENERAL -->
                <div class="col-12 col-lg-5">
                    <label for="busqueda-general">Buscar</label>

                    <div class="input-icon">
                        <span class="input-icon-addon">
                            <i class="ti ti-search"></i>
                        </span>

                        <input
                            type="text"
                            id="busqueda-general"
                            class="form-control form-control-lg"
                            placeholder="Nombre, celular o número de cotización"
                            aria-label="Buscar cotización"
                            wire:model.live.debounce.400ms="buscar"
                        >
                    </div>
                </div>

                <!-- FECHAS -->
                <div class="col-6 col-lg-2">
                    <label for="fecha-inicial">Desde</label>

                    <input
                        type="date"
                        id="fecha-inicial"
                        class="form-control form-control-lg"
                        aria-label="Fecha inicial"
                        wire:model.live="fecha_inicial"
                    >
                </div>

                <div class="col-6 col-lg-2">
                    <label for="fecha-final">Hasta</label>

                    <input
                        type="date"
                        id="fecha-final"
                        class="form-control form-control-lg"
                        aria-label="Fecha final"
                        wire:model.live="fecha_final"
                    >
                </div>

                <!-- LIMPIAR -->
                <div class="col-12 col-lg-3">
                    <button type="button" class="btn btn-limpiar btn-lg w-100" wire:click="limpiar">
                        <i class="ti ti-eraser me-1"></i>
                        Limpiar
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>