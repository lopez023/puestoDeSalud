@extends('layout')

@section('title','Editar Actualización de Insumo')

@section('content')
<h1>Editar Actualización de Insumo</h1>

<form action="{{ route('actualizaciones.update', $actualizacion->id) }}" method="POST">
    @csrf
    @method('PUT')

    @include('actualizaciones.form')

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('actualizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
