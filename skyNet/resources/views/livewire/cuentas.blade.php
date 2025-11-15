<div>

    <h2>Cuentas</h2>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <form wire:submit.prevent="guardar">

        <input type="hidden" wire:model="cuenta_id"  >

        <input type="text" wire:model="numeroCuenta" placeholder="Número de Cuenta">

        <br>

        <select wire:model="idCliente">
            <option value="">Seleccione un cliente</option>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}">
                    {{ $cliente->nombre }}
                </option>
            @endforeach
        </select>


        <br><br>

        <button type="submit">Guardar</button>
    </form>

    <hr>

    <ul>
        @foreach ($cuentas as $cuenta)
            <li>
                {{ $cuenta->numeroCuenta }}
                - Cliente: {{ $cuenta->cliente->nombre }}

                <button wire:click="editar({{ $cuenta->id }})">Editar</button>
                <button wire:click="borrar({{ $cuenta->id }})">Eliminar</button>
            </li>
        @endforeach
    </ul>

</div>
