<div class="container-xl py-4" style="font-size: 1.1rem;">

    <h2 class="fw-bold mb-4">Personalización del Sistema</h2>

    @if (session()->has('success'))
        <div class="alert alert-success fs-5">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="guardar">

        <div class="row g-4">

            {{-- LOGO (morado) --}}
            <div class="col-12 col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-purple text-white">
                        <h3 class="card-title text-white fs-4 fw-bold mb-0">Logo</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="border rounded d-flex align-items-center justify-content-center mb-3"
                             style="height: 220px;">
                            @if ($logo)
                                <img src="{{ $logo->temporaryUrl() }}" alt="Logo"
                                     style="max-width: 100%; max-height: 100%;">
                            @elseif ($logo_actual)
                                <img src="{{ asset('storage/' . $logo_actual) }}" alt="Logo"
                                     style="max-width: 100%; max-height: 100%;">
                            @else
                                <span class="text-muted fs-5">Sin logo</span>
                            @endif
                        </div>

                        <input type="file"
                               class="form-control form-control-lg @error('logo') is-invalid @enderror"
                               accept="image/*"
                               wire:model="logo">
                        @error('logo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text fs-6">PNG, JPG o WEBP. Máximo 2 MB.</div>
                        <div wire:loading wire:target="logo" class="form-text fs-6">Cargando imagen...</div>
                    </div>
                </div>
            </div>

            {{-- DATOS DE LA EMPRESA (azul) --}}
            <div class="col-12 col-lg-8">
                <div class="card h-100">
                    <div class="card-header bg-blue text-white">
                        <h3 class="card-title text-white fs-4 fw-bold mb-0">Datos de la empresa</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label fw-semibold fs-5">Nombre de la empresa *</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('nombre_empresa') is-invalid @enderror"
                                       wire:model="nombre_empresa">
                                @error('nombre_empresa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-8">
                                <label class="form-label fw-semibold fs-5">Razón social</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('razon_social') is-invalid @enderror"
                                       wire:model="razon_social">
                                @error('razon_social')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold fs-5">NIT</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('nit') is-invalid @enderror"
                                       wire:model="nit">
                                @error('nit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- CONTACTO (verde) --}}
            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-header bg-green text-white">
                        <h3 class="card-title text-white fs-4 fw-bold mb-0">Contacto</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label fw-semibold fs-5">Correo</label>
                                <input type="email"
                                       class="form-control form-control-lg @error('correo') is-invalid @enderror"
                                       wire:model="correo">
                                @error('correo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold fs-5">Celular</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('celular') is-invalid @enderror"
                                       wire:model="celular">
                                @error('celular')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold fs-5">Teléfono</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('telefono') is-invalid @enderror"
                                       wire:model="telefono">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- UBICACIÓN (naranja) --}}
            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-header bg-orange text-white">
                        <h3 class="card-title text-white fs-4 fw-bold mb-0">Ubicación</h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label fw-semibold fs-5">Dirección</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('direccion') is-invalid @enderror"
                                       wire:model="direccion">
                                @error('direccion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold fs-5">Ciudad</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('ciudad') is-invalid @enderror"
                                       wire:model="ciudad">
                                @error('ciudad')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-end mt-4">
            <button type="submit"
                    class="btn btn-primary btn-lg px-5"
                    wire:loading.attr="disabled"
                    wire:target="guardar,logo">
                Guardar configuración
            </button>
        </div>

    </form>
</div>