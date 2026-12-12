<div class="sa-acciones">

    @if(array_key_exists('activo', $empresa))

        <form method="POST"
              action="{{ route('superadmin.empresas.estado', ['id' => $id]) }}"
              onsubmit="return confirm('Confirmar el cambio de acceso de esta empresa?');">

            @csrf

            @method('PATCH')

            <input type="hidden"
                   name="activo"
                   value="{{ $empresa['activo'] ? '0' : '1' }}">

            <button type="submit"
                    class="sa-btn {{ $empresa['activo'] ? 'sa-rojo' : 'sa-verde' }}">

                {{ $empresa['activo']
                    ? 'Suspender'
                    : 'Habilitar' }}

            </button>

        </form>

    @endif

    @if(($empresa['requiere_suscripcion'] ?? true)
        && ($empresa['estado'] ?? '') !== 'interna')

        <details class="sa-renovar">

            <summary class="sa-btn">

                Registrar pago y renovar

            </summary>

            <form method="POST"
                  action="{{ route('superadmin.empresas.renovar', ['id' => $id]) }}"
                  onsubmit="return confirm('Confirmas que recibiste este pago?');">

                @csrf

                <label>

                    Periodo

                    <select name="periodo" required>

                        <option value="mensual">
                            Mensual
                        </option>

                        <option value="anual">
                            Anual
                        </option>

                    </select>

                </label>

                <label>

                    Importe (Bs)

                    <input type="number"
                           name="importe"
                           min="0.01"
                           max="9999999999.99"
                           step="0.01"
                           required>

                </label>

                <label>

                    Medio de pago

                    <select name="medio" required>

                        <option value="qr">QR</option>

                        <option value="transferencia">
                            Transferencia
                        </option>

                        <option value="efectivo">
                            Efectivo
                        </option>

                        <option value="otro">Otro</option>

                    </select>

                </label>

                <label>

                    Referencia del pago

                    <input type="text"
                           name="referencia"
                           maxlength="100"
                           placeholder="COMPROBANTE-001"
                           pattern="[A-Za-z0-9._\-]+"
                           required>

                </label>

                <label>

                    Observacion (opcional)

                    <textarea name="observacion"
                              maxlength="500"
                              rows="2"></textarea>

                </label>

                <p class="sa-ayuda">

                    Registra solamente pagos recibidos.
                    La renovacion no habilita automaticamente
                    a una empresa suspendida.

                </p>

                <button type="submit" class="sa-btn">

                    Confirmar pago

                </button>

            </form>

        </details>

    @endif

</div>