@extends('layout')
@section('content')

<h2>Detalles de la Cita #{{ $cita->id }}</h2>

<p><strong>Paciente:</strong> {{ $cita->paciente->nombre }} {{ $cita->paciente->apellido }}</p>
<p><strong>Fecha:</strong> {{ $cita->fecha }}</p>
<p><strong>Hora:</strong> {{ $cita->hora }}</p>
<p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
<p><strong>Estado:</strong> {{ $cita->estado }}</p>

<p><strong>Empleados:</strong><br>
@foreach($cita->empleados as $empleado)
    - {{ $empleado->nombre }} {{ $empleado->apellido }} <br>
@endforeach
</p>

<p><strong>Insumos:</strong><br>
@foreach($cita->insumos as $insumo)
    - {{ $insumo->nombre }} <br>
@endforeach
</p>

<p><strong>Medicamentos:</strong><br>
@foreach($cita->medicamentos as $medicamento)
    - {{ $medicamento->nombre }} <br>
@endforeach
</p>

<a href="{{ route('citas.index') }}" class="btn btn-secondary">Volver</a>

@endsection
