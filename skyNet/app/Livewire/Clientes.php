<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cliente;

class Clientes extends Component
{
    public $clientes, $nombre, $correo, $telefono, $cliente_id;
    public $modal = false;

    public function render()
    {
        $this->clientes = Cliente::all();
        return view('livewire.clientes');
    }

    public function crear()
    {
        $this->limpiarCampos();
        $this->modal = true;
    }

    public function guardar()
    {
        $this->validate([
            'nombre' => 'required',
            'correo' => 'required|email',
            'telefono' => 'required'
        ]);

        Cliente::updateOrCreate(
            ['id' => $this->cliente_id],
            [
                'nombre' => $this->nombre,
                'correo' => $this->correo,
                'telefono' => $this->telefono
            ]
        );

        session()->flash('mensaje', 'Cliente guardado correctamente.');
        $this->cerrarModal();
        $this->limpiarCampos();
    }

    public function editar($id)
    {
        $cliente = Cliente::findOrFail($id);
        $this->cliente_id = $id;
        $this->nombre = $cliente->nombre;
        $this->correo = $cliente->correo;
        $this->telefono = $cliente->telefono;

        $this->modal = true;
    }

    public function borrar($id)
    {
        Cliente::find($id)->delete();
        session()->flash('mensaje', 'Cliente eliminado correctamente.');
    }

    public function cerrarModal()
    {
        $this->modal = false;
    }

    public function limpiarCampos()
    {
        $this->nombre = '';
        $this->correo = '';
        $this->telefono = '';
        $this->cliente_id = '';
    }
}
