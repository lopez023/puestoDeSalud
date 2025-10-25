<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\ActualizacionInsumo;
use Illuminate\Http\Request;

class ActualizacionInsumosController extends Controller
{
    // Listar todas las actualizaciones
    public function index()
    {
        $actualizaciones = ActualizacionInsumo::with('insumo')->get();
        return view('actualizaciones.index', compact('actualizaciones'));
    }

    // Formulario para crear
    public function create()
    {
        $insumos = Insumo::all();
        return view('actualizaciones.create', compact('insumos'));
    }

    // Guardar nueva actualización y actualizar stock
    public function store(Request $request)
    {
        $request->validate([
            'id_insumo' => 'required|exists:insumos,id',
            'fecha' => 'required|date',
            'cantidadAgregado' => 'required|integer|min:1'
        ]);

        // Crear la actualización
        $actualizacion = ActualizacionInsumo::create($request->all());

        // Actualizar stock del insumo
        $insumo = $actualizacion->insumo;
        if ($insumo) {
            $insumo->stockActual += $request->cantidadAgregado;
            $insumo->save();
        }

        return redirect()->route('actualizaciones.index')
                         ->with('success', 'Actualización de insumo registrada correctamente.');
    }

    // Formulario para editar actualización
    public function edit(ActualizacionInsumo $actualizacion)
    {
        $insumos = Insumo::all();
        return view('actualizaciones.edit', compact('actualizacion', 'insumos'));
    }

    // Actualizar la actualización y ajustar stock
    public function update(Request $request, ActualizacionInsumo $actualizacion)
    {
        $request->validate([
            'id_insumo' => 'required|exists:insumos,id',
            'fecha' => 'required|date',
            'cantidadAgregado' => 'required|integer|min:1'
        ]);

        $insumo = $actualizacion->insumo;

        if ($insumo) {
            // Restar la cantidad antigua y sumar la nueva
            $insumo->stockActual -= $actualizacion->cantidadAgregado;
            $insumo->stockActual += $request->cantidadAgregado;
            $insumo->save();
        }

        $actualizacion->update($request->all());

        return redirect()->route('actualizaciones.index')
                         ->with('success', 'Actualización de insumo modificada correctamente.');
    }

    // Eliminar la actualización y ajustar stock
    public function destroy(ActualizacionInsumo $actualizacion)
    {
        $insumo = $actualizacion->insumo;
        if ($insumo) {
            $insumo->stockActual -= $actualizacion->cantidadAgregado;
            $insumo->save();
        }

        $actualizacion->delete();

        return redirect()->route('actualizaciones.index')
                         ->with('success', 'Actualización de insumo eliminada correctamente.');
    }
}
