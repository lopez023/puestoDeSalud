<?php

namespace App\Http\Controllers;

use App\Models\clientes;
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes=Clientes::all();
        return view('clientes.index',compact('clientes'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required|string|max:50',
            'apellido'=>'required|string|max:50',
        ]);

        clientes::create($request->all());

        return redirect()->route('clientes.index')
                            ->with('success','cliente creado correctamente.');

        //
    }

    /**
     * Display the specified resource.
     */
    public function show(clientes $clientes)
    {
        return view('clientes.show',compact('cliente'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(clientes $cliente)
    {
        return view('clientes.edit',compact('cliente'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, clientes $cliente)
    {

        $request->validate([
            'nombre'=>'required|string|max:50',
            'apellido'=>'required|string|max:50',
        ]);

        $cliente->update($request->all());

        return redirect()->route('clientes.index')
                            ->with('success','cliente actualizado correctamente.');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(clientes $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
                        ->with('success','cliente eliminado correctamente');
        //
    }
}
