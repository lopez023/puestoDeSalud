@extends('layout')
@section('content')

<h2>Crear Cita</h2>

<form action="{{ route('citas.store') }}" method="POST">
@csrf
<div class="row">
    <div class="col-md-6">

        <label>Paciente:</label>
        <select name="id_paciente" class="form-control" required>
            @foreach($pacientes as $p)
            <option value="{{ $p->id }}">{{ $p->nombre }} {{ $p->apellido }}</option>
            @endforeach
        </select>

        <label class="mt-2">Fecha:</label>
        <input type="date" name="fecha" class="form-control" required>

        <label class="mt-2">Hora:</label>
        <input type="time" name="hora" class="form-control" required>

        <label class="mt-2">Motivo:</label>
        <input type="text" name="motivo" class="form-control" required>

        <label class="mt-2">Estado:</label>
        <input type="text" name="estado" class="form-control" required>

    </div>

    <div class="col-md-6">
        <label>Empleados:</label>
        <select name="empleados[]" multiple class="form-control" required>
            @foreach($empleados as $e)
            <option value="{{ $e->id }}">{{ $e->nombre }} {{ $e->apellido }}</option>
            @endforeach
        </select>

        <label class="mt-2">Insumos:</label>
        <select name="insumos[]" multiple class="form-control">
            @foreach($insumos as $i)
            <option value="{{ $i->id }}">{{ $i->nombre }}</option>
            @endforeach
        </select>

        <label class="mt-2">Medicamentos:</label>
        <select name="medicamentos[]" multiple class="form-control">
            @foreach($medicamentos as $m)
            <option value="{{ $m->id }}">{{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>
</div>

<button class="btn btn-success mt-3">Guardar</button>
</form>

@endsection
