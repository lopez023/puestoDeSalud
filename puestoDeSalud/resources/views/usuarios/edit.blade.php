@extends('layout')

@section('title','Editar Usuario')

@section('content')
<h1>Editar Usuario</h1>

<form action="{{ route('usuarios.update',$usuario) }}" method="POST">
    @csrf @method('PUT')

    <label>Usuario:</label>
    <input type="text" name="usuario" class="form-control" value="{{ $usuario->usuario }}">

    <label>Estado:</label>
    <input type="text" name="estado" class="form-control" value="{{ $usuario->estado }}">

    <label>Nueva Contraseña (opcional):</label>
    <input type="password" name="contrasenia" class="form-control">

    <label>Empleado:</label>
    <select name="id_empleado" class="form-control">
        @foreach($empleados as $empleado)
            <option value="{{ $empleado->id }}" @selected($empleado->id==$usuario->id_empleado)>
                {{ $empleado->nombre }} {{ $empleado->apellido }}
            </option>
        @endforeach
    </select>

    <label>Roles:</label>
    <select name="roles[]" class="form-control" multiple>
        @foreach($roles as $rol)
            <option value="{{ $rol->id }}" @selected($usuario->roles->contains($rol->id))>
                {{ $rol->Rol }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-warning mt-3">Actualizar</button>
</form>
@endsection
