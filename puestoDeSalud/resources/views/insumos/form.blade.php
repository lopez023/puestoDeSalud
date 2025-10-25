<div class="mb-3">
    <label>Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre',$insumo->nombre ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Descripción</label>
    <input type="text" name="descripcion" value="{{ old('descripcion',$insumo->descripcion ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Stock Actual</label>
    <input type="number" name="stockActual" value="{{ old('stockActual',$insumo->stockActual ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Stock Mínimo</label>
    <input type="number" name="stockMinimo" value="{{ old('stockMinimo',$insumo->stockMinimo ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Unidad de Medida</label>
    <input type="text" name="unidadDeMedida" value="{{ old('unidadDeMedida',$insumo->unidadDeMedida ?? '') }}" class="form-control">
</div>
