@extends('tablar::page')

@section('title', 'Usuarios y roles')

@section('content')

<style>
    .usuarios-card {
        border: 1px solid #8ac9ed;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .usuarios-header {
        background: linear-gradient(90deg,#102f65,#2563bd);
        color: white;
        padding: 18px;
    }

    .usuarios-card .form-label {
        font-weight: 700;
        color: #102f65;
    }

    .usuarios-card .form-control,
    .usuarios-card .form-select {
        border-color: #8ac9ed;
        min-height: 43px;
    }

    .usuarios-btn {
        background: #17418b;
        color: white;
        font-weight: 700;
        border-color: #17418b;
    }

    .usuarios-btn:hover {
        background: #102f65;
        color: white;
    }
</style>

<div class="page-body">
    <div class="container-xl">

        <h2 class="page-title mb-3">

            <i class="ti ti-users me-2"></i>

            Administración de usuarios

        </h2>

        <p class="text-muted">

            Cree usuarios, asigne roles y controle
            el acceso al sistema LUDENO.

        </p>

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        @foreach(collect([null])->concat($usuarios) as $u)

            @php
                $esMiCuenta = $u !== null
                    && (int) $u['id'] === (int) auth()->id();
            @endphp

            <div class="card usuarios-card">

                <div class="usuarios-header">

                    @if($u)

                        <div class="d-flex justify-content-between align-items-center">

                            <h3 class="mb-0">

                                Usuario N° {{ $u['id'] }}
                                — {{ $u['name'] }}

                            </h3>

                            <span>

                                {{ $u['activo']
                                    ? 'Activo'
                                    : 'Desactivado' }}

                            </span>

                        </div>

                    @else

                        <h3 class="mb-0">

                            <i class="ti ti-user-plus me-1"></i>

                            Crear nuevo usuario

                        </h3>

                    @endif

                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ route(
                              'roles.usuarios.guardar',
                              $u ? ['id' => $u['id']] : []
                          ) }}">

                        @csrf

                        <div class="row g-3">

                            {{-- NOMBRE --}}

                            <div class="col-md-6">

                                <label class="form-label">
                                    Nombre completo
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       maxlength="255"
                                       value="{{ $u['name'] ?? '' }}"
                                       required>

                            </div>

                            {{-- CORREO --}}

                            <div class="col-md-6">

                                <label class="form-label">
                                    Correo electrónico
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       maxlength="255"
                                       value="{{ $u['email'] ?? '' }}"
                                       required>

                            </div>

                            {{-- ROL --}}

                            <div class="col-md-6">

                                <label class="form-label">
                                    Rol
                                </label>

                                @if($esMiCuenta)

                                    <input type="hidden"
                                           name="rol"
                                           value="administrador">

                                    <input type="text"
                                           class="form-control"
                                           value="Administrador"
                                           readonly>

                                @else

                                    <select name="rol"
                                            class="form-select"
                                            required>

                                        <option value="cliente"
                                            @selected(
                                                ($u['rol'] ?? 'cliente')
                                                === 'cliente'
                                            )>

                                            Cliente — Solo lectura

                                        </option>

                                        <option value="administrador"
                                            @selected(
                                                ($u['rol'] ?? '')
                                                === 'administrador'
                                            )>

                                            Administrador — Acceso completo

                                        </option>

                                    </select>

                                @endif

                            </div>

                            {{-- ESTADO DEL USUARIO --}}

                            <div class="col-md-6">

                                <label class="form-label">
                                    Estado
                                </label>

                                @if($esMiCuenta)

                                    <input type="hidden"
                                           name="activo"
                                           value="1">

                                    <input type="text"
                                           class="form-control"
                                           value="Activo"
                                           readonly>

                                @else

                                    <select name="activo"
                                            class="form-select"
                                            required>

                                        <option value="1"
                                            @selected(
                                                (bool) ($u['activo'] ?? true)
                                            )>

                                            Activo

                                        </option>

                                        <option value="0"
                                            @selected(
                                                !(bool) ($u['activo'] ?? true)
                                            )>

                                            Desactivado

                                        </option>

                                    </select>

                                @endif

                            </div>

                            {{-- CONTRASENA --}}

                            @unless($esMiCuenta)

                                <div class="col-md-6">

                                    <label class="form-label">

                                        {{ $u
                                            ? 'Nueva contraseña (opcional)'
                                            : 'Contraseña' }}

                                    </label>

                                    <input type="password"
                                           name="password"
                                           class="form-control"
                                           minlength="12"
                                           maxlength="72"
                                           autocomplete="new-password"
                                           @required(!$u)>

                                    @if($u)

                                        <small class="text-muted">

                                            Deje vacío para conservar
                                            la contraseña actual.

                                        </small>

                                    @else

                                        <small class="text-muted">

                                            Mínimo 12 caracteres.

                                        </small>

                                    @endif

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Confirmar contraseña
                                    </label>

                                    <input type="password"
                                           name="password_confirmation"
                                           class="form-control"
                                           autocomplete="new-password"
                                           @required(!$u)>

                                </div>

                            @else

                                <div class="col-12">

                                    <small class="text-muted">

                                        Puede modificar su contraseña
                                        desde Mi perfil.

                                    </small>

                                </div>

                            @endunless

                            {{-- BOTON GUARDAR --}}

                            <div class="col-12 text-end">

                                <button type="submit"
                                        class="btn usuarios-btn">

                                    <i class="ti ti-device-floppy me-1"></i>

                                    {{ $u
                                        ? 'Guardar cambios'
                                        : 'Crear usuario' }}

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        @endforeach

    </div>
</div>

@endsection