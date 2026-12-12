@php
    $rol = auth()->user()?->rol;
@endphp

@if($rol === 'administrador')

    {{-- MENU ORIGINAL DEL ADMINISTRADOR --}}

    @each(
        'tablar::partials.navbar.dropdown-item',
        $tablar->menu('sidebar'),
        'item'
    )

    {{-- NUEVO MODULO DE USUARIOS --}}

    <li class="nav-item">

        <a href="{{ route('roles.usuarios') }}"
           class="nav-link">

            <span class="nav-link-icon">
                <i class="ti ti-users"></i>
            </span>

            <span class="nav-link-title">
                Usuarios y roles
            </span>

        </a>

    </li>

@elseif($rol === 'cliente')

    {{-- INICIO DEL CLIENTE --}}

    <li class="nav-item">

        <a href="{{ route('inicio') }}"
           class="nav-link">

            <span class="nav-link-icon">
                <i class="ti ti-home"></i>
            </span>

            <span class="nav-link-title">
                Inicio
            </span>

        </a>

    </li>

    {{-- COTIZACIONES APROBADAS --}}

    <li class="nav-item">

        <a href="{{ route('portal.cotizaciones') }}"
           class="nav-link">

            <span class="nav-link-icon">
                <i class="ti ti-file-invoice"></i>
            </span>

            <span class="nav-link-title">
                Cotizaciones aprobadas
            </span>

        </a>

    </li>

    {{-- PERFIL DEL CLIENTE --}}

    <li class="nav-item">

        <a href="{{ route('profile.show') }}"
           class="nav-link">

            <span class="nav-link-icon">
                <i class="ti ti-user"></i>
            </span>

            <span class="nav-link-title">
                Mi perfil
            </span>

        </a>

    </li>

@endif