@extends('layout')
@section('content')

<h2>Editar Medicamento</h2>

<form action="{{ route('medicamentos.update',$medicamento) }}" method="POST">
@csrf @method('PUT')

@include('medicamentos.form')

<button class="btn btn-warning mt-2">Actualizar</button>
</form>

@endsection
