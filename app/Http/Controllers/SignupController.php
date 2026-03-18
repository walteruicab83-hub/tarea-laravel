<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SignupController extends Controller
{
    public function show()
    {
        return view('sign_up.form');
    }

    public function register(Request $request)
    {
        // ✅ Validación correcta para tabla "usuario"
        $request->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:usuario,email',
            'password' => 'required|string',

        ]);

        // ✅ Crear y guardar usuario
        $usuario = new Usuario();
        $usuario->nombre = $request->nombre;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request->password);
        $usuario->save();

        // ✅ Iniciar sesión
        Auth::login($usuario);

        // ✅ Redirección segura (sin error de ruta)
      return redirect()->route('login')
    ->with('success', 'Registro exitoso, ahora inicia sesión');
    }
}
