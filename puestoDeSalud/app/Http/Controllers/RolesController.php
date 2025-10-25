<?php

namespace App\Http\Controllers;

use App\Models\role;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Rol' => 'required|string|max:100|unique:roles,Rol',
            'descripcion' => 'nullable|string|max:150'
        ]);

        Role::create([
            'Rol' => $request->Rol,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente.');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'Rol' => 'required|string|max:100|unique:roles,Rol,' . $role->id,
            'descripcion' => 'nullable|string|max:150'
        ]);

        $role->update([
            'Rol' => $request->Rol,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(Role $role)
    {
        $role->usuarios()->detach();
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}


