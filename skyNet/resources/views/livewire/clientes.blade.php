<div>

    <h2>Clientes</h2>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <form wire:submit.prevent="guardar">
        <input type="hidden" wire:model="cliente_id">

        <input type="text" wire:model="nombre" placeholder="Nombre">
        <br>

        <input type="email" wire:model="correo" placeholder="Correo">
        <br>

        <input type="text" wire:model="telefono" placeholder="Teléfono">
        <br>

        <button type="submit">Guardar</button>
    </form>

    <hr>

    <ul>
        @foreach ($clientes as $cliente)
            <li>
                {{ $cliente->nombre }} - {{ $cliente->correo }} - {{ $cliente->telefono }}

                <button wire:click="editar({{ $cliente->id }})">Editar</button>
                <button wire:click="borrar({{ $cliente->id }})">Eliminar</button>
            </li>
        @endforeach
    </ul>

</div>
