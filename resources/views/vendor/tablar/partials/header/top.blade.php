<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none topbar-lud">
    <div class="container-xl">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                aria-controls="navbar-menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Izquierda: saludo + fecha --}}
        <div class="topbar-saludo d-none d-xl-flex flex-column me-4">
            <span class="topbar-saludo-titulo">
                Hola, {{ \Illuminate\Support\Str::of(Auth::user()->name ?? '')->before(' ') }} 👋
            </span>
            <span class="topbar-saludo-fecha">
                {{ now()->locale('es')->translatedFormat('l, d \d\e F \d\e Y') }}
            </span>
        </div>

        {{-- Centro: buscador --}}
        <div class="collapse navbar-collapse" id="navbar-menu">
            <div class="topbar-buscador">
                @include('tablar::partials.common.search-form')
            </div>
        </div>

        {{-- Derecha: acciones y usuario --}}
        <div class="navbar-nav flex-row order-md-last align-items-center gap-2">
            <div class="d-none d-md-flex gap-1 topbar-iconos">
                @include('tablar::partials.header.theme-mode')
                @include('tablar::partials.header.notifications')
            </div>
            <span class="topbar-separador d-none d-md-block"></span>
            @include('tablar::partials.header.top-right')
        </div>

    </div>
</header>