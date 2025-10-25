@extends('layout')

@section('title','Roles')
@section('content')

<h1>Roles</h1>

<a href="{{ route('roles.create') }}" class="btn btn-primary mb-3">Nuevo Rol</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Rol</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $r)
        <tr>
            <td>{{ $r->Rol }}</td>
            <td>{{ $r->descripcion }}</td>
            <td>
                <a href="{{ route('roles.edit', $r) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('roles.destroy', $r) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar rol?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
