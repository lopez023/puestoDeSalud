@extends('layout')

@section('content')
<div class="container">
    <h2>Registrar Empleado</h2>

    <form action="{{ route('empleados.store') }}" method="POST">
        @csrf

        @include('empleados.form')

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
