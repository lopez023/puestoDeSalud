<?php

namespace App\Http\Controllers;

use App\Models\usuario;
use App\Models\Empleado;
use App\Models\Role;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;



class UsuariosController extends Controller
{
public function index()
    {
        $usuarios = Usuario::with('roles','empleado')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $empleados = Empleado::all();
        $roles = Role::all();
        return view('usuarios.create', compact('empleados','roles'));
    }

    public function store(Request $request)
    {
        $usuario = Usuario::create([
            'usuario' => $request->usuario,
            'estado' => $request->estado,
            'contrasenia' => Hash::make($request->contrasenia),
            'fecha_creacion' => now(),
            'id_empleado' => $request->id_empleado,
        ]);

        $usuario->roles()->sync($request->roles);

        return redirect()->route('usuarios.index')->with('success','Usuario creado correctamente');
    }

    public function edit(Usuario $usuario)
    {
        $empleados = Empleado::all();
        $roles = Role::all();
        return view('usuarios.edit', compact('usuario','empleados','roles'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $usuario->update([
            'usuario' => $request->usuario,
            'estado' => $request->estado,
            'id_empleado' => $request->id_empleado,
        ]);

        if ($request->filled('contrasenia')) {
            $usuario->update([
                'contrasenia' => Hash::make($request->contrasenia)
            ]);
        }

        $usuario->roles()->sync($request->roles);

        return redirect()->route('usuarios.index')->with('success','Usuario actualizado correctamente');
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->roles()->detach();
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success','Usuario eliminado correctamente');
    }
}
