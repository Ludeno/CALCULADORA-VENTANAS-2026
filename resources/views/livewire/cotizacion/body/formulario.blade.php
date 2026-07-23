<div>

    <form wire:submit.prevent="cotizacion">
        <!-- alto -->
        <div class="mb-3">
            <label class="form-label">Alto(cm)</label>
            <input type="number" class="form-control" step="0.01" wire:model="alto">
            @error('alto') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- ancho -->
        <div class="mb-3">
            <label class="form-label">Ancho(cm)</label>
            <input type="number" class="form-control" step="0.01" wire:model="ancho">
            @error('ancho') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- cantidad de hojas -->
        <div class="mb-3">
            <label class="form-label">Cantidad de Hojas</label>
            <select class="form-select" wire:model="cantidad_hojas">
                <option value="">Seleccione la cantidad</option>
                <option value="2"> 2</option>
                <option value="3"> 3</option>
                <option value="4"> 4</option>
            </select>
            @error('cantidad_hojas') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- cantidad de ventanas -->
        <div class="mb-3">
            <label class="form-label">Cantidad de Ventanas</label>
            <input type="number" class="form-control" wire:model="cantidad_ventanas">
            @error('cantidad_ventanas') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- linea 20 o 25 -->
        <div class="mb-3">
            <label class="form-label">Linea</label>
            <select class="form-select" wire:model="option_linea">
                <option value="">Seleccione una linea</option>
                <option value="20">Linea 20</option>
                <option value="25">Linea 25</option>
            </select>
            @error('option_linea') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- color de vidrios -->
        <div class="mb-3">
            <label class="form-label">Color de vidrios</label>
            <select class="form-select" wire:model="option_revestimiento">
                <option value="0" selected>Seleccione un revestimiento</option>
                @foreach($revestimientos as $revestimiento)
                <option value="{{ $revestimiento['id_precio_vidrio'] }}">
                    {{ $revestimiento['tipo_vidrio'] }} - {{ $revestimiento['precio'] }} Bs
                </option>
                @endforeach
            </select>
            @error('option_revestimiento') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- boton para enviar -->
        <button type="submit" class="btn btn-primary mb-3">
            <i class="ti ti-plus"></i>
            Añadir
        </button>
    </form>

</div>