<form action="{{ $action }}" method="POST" class="mt-3">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="mb-3">
        <label class="form-label">Medicamento</label>
        <select name="id_medicamento" class="form-select" required>
            <option value="">Seleccione...</option>
            @foreach($medicamentos as $m)
                <option value="{{ $m->id }}"
                    {{ old('id_medicamento', $actualizacion->id_medicamento ?? '') == $m->id ? 'selected' : '' }}>
                    {{ $m->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control"
               value="{{ old('fecha', $actualizacion->fecha ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Cantidad Agregada</label>
        <input type="number" name="cantidadAgregado" min="1" class="form-control"
               value="{{ old('cantidadAgregado', $actualizacion->cantidadAgregado ?? '') }}" required>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('actualizaciones_medicamentos.index') }}" class="btn btn-secondary">Cancelar</a>

</form>
