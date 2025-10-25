@extends('layout')

@section('title','Panel Principal')

@section('content')
<h1>Panel Principal</h1>

<a href="{{ route('citas.index') }}" class="btn btn-primary m-2">Citas</a>
<a href="{{ route('medicamentos.index') }}" class="btn btn-primary m-2">Medicamentos</a>
<a href="{{ route('insumos.index') }}" class="btn btn-primary m-2">Insumos</a>
<a href="{{ route('empleados.index') }}" class="btn btn-primary m-2">Empleados</a>
<a href="{{ route('usuarios.index') }}" class="btn btn-primary m-2">Usuarios</a>
<a href="{{ route('roles.index') }}" class="btn btn-primary m-2">Roles</a>

<a href="{{ route('logout') }}" class="btn btn-danger m-2">Cerrar Sesión</a>
@endsection
