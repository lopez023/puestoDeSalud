<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $usuario = Usuario::where('usuario', $request->usuario)->first();

        if (!$usuario || !Hash::check($request->contrasenia, $usuario->contrasenia)) {
            return back()->withErrors(['login_error' => 'Usuario o contraseña incorrectos']);
        }

        Session::put('usuario_id', $usuario->id);
        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Session::forget('usuario_id');
        return redirect()->route('login');
    }
}
