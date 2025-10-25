@extends('layout')

@section('title','Editar Rol')
@section('content')

<h2>Editar Rol</h2>

<form action="{{ route('roles.update', $role) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Rol:</label>
        <input type="text" name="Rol" class="form-control" value="{{ $role->Rol }}" required>
    </div>

    <div class="mb-3">
        <label>Descripción:</label>
        <textarea name="descripcion" class="form-control">{{ $role->descripcion }}</textarea>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
