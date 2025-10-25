<div class="mb-3">
    <label class="form-label">Insumo</label>
    <select name="id_insumo" class="form-select">
        @foreach($insumos as $insumo)
            <option value="{{ $insumo->id }}" {{ (old('id_insumo',$actualizacion->id_insumo ?? '')==$insumo->id)?'selected':'' }}>
                {{ $insumo->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Fecha</label>
    <input type="date" name="fecha" value="{{ old('fecha',$actualizacion->fecha ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Cantidad Agregada</label>
    <input type="number" name="cantidadAgregado" value="{{ old('cantidadAgregado',$actualizacion->cantidadAgregado ?? '') }}" class="form-control">
</div>
