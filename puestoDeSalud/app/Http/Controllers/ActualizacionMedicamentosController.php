<?php

namespace App\Http\Controllers;

use App\Models\ActualizacionMedicamento;
use App\Models\Medicamento;
use Illuminate\Http\Request;

class ActualizacionMedicamentosController extends Controller
{
    public function index()
    {
        $actualizaciones = ActualizacionMedicamento::with('medicamento')->get();
        return view('actualizaciones_medicamentos.index', compact('actualizaciones'));
    }

    public function create()
    {
        $medicamentos = Medicamento::all();
        return view('actualizaciones_medicamentos.create', compact('medicamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_medicamento' => 'required|exists:medicamentos,id',
            'fecha' => 'required|date',
            'cantidadAgregado' => 'required|integer|min:1'
        ]);

        $actualizacion = ActualizacionMedicamento::create($request->all());

        // Actualizar stock del medicamento
        $medicamento = $actualizacion->medicamento;
        if ($medicamento) {
            $medicamento->stockActual += $request->cantidadAgregado;
            $medicamento->save();
        }

        return redirect()->route('actualizaciones_medicamentos.index')
                         ->with('success', 'Actualización de medicamento registrada correctamente.');
    }

    public function edit(ActualizacionMedicamento $actualizacion)
    {
        $medicamentos = Medicamento::all();
        return view('actualizaciones_medicamentos.edit', compact('actualizacion','medicamentos'));
    }

    public function update(Request $request, ActualizacionMedicamento $actualizacion)
    {
        $request->validate([
            'id_medicamento' => 'required|exists:medicamentos,id',
            'fecha' => 'required|date',
            'cantidadAgregado' => 'required|integer|min:1'
        ]);

        $medicamento = $actualizacion->medicamento;

        if ($medicamento) {
            // Ajustar stock: restar cantidad anterior y sumar la nueva
            $medicamento->stockActual -= $actualizacion->cantidadAgregado;
            $medicamento->stockActual += $request->cantidadAgregado;
            $medicamento->save();
        }

        $actualizacion->update($request->all());

        return redirect()->route('actualizaciones_medicamentos.index')
                         ->with('success', 'Actualización de medicamento modificada correctamente.');
    }

    public function destroy(ActualizacionMedicamento $actualizacion)
    {
        $medicamento = $actualizacion->medicamento;
        if ($medicamento) {
            $medicamento->stockActual -= $actualizacion->cantidadAgregado;
            $medicamento->save();
        }

        $actualizacion->delete();

        return redirect()->route('actualizaciones_medicamentos.index')
                         ->with('success', 'Actualización de medicamento eliminada correctamente.');
    }
}
