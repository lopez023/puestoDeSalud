<?php

namespace App\Http\Controllers;

use App\Models\insumo;
use Illuminate\Http\Request;

class InsumosController extends Controller
{
 public function index()
    {
        $insumos = Insumo::all();
        return view('insumos.index', compact('insumos'));
    }

    public function create()
    {
        return view('insumos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'descripcion' => 'required|string|max:50',
            'stockActual' => 'required|integer|min:0',
            'stockMinimo' => 'required|integer|min:0',
            'unidadDeMedida' => 'required|string|max:50'
        ]);

        Insumo::create($request->all());

        return redirect()->route('insumos.index')->with('success','Insumo creado correctamente');
    }

    public function show(Insumo $insumo)
    {
        return view('insumos.show', compact('insumo'));
    }

    public function edit(Insumo $insumo)
    {
        return view('insumos.edit', compact('insumo'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'descripcion' => 'required|string|max:50',
            'stockActual' => 'required|integer|min:0',
            'stockMinimo' => 'required|integer|min:0',
            'unidadDeMedida' => 'required|string|max:50'
        ]);

        $insumo->update($request->all());

        return redirect()->route('insumos.index')->with('success','Insumo actualizado correctamente');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();

        return redirect()->route('insumos.index')->with('success','Insumo eliminado correctamente');
    }
}
