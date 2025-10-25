<?php

namespace App\Http\Controllers;



use App\Models\cita;
use App\Models\Paciente;
use App\Models\Empleado;
use App\Models\Insumo;
use App\Models\Medicamento;
use Illuminate\Http\Request;



class CitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $citas=Cita::with(['paciente','empleados','insumos','medicamentos'])->get();
        return view('citas.index',compact('citas'));

        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pacientes=Paciente::all();
        $empleados=Empleado::all();
        $insumos=Insumo::all();
        $medicamentos=Medicamento::all();

        return view('citas.create',compact('pacientes','empleados','insumos','medicamentos'));

        //

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'fecha'=>'required|date',
        'hora'=>'required',
        'motivo'=>'required|string|max:100',
        'id_paciente'=>'required|exists:pacientes,id',
        'estado'=>'required|string|max:100',
        'empleados'=>'required|array',
        'insumos'=>'nullable|array',
        'medicamentos'=>'nullable|array'
       ]);

       $cita=Cita::create($request->only('fecha','hora','motivo','id_paciente','estado'));

       $cita->empleados()->sync($request->empleados);
       $cita->insumos()->sync($request->insumos ?? []);
       $cita->medicamentos()->sync($request->medicamentos ?? []);

       return redirect()->route('citas.index')->with('success','cita creada exitosamente');
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(cita $cita)
    {
        $cita->load(['paciente','empleados','insumos','medicamentos']);
        return view('citas.show',compact('cita'));

        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cita $cita)
    {
       $pacientes = Paciente::all();
       $empleados=Empleado::all();
       $insumos=Insumo::all();
       $medicamentos=Medicamento::all();

       $cita->load(['empleados','insumos','medicamentos']);
       return view('citas.edit',compact('cita','pacientes','empleados','insumos','medicamentos'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, cita $cita)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
            'motivo' => 'required|string|max:100',
            'id_paciente' => 'required|exists:pacientes,id',
            'estado' => 'required|string|max:100',
            'empleados' => 'required|array',
            'insumos' => 'nullable|array',
            'medicamentos' => 'nullable|array'
        ]);

        $cita->update($request->only('fecha','hora','motivo','id_paciente','estado'));

        $cita->empleados()->sync($request->empleados);
        $cita->insumos()->sync($request->insumos ?? []);
        $cita->medicamentos()->sync($request->medicamentos ?? []);

        return redirect()->route('citas.index')->with('succes', 'cita actualizada exitosamente');

        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(cita $cita)
    {
        $cita->empleados()->detach();
        $cita->insumos()->detach();
        $cita->medicamentos()->detach();

        $cita->delete();

        return redirect()->route('citas.index')->with('succes','cita eliminada exitosamente');
        //
    }
}
