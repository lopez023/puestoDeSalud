@extends('layout')
@section('content')

@section('title','Listado de medicamentos')

<a href="{{ route('medicamentos.create') }}" class="btn btn-success mb-3">Agregar Medicamento</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Stock Actual</th>
            <th>Stock Mínimo</th>
            <th>Unidad</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($medicamentos as $m)
        <tr>
            <td>{{ $m->nombre }}</td>
            <td>{{ $m->descripcion }}</td>
            <td>{{ $m->stockActual }}</td>
            <td>{{ $m->stockMinimo }}</td>
            <td>{{ $m->unidadDeMedida }}</td>
            <td>
                <a href="{{ route('medicamentos.edit',$m) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('medicamentos.destroy',$m) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('¿Eliminar medicamento?')" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
