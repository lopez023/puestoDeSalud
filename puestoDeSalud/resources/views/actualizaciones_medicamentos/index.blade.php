@extends('layout')

@section('title','Actualizaciones de Medicamentos')

@section('content')
<h1>Actualizaciones de Medicamentos</h1>

<a href="{{ route('actualizaciones_medicamentos.create') }}" class="btn btn-primary mb-3">Nueva actualización</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Medicamento</th>
            <th>Fecha</th>
            <th>Cantidad Agregada</th>
        </tr>
    </thead>
    <tbody>
        @foreach($actualizaciones as $a)
        <tr>
            <td>{{ $a->medicamento->nombre }}</td>
            <td>{{ $a->fecha }}</td>
            <td>{{ $a->cantidadAgregado }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
