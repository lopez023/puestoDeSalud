@extends('layout')
@section('content')

<h2 class="mb-3">Lista de Citas</h2>

<a href="{{ route('citas.create') }}" class="btn btn-success mb-3">Crear Nueva Cita</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Paciente</th>
            <th>Empleados</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Motivo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($citas as $cita)
        <tr>
            <td>{{ $cita->id }}</td>
            <td>{{ $cita->paciente->nombre }} {{ $cita->paciente->apellido }}</td>
            <td>
                @foreach($cita->empleados as $empleado)
                    {{ $empleado->nombre }} {{ $empleado->apellido }}<br>
                @endforeach
            </td>
            <td>{{ $cita->fecha }}</td>
            <td>{{ $cita->hora }}</td>
            <td>{{ $cita->motivo }}</td>
            <td>{{ $cita->estado }}</td>
            <td>
                <a href="{{ route('citas.show', $cita) }}" class="btn btn-info btn-sm">Ver</a>
                <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('citas.destroy', $cita) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('¿Eliminar cita?')" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
