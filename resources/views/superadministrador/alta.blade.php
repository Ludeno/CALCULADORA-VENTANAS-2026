<details class="card sa-formulario">

    <summary class="sa-titulo">

        + Registrar nueva empresa

    </summary>

    <form method="POST"
          action="{{ route('superadmin.empresas.guardar') }}">

        @csrf

        <h3>Datos de la empresa</h3>

        <div class="sa-grid">

            <label>

                Nombre de la empresa

                <input type="text"
                       name="nombre"
                       maxlength="150"
                       value="{{ old('nombre') }}"
                       required>

            </label>

            <label>

                Identificador de la empresa

                <input type="text"
                       name="slug"
                       maxlength="100"
                       placeholder="empresa-demo"
                       pattern="[a-z0-9]+(-[a-z0-9]+)*"
                       value="{{ old('slug') }}"
                       required>

            </label>

            <label>

                NIT (opcional)

                <input type="text"
                       name="nit"
                       maxlength="30"
                       value="{{ old('nit') }}">

            </label>

            <label>

                Correo de la empresa (opcional)

                <input type="email"
                       name="correo"
                       maxlength="255"
                       value="{{ old('correo') }}">

            </label>

            <label>

                Telefono (opcional)

                <input type="text"
                       name="telefono"
                       maxlength="30"
                       value="{{ old('telefono') }}">

            </label>

            <label>

                Direccion (opcional)

                <input type="text"
                       name="direccion"
                       maxlength="255"
                       value="{{ old('direccion') }}">

            </label>

        </div>

        <h3>Cuenta del administrador</h3>

        <div class="sa-grid">

            <label>

                Nombre del administrador

                <input type="text"
                       name="admin_nombre"
                       maxlength="255"
                       value="{{ old('admin_nombre') }}"
                       required>

            </label>

            <label>

                Correo del administrador

                <input type="email"
                       name="admin_email"
                       maxlength="255"
                       value="{{ old('admin_email') }}"
                       required>

            </label>

            <label>

                Contrasena

                <input type="password"
                       name="password"
                       minlength="16"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

            </label>

            <label>

                Confirmar contrasena

                <input type="password"
                       name="password_confirmation"
                       minlength="16"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

            </label>

        </div>

        <p class="sa-ayuda">

            Utiliza entre 16 y 72 caracteres, con letras,
            numeros y simbolos, sin espacios.

        </p>

        <p class="sa-ayuda">

            La empresa se registrara inicialmente deshabilitada.
            Despues deberas registrar su pago y habilitarla.

        </p>

        <button type="submit" class="sa-btn">

            Registrar empresa

        </button>

    </form>

</details>