<div class="mb-3">
    <label>Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $empleado->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Apellido</label>
    <input type="text" name="apellido" class="form-control" value="{{ old('apellido', $empleado->apellido ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Especialidad</label>
    <input type="text" name="especialidad" class="form-control" value="{{ old('especialidad', $empleado->especialidad ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Teléfono</label>
    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $empleado->telefono ?? '') }}">
</div>

<div class="mb-3">
    <label>Correo</label>
    <input type="email" name="correo" class="form-control" value="{{ old('correo', $empleado->correo ?? '') }}" required>
</div>
