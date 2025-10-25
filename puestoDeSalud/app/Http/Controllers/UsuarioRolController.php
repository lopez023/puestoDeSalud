<?php

namespace App\Http\Controllers;

use App\Models\usuarioRol;

use App\Models\Usuario;
use App\Models\Role;

use Illuminate\Http\Request;

class UsuarioRolController extends Controller
{
  public function index()
    {
        $usuarios = Usuario::with('roles')->get();
        return view('usuario_rols.index', compact('usuarios'));
    }

    public function edit(Usuario $usuario)
    {
        $roles = Role::all();
        $usuario->load('roles');
        return view('usuario_rols.edit', compact('usuario','roles'));
    }


    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id'
        ]);

        $usuario->roles()->sync($request->roles);

        return redirect()->route('usuario-rols.index')->with('success', 'Roles actualizados correctamente.');
    }


    public function destroy(Usuario $usuario)
    {
        $usuario->roles()->detach();
        return redirect()->route('usuario-rols.index')->with('success', 'Roles eliminados del usuario.');
    }
}
