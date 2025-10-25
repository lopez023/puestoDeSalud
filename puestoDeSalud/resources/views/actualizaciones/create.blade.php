@extends('layout')

@section('title','Agregar Actualización de Insumo')

@section('content')
<h1>Agregar Actualización de Insumo</h1>

<form action="{{ route('actualizaciones.store') }}" method="POST">
    @csrf

    @include('actualizaciones.form')

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('actualizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
