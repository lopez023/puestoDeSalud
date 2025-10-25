<div class="mb-3">
    <label>Usuario:</label>
    <input type="text" name="usuario" class="form-control" value="{{ old('usuario', $usuario->usuario ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Estado:</label>
    <input type="text" name="estado" class="form-control" value="{{ old('estado', $usuario->estado ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Contraseña:</label>
    <input type="password" name="contrasenia" class="form-control" placeholder="{{ isset($usuario) ? 'Dejar vacío para no cambiar' : '' }}" {{ isset($usuario) ? '' : 'required' }}>
</div>

<div class="mb-3">
    <label>Empleado:</label>
    <select name="id_empleado" class="form-control" required>
        <option value="">Seleccione...</option>
        @foreach($empleados as $e)
            <option value="{{ $e->id }}" {{ (isset($usuario) && $usuario->id_empleado==$e->id) ? 'selected' : '' }}>
                {{ $e->nombre }} {{ $e->apellido }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Roles:</label>
    <select name="roles[]" class="form-control" multiple required>
        @foreach($roles as $r)
            <option value="{{ $r->id }}"
                {{ (isset($usuario) && $usuario->roles->contains($r->id)) ? 'selected' : '' }}>
                {{ $r->nombre }}
            </option>
        @endforeach
    </select>
    <small class="text-muted">Mantenga Ctrl o Cmd para seleccionar múltiples roles</small>
</div>
