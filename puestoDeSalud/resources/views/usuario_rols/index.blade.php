@extends('layout')

@section('title','Usuarios y Roles')
@section('content')

<h1>Usuarios y sus Roles</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Roles</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usuarios as $u)
        <tr>
            <td>{{ $u->usuario }}</td>
            <td>
                @foreach($u->roles as $r)
                    <span class="badge bg-primary">{{ $r->Rol }}</span>
                @endforeach
            </td>
            <td>
                <a href="{{ route('usuario-rols.edit', $u) }}" class="btn btn-warning btn-sm">Editar Roles</a>

                <form action="{{ route('usuario-rols.destroy', $u) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar todos los roles del usuario?')">Eliminar Roles</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
