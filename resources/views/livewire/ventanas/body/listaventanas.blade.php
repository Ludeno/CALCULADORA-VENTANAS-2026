<div>

    <div class="row row-cards mt-2 mb-2">
        <div class="space-y">

            <!-- ventanas -->
            @foreach ($cotizaciones as $cotizacion)
            <div class="card">
                <div class="row g-0">
                    <div class="col-auto">
                        <div class="card-body">
                            <div class="avatar avatar-md" style="background-image: url('{{ asset('img/ludeno.png') }}');"></div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card-body ps-0">
                            <div class="row">
                                <div class="col">
                                    <h3 class="mb-0">
                                        <a href="#">
                                            {{ $cotizacion['id_cotizacion'] }} -
                                            {{ $cotizacion['clientes']['apellido_paterno'] }}
                                            {{ $cotizacion['clientes']['apellido_materno'] }}
                                            {{ $cotizacion['clientes']['nombre']  }}
                                        </a>
                                    </h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md">
                                    <div class="mt-3 list-inline list-inline-dots mb-0 text-secondary">
                                        <div class="list-inline-item">
                                            <i class="ti ti-id-badge-2"></i>
                                            {{ $cotizacion['clientes']['ci'] }}
                                        </div>
                                        <div class="list-inline-item">
                                            <i class="ti ti-phone"></i>
                                            {{ $cotizacion['clientes']['celular'] }}
                                        </div>
                                        <div class="list-inline-item">
                                            <i class="ti ti-report-money"></i>
                                            {{ $cotizacion['total_bs'] }} Bs
                                        </div>
                                        <div class="list-inline-item">
                                            <i class="ti ti-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($cotizacion['created_at'])->format('Y-m-d') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-auto mt-2">
                                    <!-- boton para editar -->
                                    <a href="#"
                                        class="btn btn-primary mt-2">
                                        Editar
                                    </a>

                                    <!-- pdf cliente -->
                                    <a href="{{ route('pdf.cotizacion_cliente', $cotizacion['id_cotizacion']) }}"
                                        target="_blank"
                                        class="btn btn-success mt-2">
                                        PDF Cliente
                                    </a>

                                    <!-- boton para el pdf  -->
                                    <a href="{{ route('pdf.cotizacion', $cotizacion['id_cotizacion']) }}"
                                        target="_blank"
                                        class="btn btn-purple mt-2">
                                        PDF Completo
                                    </a>

                                    <!-- boton para ver el informe de corte de perfiles y vidrios -->
                                    <a href="{{ route('pdf.ic_perfiles_y_vidrios', $cotizacion['id_cotizacion']) }}"
                                        target="_blank"
                                        class="btn btn-azure mt-2">
                                        Inf. de Cortes
                                    </a>

                                    <!-- boton para elimanar -->
                                    <a href="#"
                                        class="btn btn-red mt-2">
                                        Eliminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- end ventanas -->

        </div>
    </div>

</div>