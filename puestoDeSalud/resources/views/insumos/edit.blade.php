@extends('layout')
@section('title','Editar Insumo')

@section('content')
<h1>Editar Insumo</h1>

<form action="{{ route('insumos.update',$insumo) }}" method="POST">
    @csrf
    @method('PUT')
    @include('insumos.form')
    <button class="btn btn-primary">Actualizar</button>
</form>
@endsection
