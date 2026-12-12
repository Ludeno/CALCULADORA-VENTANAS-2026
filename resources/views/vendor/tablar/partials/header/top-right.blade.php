@auth

    @php
        $usuario = Auth::user();

        $iniciales = collect(
            explode(' ', trim($usuario->name))
        )
            ->filter()
            ->take(2)
            ->map(fn ($p) =>
                mb_strtoupper(mb_substr($p, 0, 1))
            )
            ->implode('');
    @endphp

    <div class="nav-item dropdown">

        <a href="#"
           class="nav-link d-flex lh-1 text-reset p-0"
           data-bs-toggle="dropdown"
           aria-label="Abrir menú de usuario">

            <span class="avatar">

                {{ $iniciales }}

            </span>

            <div class="d-none d-xl-block ps-2">

                <div>

                    {{ $usuario->name }}

                </div>

                <div class="mt-1 small text-muted">

                    {{ ucfirst($usuario->rol) }}

                </div>

            </div>

        </a>

        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">

            <div class="dropdown-item-text">

                <div class="fw-bold">

                    {{ $usuario->name }}

                </div>

                <div class="small text-muted">

                    {{ $usuario->email }}

                </div>

                <div class="small mt-1">

                    Rol: {{ ucfirst($usuario->rol) }}

                </div>

            </div>

            <div class="dropdown-divider"></div>

            {{-- PERFIL PERSONAL --}}

            <a href="{{ route('profile.show') }}"
               class="dropdown-item">

                <i class="ti ti-user me-2"></i>

                Mi perfil

            </a>

            {{-- OPCIONES DEL ADMINISTRADOR --}}

            @if($usuario->rol === 'administrador')

                <a href="{{ route('personalizacion.sistema') }}"
                   class="dropdown-item">

                    <i class="ti ti-settings me-2"></i>

                    Personalización del sistema

                </a>

                <a href="{{ route('roles.usuarios') }}"
                   class="dropdown-item">

                    <i class="ti ti-users me-2"></i>

                    Usuarios y roles

                </a>

            @endif

            <div class="dropdown-divider"></div>

            {{-- CERRAR SESION --}}

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="dropdown-item text-danger">

                    <i class="ti ti-logout me-2"></i>

                    Cerrar sesión

                </button>

            </form>

        </div>

    </div>

@endauth