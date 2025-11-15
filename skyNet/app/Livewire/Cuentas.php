<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cuenta;
use App\Models\Cliente;

class Cuentas extends Component
{
    public $cuentas, $clientes;
    public $cuenta_id, $numeroCuenta, $idCliente;

    public function mount()
    {
        $this->clientes = Cliente::all();
    }

    public function render()
    {
        $this->cuentas = Cuenta::with('cliente')->get();
        return view('livewire.cuentas');
    }

    public function guardar()
    {
        $this->validate([
            'numeroCuenta' => 'required',
            'idCliente' => 'required',
        ]);

        Cuenta::updateOrCreate(
            ['id' => $this->cuenta_id],
            [
                'numeroCuenta' => $this->numeroCuenta,
                'idCliente' => $this->idCliente
            ]
        );

        session()->flash('mensaje', 'Cuenta guardada correctamente.');

        $this->limpiarCampos();
    }

    public function editar($id)
    {
        $cuenta = Cuenta::findOrFail($id);

        $this->cuenta_id = $id;
        $this->numeroCuenta = $cuenta->numeroCuenta;
        $this->idCliente = $cuenta->idCliente;
    }

    public function borrar($id)
    {
        Cuenta::find($id)->delete();
        session()->flash('mensaje', 'Cuenta eliminada correctamente.');
    }

    public function limpiarCampos()
    {
        $this->cuenta_id = '';
        $this->numeroCuenta = '';
        $this->idCliente = '';
    }
}
