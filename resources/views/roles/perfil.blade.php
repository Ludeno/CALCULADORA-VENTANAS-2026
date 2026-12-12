@extends('tablar::page')

@section('title', 'Mi perfil')

@section('content')

<div class="page-body">
    <div class="container-xl">

        <div class="card"
             style="border:1px solid #8ac9ed; border-radius:12px; overflow:hidden;">

            <div class="card-header"
                 style="background:linear-gradient(90deg,#102f65,#2563bd); color:white;">

                <h3 class="mb-0">
                    <i class="ti ti-user me-2"></i>
                    Mi perfil
                </h3>

            </div>

            <div class="card-body">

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

                <form method="POST"
                      action="{{ route('perfil.guardar') }}">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Nombre completo
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   maxlength="255"
                                   value="{{ old(
                                       'name',
                                       auth()->user()->name
                                   ) }}"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Correo electrónico
                            </label>

                            <input type="email"
                                   class="form-control"
                                   value="{{ auth()->user()->email }}"
                                   readonly>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Rol asignado
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ ucfirst(auth()->user()->rol) }}"
                                   readonly>

                        </div>

                    </div>

                    <hr class="my-4">

                    <h3>Cambiar contraseña</h3>

                    <p class="text-muted">

                        Complete estos campos solamente
                        si desea cambiar su contraseña.

                    </p>

                    <div class="row g-3">

                        <div class="col-12">

                            <label class="form-label fw-bold">
                                Contraseña actual
                            </label>

                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   autocomplete="current-password">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Nueva contraseña
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="12"
                                   maxlength="72"
                                   autocomplete="new-password">

                            <small class="text-muted">
                                Mínimo 12 caracteres.
                            </small>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Confirmar nueva contraseña
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password">

                        </div>

                        <div class="col-12 text-end mt-4">

                            <button type="submit"
                                    class="btn btn-primary"
                                    style="background:#17418b; font-weight:700;">

                                <i class="ti ti-device-floppy me-1"></i>

                                Guardar cambios

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection