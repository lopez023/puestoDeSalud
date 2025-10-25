@extends('layout')

@section('title','Crear Rol')
@section('content')

<h2>Crear Rol</h2>

<form action="{{ route('roles.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Rol:</label>
        <input type="text" name="Rol" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descripción:</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
