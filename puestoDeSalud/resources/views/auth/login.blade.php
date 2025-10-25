@extends('layout')

@section('title','Login')

@section('content')
<h2>Iniciar Sesión</h2>

@if($errors->any())
<div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login.post') }}">
    @csrf

    <label>Usuario:</label>
    <input type="text" name="usuario" class="form-control">

    <label>Contraseña:</label>
    <input type="password" name="contrasenia" class="form-control">

    <button class="btn btn-primary mt-3">Ingresar</button>
</form>
@endsection
