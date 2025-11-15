<div class="container mt-4">

    <h1 class="mb-3">Productos</h1>

    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <button wire:click="create" class="btn btn-primary mb-3">
        Nuevo Producto
    </button>

    @if($isOpen)
        @include('livewire.modal-producto')
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th width="180px">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->descripcion }}</td>
                    <td>{{ $producto->precio }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td>
                        <button wire:click="edit({{ $producto->id }})" class="btn btn-warning btn-sm">
                            Editar
                        </button>

                        <button wire:click="delete({{ $producto->id }})" class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
