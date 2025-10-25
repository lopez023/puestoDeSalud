@extends('layout')

@section('title','Registrar actualización')

@section('content')
<h1>Registrar Actualización de Medicamento</h1>

<form action="{{ route('actualizaciones_medicamentos.store') }}" method="POST">
    @csrf

    <label>Medicamento:</label>
    <select name="id_medicamento" class="form-control mb-2" required>
        @foreach($medicamentos as $m)
        <option value="{{ $m->id }}">{{ $m->nombre }}</option>
        @endforeach
    </select>

    <label>Fecha:</label>
    <input type="date" name="fecha" class="form-control mb-2" required>

    <label>Cantidad Agregada:</label>
    <input type="number" name="cantidadAgregado" class="form-control mb-3" required>

    <button class="btn btn-success">Guardar</button>
</form>
@endsection
