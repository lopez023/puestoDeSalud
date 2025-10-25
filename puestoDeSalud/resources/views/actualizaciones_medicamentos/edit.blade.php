@extends('layout')

@section('title','Editar Actualización')

@section('content')

<h1>Editar Actualización de Medicamento</h1>

@include('actualizaciones_medicamentos.form', [
    'action' => route('actualizaciones_medicamentos.update', $actualizacion->id),
    'method' => 'PUT'
])

@endsection
