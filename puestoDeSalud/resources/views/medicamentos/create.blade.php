@extends('layout')
@section('content')

<h2>Registrar Medicamento</h2>

<form action="{{ route('medicamentos.store') }}" method="POST">
@csrf

@include('medicamentos.form')

<button class="btn btn-success mt-2">Guardar</button>
</form>

@endsection
