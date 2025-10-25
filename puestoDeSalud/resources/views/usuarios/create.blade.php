@extends('layout')

@section('title','Nuevo Usuario')

@section('content')
<h1>Registrar Usuario</h1>

<form action="{{ route('usuarios.store') }}" method="POST">
    @csrf

    <label>Usuario:</label>
    <input type="text" name="usuario" class="form-control">

    <label>Estado:</label>
    <input type="text" name="estado" class="form-control">

    <label>Contraseña:</label>
    <input type="password" name="contrasenia" class="form-control">

    <label>Empleado:</label>
    <select name="id_empleado" class="form-control">
        @foreach($empleados as $empleado)
            <option value="{{ $empleado->id }}">{{ $empleado->nombre }} {{ $empleado->apellido }}</option>
        @endforeach
    </select>

    <label>Roles:</label>
    <select name="roles[]" class="form-control" multiple>
        @foreach($roles as $rol)
            <option value="{{ $rol->id }}">{{ $rol->Rol }}</option>
        @endforeach
    </select>

    <button class="btn btn-success mt-3">Guardar</button>
</form>
@endsection
