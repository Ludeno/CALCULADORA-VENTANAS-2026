<div>

    <div class="page-body">
        <div class="container-xl">

            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="card">

                        <!-- card header -->
                        <div class="card-header">
                            <h2 class="card-title">Todas las Configuraciones</h2>
                        </div>
                        <!-- end card header -->

                        <!-- card body -->
                        <div class="card-body border-bottom py-3">

                            <!-- VISTA DESCUENTOS -->

                            <!-- END DESCUENTOS -->

                            <!-- Descuentos de l20 l25 -->
                            <div class="row">

                                <!-- l20 -->
                                <div class="col-xl-4">

                                    <div class="card mb-2">
                                        <div class="card-header">
                                            <h3 class="card-title">Descuentos de L - 20</h3>
                                        </div>
                                        <table class="table card-table table-vcenter">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Descuento</th>
                                                    <th>Unidad de Medida</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($descuentos_20 as $l20)
                                                <tr>
                                                    <td>{{ $l20->materiales->material }}</td>
                                                    <td>{{ $l20->descuento }}</td>
                                                    <td>{{ $l20->unidadmedidas->unidad_medida }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                                <!-- end l20 -->

                                <!-- l25 -->
                                <div class="col-xl-4">

                                    <div class="card mb-2">
                                        <div class="card-header">
                                            <h3 class="card-title">Descuentos de L - 25</h3>
                                        </div>
                                        <table class="table card-table table-vcenter">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Descuento</th>
                                                    <th>Unidad de Medida</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($descuentos_25 as $l25)
                                                <tr>
                                                    <td>{{ $l25->materiales->material }}</td>
                                                    <td>{{ $l25->descuento }}</td>
                                                    <td>{{ $l25->unidadmedidas->unidad_medida }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                                <!-- end l25 -->

                                <!-- DESCUENTOS VIDRIO -->
                                <div class="col-xl-4">

                                <!-- VIDRIO L20 -->
                                    <div class="card mb-2">
                                        <div class="card-header">
                                            <h3 class="card-title">Descuentos Vidros L - 25</h3>
                                        </div>
                                        <table class="table card-table table-vcenter">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Descuento</th>
                                                    <th>Unidad de Medida</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($vidrios_20 as $v20)
                                                <tr>
                                                    <td>{{ $v20->materiales->material }}</td>
                                                    <td>{{ $v20->descuento }}</td>
                                                    <td>{{ $v20->unidadmedidas->unidad_medida }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- end VIDRIO L20 -->

                                    <!-- VIDRIO L25 -->
                                    <div class="card mb-2">
                                        <div class="card-header">
                                            <h3 class="card-title">Descuentos Vidrios L - 25</h3>
                                        </div>
                                        <table class="table card-table table-vcenter">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>Descuento</th>
                                                    <th>Unidad de Medida</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($vidrios_25 as $v25)
                                                <tr>
                                                    <td>{{ $v25->materiales->material }}</td>
                                                    <td>{{ $v25->descuento }}</td>
                                                    <td>{{ $v25->unidadmedidas->unidad_medida }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- end VIDRIO L25 -->

                                </div>
                                <!-- end DESCUENTO VIDRIO -->

                            </div>
                            <!-- end configuraciones l20 l25 -->

                            <hr>

                            <!-- configuracion de dolares -->
                            <div class="row">

                                <!-- config dolares -->
                                <div class="col-xl-6">
                                    <h3>Configuracion de Dolares</h3>

                                    <form>
                                        <!-- dolares -->
                                        <div class="mb-3">
                                            <label for="" class="form-label">Cambio de Dolares</label>
                                            <input
                                                type="number"
                                                class="form-control"
                                                name=""
                                                id=""
                                                placeholder="Ejemplo: 10.51"
                                                step="0.01" />
                                        </div>

                                        <!-- boton de actualizar -->
                                        <button type="submit" class="btn btn-success">Actualizar Dolares</button>
                                    </form>

                                </div>
                                <!-- end config dolares -->

                            </div>
                            <!-- end configuracion de dolares -->

                            <hr>

                            <h3>Configuraciones de Materia Prima</h3>
                            <!-- configuracion de materia prima -->

                            <!-- configuracion de perfileria -->
                            <div class="card">
                                <div class="card-table">
                                    <div class="card-header">
                                        <div class="row w-full">
                                            <div class="col">
                                                <h3 class="card-title mb-0">Perfileria</h3>
                                                <p class="text-secondary m-0">Materia Prima</p>
                                            </div>

                                            <!-- nav card -->
                                            <div class="col-md-auto col-sm-12">
                                                <div class="ms-auto d-flex flex-wrap btn-list">

                                                    <!-- buscador -->
                                                    <div class="input-group input-group-flat w-auto">
                                                        <span class="input-group-text">
                                                            <!-- Download SVG icon from http://tabler.io/icons/icon/search -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                                                <path d="M21 21l-6 -6"></path>
                                                            </svg>
                                                        </span>
                                                        <input id="advanced-table-search" type="text" class="form-control" autocomplete="off">
                                                        <span class="input-group-text">
                                                            <kbd>ctrl + K</kbd>
                                                        </span>
                                                    </div>
                                                    <!-- end buscador -->

                                                    <!-- boton de añadir -->
                                                    <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                                        data-bs-target="#modal-report">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                        </svg>
                                                        Nueva Perfileria
                                                    </a>
                                                    <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                                        data-bs-target="#modal-report" aria-label="Create new report">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                        </svg>
                                                    </a>
                                                    <!-- end de boton de añadir -->

                                                </div>
                                            </div>
                                            <!-- end nav card -->

                                        </div>
                                    </div>
                                    <div id="advanced-table">

                                        <!-- body card -->
                                        <div class="table-responsive">
                                            <table class="table table-vcenter table-selectable">
                                                <thead>
                                                    <tr>
                                                        <th class="w-1"></th>
                                                        <th>
                                                            N°
                                                        </th>
                                                        <th>
                                                            Perfileria
                                                        </th>
                                                        <th>
                                                            Unidad/Medida
                                                        </th>
                                                        <th>
                                                            Precio Unitario
                                                        </th>
                                                        <!-- opciones de acciones -->
                                                        <th>
                                                            Acciones
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody class="table-tbody">

                                                    @foreach ($perfilerias as $perfileria)
                                                    <tr>

                                                        <td>
                                                            <input class="form-check-input m-0 align-middle table-selectable-check" type="checkbox" aria-label="Select invoice" value="true">
                                                        </td>

                                                        <td>{{ $perfileria->id_perfil }}</td>
                                                        <td>{{ $perfileria->perfileria }}</td>
                                                        <td>{{ $perfileria->unidadmedidas->unidad_medida }}</td>
                                                        <td>{{ $perfileria->precio_unitario }} Bs</td>
                                                        <td>
                                                            <select class="form-select" aria-label="Default select example">
                                                                <option value="1">Editar</option>
                                                                <option value="2">Eliminar</option>
                                                            </select>
                                                        </td>

                                                    </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end body card -->

                                    </div>
                                </div>
                            </div>
                            <!-- end de perfileria -->

                            <hr>

                            <!-- configuracion de accesorios -->
                            <div class="card">
                                <div class="card-table">
                                    <div class="card-header">
                                        <div class="row w-full">
                                            <div class="col">
                                                <h3 class="card-title mb-0">Accesorios</h3>
                                                <p class="text-secondary m-0">Materia Prima</p>
                                            </div>

                                            <!-- nav card -->
                                            <div class="col-md-auto col-sm-12">
                                                <div class="ms-auto d-flex flex-wrap btn-list">

                                                    <!-- buscador -->
                                                    <div class="input-group input-group-flat w-auto">
                                                        <span class="input-group-text">
                                                            <!-- Download SVG icon from http://tabler.io/icons/icon/search -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                                                <path d="M21 21l-6 -6"></path>
                                                            </svg>
                                                        </span>
                                                        <input id="advanced-table-search" type="text" class="form-control" autocomplete="off">
                                                        <span class="input-group-text">
                                                            <kbd>ctrl + K</kbd>
                                                        </span>
                                                    </div>
                                                    <!-- end buscador -->

                                                    <!-- boton de añadir -->
                                                    <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                                        data-bs-target="#modal-report">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                        </svg>
                                                        Nuevo Accesorio
                                                    </a>
                                                    <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                                        data-bs-target="#modal-report" aria-label="Create new report">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                        </svg>
                                                    </a>
                                                    <!-- end de boton de añadir -->

                                                </div>
                                            </div>
                                            <!-- end nav card -->

                                        </div>
                                    </div>
                                    <div id="advanced-table">

                                        <!-- body card -->
                                        <div class="table-responsive">
                                            <table class="table table-vcenter table-selectable">
                                                <thead>
                                                    <tr>
                                                        <th class="w-1"></th>
                                                        <th>
                                                            N°
                                                        </th>
                                                        <th>
                                                            Perfileria
                                                        </th>
                                                        <th>
                                                            Unidad/Medida
                                                        </th>
                                                        <th>
                                                            Precio Unitario
                                                        </th>
                                                        <!-- opciones de acciones -->
                                                        <th>
                                                            Acciones
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody class="table-tbody">

                                                    @foreach ($accesorios as $accesorio)
                                                    <tr>

                                                        <td>
                                                            <input class="form-check-input m-0 align-middle table-selectable-check" type="checkbox" aria-label="Select invoice" value="true">
                                                        </td>

                                                        <td>{{ $accesorio->id_accesorio }}</td>
                                                        <td>{{ $accesorio->accesorio }}</td>
                                                        <td>{{ $accesorio->unidadmedidas->unidad_medida }}</td>
                                                        <td>{{ $accesorio->precio_unitario }} Bs</td>
                                                        <td>
                                                            <select class="form-select" aria-label="Default select example">
                                                                <option value="1">Editar</option>
                                                                <option value="2">Eliminar</option>
                                                            </select>
                                                        </td>

                                                    </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end body card -->

                                    </div>
                                </div>
                            </div>
                            <!-- end configuracion de accesorios -->

                            <hr>

                            <!-- configuracion de vidrios (revestimiento) -->
                            <div class="card">
                                <div class="card-table">
                                    <div class="card-header">
                                        <div class="row w-full">
                                            <div class="col">
                                                <h3 class="card-title mb-0">Revestimiento</h3>
                                                <p class="text-secondary m-0">Materia Prima</p>
                                            </div>

                                            <!-- nav card -->
                                            <div class="col-md-auto col-sm-12">
                                                <div class="ms-auto d-flex flex-wrap btn-list">

                                                    <!-- buscador -->
                                                    <div class="input-group input-group-flat w-auto">
                                                        <span class="input-group-text">
                                                            <!-- Download SVG icon from http://tabler.io/icons/icon/search -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1">
                                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                                                <path d="M21 21l-6 -6"></path>
                                                            </svg>
                                                        </span>
                                                        <input id="advanced-table-search" type="text" class="form-control" autocomplete="off">
                                                        <span class="input-group-text">
                                                            <kbd>ctrl + K</kbd>
                                                        </span>
                                                    </div>
                                                    <!-- end buscador -->

                                                    <!-- boton de añadir -->
                                                    <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal"
                                                        data-bs-target="#modal-report">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                        </svg>
                                                        Nuevo Revestimiento
                                                    </a>
                                                    <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal"
                                                        data-bs-target="#modal-report" aria-label="Create new report">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                        </svg>
                                                    </a>
                                                    <!-- end de boton de añadir -->

                                                </div>
                                            </div>
                                            <!-- end nav card -->

                                        </div>
                                    </div>
                                    <div id="advanced-table">

                                        <!-- body card -->
                                        <div class="table-responsive">
                                            <table class="table table-vcenter table-selectable">
                                                <thead>
                                                    <tr>
                                                        <th class="w-1"></th>
                                                        <th>
                                                            N°
                                                        </th>
                                                        <th>
                                                            Perfileria
                                                        </th>
                                                        <th>
                                                            Unidad/Medida
                                                        </th>
                                                        <th>
                                                            Precio Unitario
                                                        </th>
                                                        <!-- opciones de acciones -->
                                                        <th>
                                                            Acciones
                                                        </th>

                                                    </tr>
                                                </thead>
                                                <tbody class="table-tbody">

                                                    @foreach ($revestimientos as $revestimiento)
                                                    <tr>

                                                        <td>
                                                            <input class="form-check-input m-0 align-middle table-selectable-check" type="checkbox" aria-label="Select invoice" value="true">
                                                        </td>

                                                        <td>{{ $revestimiento->id_revestimiento }}</td>
                                                        <td>{{ $revestimiento->revestimiento }}</td>
                                                        <td>{{ $revestimiento->unidadmedidas->unidad_medida }}</td>
                                                        <td>{{ $revestimiento->precio_unitario }} Bs</td>
                                                        <td>
                                                            <select class="form-select" aria-label="Default select example">
                                                                <option value="1">Editar</option>
                                                                <option value="2">Eliminar</option>
                                                            </select>
                                                        </td>

                                                    </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end body card -->

                                    </div>
                                </div>
                            </div>
                            <!-- end de configuracion de vidrios (revestimiento) -->

                            <!-- end configuraciones de materia prima -->

                        </div>
                        <!-- end card body -->

                        <!-- footer start -->
                        <div class="card-footer d-flex align-items-center">
                            <!-- footer -->
                        </div>
                        <!-- end footer -->
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>