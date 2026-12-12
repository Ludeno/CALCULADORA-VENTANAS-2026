
<div>
    <style>
        /* Contenedor principal */
        .imginicio-card {
            margin-top: 24px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid #dbe5f5;
            box-shadow: 0 12px 30px rgba(7, 25, 75, .12);
        }

        /* Degradado azul oscuro */
        .imginicio-degradado {
            background: linear-gradient(
                115deg,
                #061747 0%,
                #082b82 45%,
                #123acb 78%,
                #071442 100%
            );
            color: #ffffff;
        }

        /* Encabezado */
        .imginicio-header {
            padding: 22px 28px;
        }

        .imginicio-header h3 {
            margin: 0;
            color: #ffffff;
            font-size: 1.8rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .imginicio-header i {
            font-size: 2rem;
        }

        /* Contenido */
        .imginicio-body {
            padding: 28px;
        }

        .imginicio-descripcion {
            color: #64748b;
            font-size: 1.15rem;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        /* Vista previa de imágenes */
        .imginicio-preview {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 26px;
        }

        .imginicio-imagen {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            background: #edf2fa;
            border: 5px solid #ffffff;
            box-shadow: 0 5px 16px rgba(8, 34, 95, .15);
            aspect-ratio: 16 / 9;
        }

        .imginicio-imagen img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Panel de selección */
        .imginicio-panel {
            border-radius: 18px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .imginicio-panel::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -80px;
            width: 260px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            pointer-events: none;
        }

        .imginicio-panel-titulo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.45rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 18px;
        }

        .imginicio-panel-titulo i {
            font-size: 1.7rem;
        }

        /* Selector personalizado */
        .imginicio-selector {
            display: flex;
            align-items: center;
            min-height: 56px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #b7c9f7;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .imginicio-boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 22px;
            min-height: 56px;
            background: linear-gradient(
                120deg,
                #123bd8,
                #061a63
            );
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: filter .2s ease;
        }

        .imginicio-boton:hover {
            filter: brightness(1.18);
        }

        .imginicio-boton:focus-within {
            outline: 3px solid #93c5fd;
            outline-offset: -3px;
        }

        .imginicio-boton input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .imginicio-archivo {
            color: #334155;
            padding: 12px 18px;
            font-size: 1rem;
            overflow-wrap: anywhere;
        }

        .imginicio-ayuda {
            margin-top: 16px;
            color: #ffffff;
            font-size: 1rem;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .imginicio-ayuda i {
            color: #7dd3fc;
            margin-right: 6px;
        }

        .imginicio-cargando {
            margin-top: 16px;
            padding: 12px 16px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .15);
            color: #ffffff;
            font-weight: 600;
        }

        /* Adaptación para celulares */
        @media (max-width: 767.98px) {
            .imginicio-header {
                padding: 18px;
            }

            .imginicio-header h3 {
                font-size: 1.5rem;
            }

            .imginicio-body {
                padding: 16px;
            }

            .imginicio-preview {
                grid-template-columns: 1fr;
            }

            .imginicio-panel {
                padding: 18px;
            }

            .imginicio-selector {
                flex-direction: column;
                align-items: stretch;
            }

            .imginicio-boton {
                width: 100%;
            }

            .imginicio-archivo {
                text-align: center;
            }
        }
    </style>

    <div class="imginicio-card" id="imagen-inicio">

        {{-- Encabezado azul oscuro --}}
        <div class="imginicio-header imginicio-degradado">
            <h3>
                <i class="ti ti-photo"></i>
                Imagen de inicio
            </h3>
        </div>

        <div class="imginicio-body">

            {{-- Descripción --}}
            <p class="imginicio-descripcion">
                Selecciona hasta 3 imágenes para el carrusel
                de la página Inicio. Formatos PNG, JPG o WebP;
                máximo 4 MB por imagen.
            </p>

            {{-- Mensaje de confirmación --}}
            @if (session()->has('success'))
                <div class="alert alert-success fs-5" role="status">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Mensaje de error --}}
            @if ($errors->any())
                <div class="alert alert-danger fs-5" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Imágenes actuales --}}
            <div class="imginicio-preview">
                @foreach ($imagenes as $i => $url)
                    <div class="imginicio-imagen"
                         wire:key="imagen-actual-{{ $i }}">

                        <img
                            src="{{ $url }}"
                            alt="Imagen actual de inicio {{ $i + 1 }}"
                        >

                    </div>
                @endforeach
            </div>

            {{-- Panel para cambiar imágenes --}}
            <div class="imginicio-panel imginicio-degradado">

                <div class="imginicio-panel-titulo">
                    <i class="ti ti-upload"></i>
                    Cambiar imágenes del carrusel
                </div>

                <div class="imginicio-selector">

                    <label class="imginicio-boton"
                           for="personalizacion-imagenes-inicio">

                        <i class="ti ti-folder-open"></i>
                        Elegir archivos

                        <input
                            id="personalizacion-imagenes-inicio"
                            type="file"
                            wire:model="nuevas"
                            accept=".png,.jpg,.jpeg,.webp"
                            multiple
                            x-data
                            x-on:change="
                                $el.closest('.imginicio-selector')
                                   .querySelector('.imginicio-archivo')
                                   .textContent =
                                   $el.files.length
                                   ? Array.from($el.files).map(f => f.name).join(', ')
                                   : 'Ningún archivo seleccionado'
                            "
                        >
                    </label>

                    <span class="imginicio-archivo">
                        Ningún archivo seleccionado
                    </span>

                </div>

                <div class="imginicio-ayuda">
                    <i class="ti ti-info-circle"></i>
                    Al seleccionar las imágenes se guardarán
                    automáticamente y reemplazarán las anteriores.
                    Para obtener mejores resultados, utiliza
                    imágenes horizontales de proporción 16:9.
                </div>

                <div
                    wire:loading
                    wire:target="nuevas"
                    class="imginicio-cargando"
                    role="status"
                >
                    <i class="ti ti-loader me-2"></i>
                    Subiendo imágenes...
                </div>

            </div>

        </div>

    </div>
</div>9
