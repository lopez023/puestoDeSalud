@extends('layout')

@section('title','Editar Roles del Usuario')
@section('content')

<div class="container">
    <h2 class="mb-4">Editar Roles: <strong>{{ $usuario->usuario }}</strong></h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('usuario-rols.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Roles disponibles:</label>
            <div class="d-flex flex-wrap">
                @foreach($roles as $rol)
                    <div class="form-check me-3 mb-2">
                        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $rol->id }}"
                            {{ $usuario->roles->contains($rol->id) ? 'checked' : '' }}>
                        <label class="form-check-label">{{ $rol->Rol }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Roles</button>
        <a href="{{ route('usuario-rols.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

@endsection
