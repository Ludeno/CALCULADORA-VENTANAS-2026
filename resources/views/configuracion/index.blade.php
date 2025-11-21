@extends('tablar::page')

@section('content')

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">

                <!-- Page pre-title -->
                <div class="page-pretitle">
                    CALCULADORA L 20 - L 25
                </div>
                <h2 class="page-title">
                    Configuración
                </h2>

            </div>
            <!-- Page title actions -->
            <div class="col-12 col-md-auto ms-auto d-print-none">
                <div class="btn-list">
                    <span class="d-none d-sm-inline">
                        <a href="#" class="btn btn-white">
                            New view
                        </a>
                    </span>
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
                        Create new report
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
                </div>
            </div>

        </div>
    </div>
</div>


<!-- Page body -->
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

                        <!-- Descuentos de l20 l25 -->
                        <div class="row">

                            <!-- l20 -->
                            <div class="col-xl-6">
                                <h3>Descuentos de L20</h3>

                                <form>
                                    <!-- riel inferior -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Riel Superior</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- riel inferior -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Riel Inferior</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- jamba -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Jamba</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- parante -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Parante</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- gancho -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Gancho</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- zocalo -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Zocalo</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- union de la hoja -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Union de la Hoja</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- boton de actualizar -->
                                    <button type="submit" class="btn btn-primary mb-3">Actualizar Descuentos de L20</button>
                                </form>

                            </div>
                            <!-- end l20 -->

                            <!-- l25 -->
                            <div class="col-xl-6">
                                <h3>Descuentos de L25.</h3>

                                <form>
                                    <!-- riel inferior -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Riel Superior</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- riel inferior -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Riel Inferior</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- jamba -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Jamba</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- parante -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Parante</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- gancho -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Gancho</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- zocalo -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Zocalo</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- union de la hoja -->
                                    <div class="mb-3">
                                        <label for="" class="form-label">Union de la Hoja</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name=""
                                            id=""
                                            step="0.01" />
                                    </div>

                                    <!-- boton de actualizar -->
                                    <button type="submit" class="btn btn-primary mb-3">Actualizar Descuentos de L25</button>
                                </form>

                            </div>
                            <!-- end l25 -->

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
                                                    Añadir Perfileria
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
                                                <tr>

                                                    <td>
                                                        <input class="form-check-input m-0 align-middle table-selectable-check" type="checkbox" aria-label="Select invoice" value="true">
                                                    </td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        <select class="form-select" aria-label="Default select example">
                                                            <option value="1">Editar</option>
                                                            <option value="2">Eliminar</option>
                                                        </select>
                                                    </td>

                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- end body card -->

                                    <!-- footer card -->
                                    <div class="card-footer d-flex align-items-center">
                                        <div class="dropdown">
                                            <a class="btn dropdown-toggle" data-bs-toggle="dropdown">
                                                <span id="page-count" class="me-1">20</span>
                                                <span>records</span>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="10">10 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="20">20 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="50">50 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="100">100 records</a>
                                            </div>
                                        </div>
                                        <ul class="pagination m-0 ms-auto">
                                            <li class="page-item active"><a class="page-link cursor-pointer" data-i="1" data-page="20">1</a></li>
                                            <li class="page-item"><a class="page-link cursor-pointer" data-i="2" data-page="20">2</a></li>
                                            <li class="page-item disabled"><a class="page-link cursor-pointer">...</a></li>
                                            <li class="page-item"><a class="page-link cursor-pointer" data-i="7" data-page="20">7</a></li>
                                        </ul>
                                    </div>
                                    <!-- end footer card -->

                                </div>
                            </div>
                        </div>
                        <!-- end de perfileria -->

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
                                                    Añadir Perfileria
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
                                                <tr>

                                                    <td>
                                                        <input class="form-check-input m-0 align-middle table-selectable-check" type="checkbox" aria-label="Select invoice" value="true">
                                                    </td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        <select class="form-select" aria-label="Default select example">
                                                            <option value="1">Editar</option>
                                                            <option value="2">Eliminar</option>
                                                        </select>
                                                    </td>

                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- end body card -->

                                    <!-- footer card -->
                                    <div class="card-footer d-flex align-items-center">
                                        <div class="dropdown">
                                            <a class="btn dropdown-toggle" data-bs-toggle="dropdown">
                                                <span id="page-count" class="me-1">20</span>
                                                <span>records</span>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="10">10 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="20">20 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="50">50 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="100">100 records</a>
                                            </div>
                                        </div>
                                        <ul class="pagination m-0 ms-auto">
                                            <li class="page-item active"><a class="page-link cursor-pointer" data-i="1" data-page="20">1</a></li>
                                            <li class="page-item"><a class="page-link cursor-pointer" data-i="2" data-page="20">2</a></li>
                                            <li class="page-item disabled"><a class="page-link cursor-pointer">...</a></li>
                                            <li class="page-item"><a class="page-link cursor-pointer" data-i="7" data-page="20">7</a></li>
                                        </ul>
                                    </div>
                                    <!-- end footer card -->

                                </div>
                            </div>
                        </div>
                        <!-- end configuracion de accesorios -->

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
                                                    Añadir Perfileria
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
                                                <tr>

                                                    <td>
                                                        <input class="form-check-input m-0 align-middle table-selectable-check" type="checkbox" aria-label="Select invoice" value="true">
                                                    </td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        <select class="form-select" aria-label="Default select example">
                                                            <option value="1">Editar</option>
                                                            <option value="2">Eliminar</option>
                                                        </select>
                                                    </td>

                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- end body card -->

                                    <!-- footer card -->
                                    <div class="card-footer d-flex align-items-center">
                                        <div class="dropdown">
                                            <a class="btn dropdown-toggle" data-bs-toggle="dropdown">
                                                <span id="page-count" class="me-1">20</span>
                                                <span>records</span>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="10">10 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="20">20 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="50">50 records</a>
                                                <a class="dropdown-item" onclick="setPageListItems(event)" data-value="100">100 records</a>
                                            </div>
                                        </div>
                                        <ul class="pagination m-0 ms-auto">
                                            <li class="page-item active"><a class="page-link cursor-pointer" data-i="1" data-page="20">1</a></li>
                                            <li class="page-item"><a class="page-link cursor-pointer" data-i="2" data-page="20">2</a></li>
                                            <li class="page-item disabled"><a class="page-link cursor-pointer">...</a></li>
                                            <li class="page-item"><a class="page-link cursor-pointer" data-i="7" data-page="20">7</a></li>
                                        </ul>
                                    </div>
                                    <!-- end footer card -->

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

@endsection