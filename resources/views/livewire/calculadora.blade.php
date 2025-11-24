<div>

    <!-- card body -->
    <div class="card-body border-bottom py-3">

        <div class="row">
            <!-- creamos el formulario para subir datos -->
            <div class="col-xl-4">
                <h3>Formulario de Cotizaciones</h3>
                <form>
                    <!-- alto -->
                    <div class="mb-3">
                        <label class="form-label">Alto(cm)</label>
                        <input type="text" class="form-control">
                    </div>

                    <!-- ancho -->
                    <div class="mb-3">
                        <label class="form-label">Ancho(cm)</label>
                        <input type="text" class="form-control">
                    </div>

                    <!-- cantidad de hojas -->
                    <div class="mb-3">
                        <label class="form-label">Cantidad de Hojas</label>
                        <input type="text" class="form-control">
                    </div>

                    <!-- cantidad de ventanas -->
                    <div class="mb-3">
                        <label class="form-label">Cantidad de Ventanas</label>
                        <input type="text" class="form-control">
                    </div>

                    <!-- color de vidrios -->
                    <div class="mb-3">
                        <label class="form-label">Color de vidrios</label>
                        <select class="form-select" aria-label="Default select example">
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                        </select>
                    </div>

                    <!-- boton para enviar -->
                    <button type="submit" class="btn btn-primary mb-3">Añadir</button>
                </form>
            </div>
            <!-- end formulario -->

            <!-- tabla para mostrar los datos ya calculados(precotizacion para el cliente) -->
            <div class="col-xl-8 table-responsive">
                <table class="table table-vcenter card-table ">
                    <thead>
                        <tr>
                            <th rowspan="2">Item</th>
                            <th rowspan="2">Detalle</th>
                            <th colspan="2">Dimencion de la ventana</th>
                            <th rowspan="2">Cantidad</th>
                            <th rowspan="2">Subtotal Bs</th>
                            <th rowspan="2">Acciones</th>
                        </tr>
                        <tr>
                            <th>Alto(cm)</th>
                            <th>Ancho(cm)</th>
                        </tr>
                    </thead>
                    <tbody>

                        <!-- los resultados aca -->
                        <tr>
                            <td></td>
                            <td></td>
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
                        <!-- fin de los resultados -->

                        <!-- los totales aca -->
                        <tr>
                        <tr>
                            <td colspan="5" style="text-align: end;">Costo total en Bolivianos</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="5" style="text-align: end;">Costo total en Dolares</td>
                            <td></td>
                        </tr>
                        <!-- fin de los totales -->

                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- end tabla -->
        </div>

    </div>
    <!-- end card body -->

</div>