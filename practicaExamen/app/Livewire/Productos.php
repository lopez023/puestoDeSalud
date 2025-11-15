<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Producto;

class Productos extends Component
{

    public $productos, $nombre, $descripcion, $precio, $stock, $producto_id;
    public $isOpen = false;

    public function render()
    {
        $this->productos = Producto::all();
        return view('livewire.productos');
    }

    public function create()
    {
        $this->resetFields();
        $this->openModal();
    }

    public function openModal() { $this->isOpen = true; }
    public function closeModal() { $this->isOpen = false; }

    public function resetFields()
    {
        $this->nombre = '';
        $this->descripcion = '';
        $this->precio = '';
        $this->stock = '';
        $this->producto_id = '';
    }

public function store()
    {
        $this->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'required|max:50',
            'precio' => 'required|numeric',
            'stock' => 'required|integer|min:0'
        ]);

        Producto::updateOrCreate(
            ['id' => $this->producto_id],
            [
                'nombre' => $this->nombre,
                'descripcion' => $this->descripcion,
                'precio' => $this->precio,
                'stock' => $this->stock,
            ]
        );

        session()->flash('message',
            $this->producto_id ? 'Producto actualizado.' : 'Producto creado.'
        );

        $this->closeModal();
        $this->resetFields();
    }


public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        $this->producto_id = $id;
        $this->nombre = $producto->nombre;
        $this->descripcion = $producto->descripcion;
        $this->precio = $producto->precio;
        $this->stock = $producto->stock;

        $this->openModal();
    }

    public function delete($id)
    {
        Producto::find($id)->delete();
        session()->flash('message', 'Producto eliminado.');
    }

}
