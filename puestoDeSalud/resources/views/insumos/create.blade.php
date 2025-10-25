@extends('layout')
@section('title','Crear Insumo')

@section('content')
<h1>Registrar Insumo</h1>

<form action="{{ route('insumos.store') }}" method="POST">
    @csrf
    @include('insumos.form')
    <button class="btn btn-success">Guardar</button>
</form>
@endsection
