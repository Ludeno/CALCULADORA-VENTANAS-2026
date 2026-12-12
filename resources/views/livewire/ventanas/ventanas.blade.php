<div class="container-fluid px-3 px-lg-4 py-3">

    <style>
        .vt-caja { border: 1px solid #8ac9ed; border-radius: 12px; background: #fff; overflow: hidden; }
    </style>

    <div class="row g-3">

        <!-- BUSCADOR -->
        <div class="col-12">
            <div class="vt-caja shadow-sm">
                <livewire:ventanas.body.formulariobusqueda />
            </div>
        </div>

        <!-- LISTADO DE COTIZACIONES (trae su propio encabezado azul) -->
        <div class="col-12">
            <livewire:ventanas.body.listaventanas />
        </div>

    </div>

</div>