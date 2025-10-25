<div class="row">
    <div class="col-md-6">

        <label>Nombre:</label>
        <input type="text" name="nombre" class="form-control" value="{{ old('nombre',$medicamento->nombre ?? '') }}" required>

        <label class="mt-2">Descripción:</label>
        <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion',$medicamento->descripcion ?? '') }}" required>

        <label class="mt-2">Stock Actual:</label>
        <input type="number" name="stockActual" class="form-control" value="{{ old('stockActual',$medicamento->stockActual ?? '') }}" required>

        <label class="mt-2">Stock Mínimo:</label>
        <input type="number" name="stockMinimo" class="form-control" value="{{ old('stockMinimo',$medicamento->stockMinimo ?? '') }}" required>

        <label class="mt-2">Unidad de Medida:</label>
        <input type="text" name="unidadDeMedida" class="form-control" value="{{ old('unidadDeMedida',$medicamento->unidadDeMedida ?? '') }}" required>

    </div>
</div>
