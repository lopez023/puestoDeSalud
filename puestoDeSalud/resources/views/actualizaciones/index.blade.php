@extends('layout')

@section('title','Actualizaciones de Insumos')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1>Actualizaciones de Insumos</h1>
    <a href="{{ route('actualizaciones.create') }}" class="btn btn-primary">Agregar Actualización</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Insumo</th>
            <th>Fecha</th>
            <th>Cantidad Agregada</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($actualizaciones as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->insumo->nombre }}</td>
            <td>{{ $a->fecha }}</td>
            <td>{{ $a->cantidadAgregado }}</td>
            <td class="d-flex gap-2">

                <a href="{{ route('actualizaciones.edit',$a->id) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('actualizaciones.destroy',$a->id) }}" method="POST" onsubmit="return confirm('¿Eliminar actualización?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
