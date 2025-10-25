@extends('layout')

@section('title','Listado de Insumos')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1>Insumos</h1>
    <a href="{{ route('insumos.create') }}" class="btn btn-primary">Agregar Insumo</a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Stock Actual</th>
            <th>Stock Mínimo</th>
            <th>Unidad</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($insumos as $insumo)
        <tr>
            <td>{{ $insumo->id }}</td>
            <td>{{ $insumo->nombre }}</td>
            <td>{{ $insumo->descripcion }}</td>
            <td>{{ $insumo->stockActual }}</td>
            <td>{{ $insumo->stockMinimo }}</td>
            <td>{{ $insumo->unidadDeMedida }}</td>
            <td class="d-flex gap-2">

                <!-- Botón Editar -->
                <a href="{{ route('insumos.edit',$insumo->id) }}" class="btn btn-warning btn-sm">
                    Editar
                </a>

                <!-- Botón Eliminar -->
                <form action="{{ route('insumos.destroy',$insumo->id) }}" method="POST" onsubmit="return confirm('¿Desea eliminar este insumo?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        Eliminar
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
