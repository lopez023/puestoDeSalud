@extends('layout')

@section('title','Usuarios')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Usuarios</h1>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Nuevo Usuario</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Empleado</th>
            <th>Roles</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->usuario }}</td>
            <td>{{ $usuario->estado }}</td>
            <td>{{ $usuario->empleado->nombre }} {{ $usuario->empleado->apellido }}</td>
            <td>
                @foreach($usuario->roles as $rol)
                    <span class="badge bg-secondary">{{ $rol->Rol }}</span>
                @endforeach
            </td>
            <td>
                <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
