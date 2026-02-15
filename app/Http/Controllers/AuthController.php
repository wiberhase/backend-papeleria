<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar que envíen email y password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Intentar verificar las credenciales
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        // 3. Si pasa, buscamos al usuario
        $user = User::where('email', $request->email)->firstOrFail();

        // 4. CREAR EL TOKEN DE SEGURIDAD (La llave del hotel)
        // Borramos tokens anteriores para que solo tenga una sesión activa (opcional pero seguro)
        $user->tokens()->delete();
        
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Devolver el token y los datos del usuario al Frontend
        return response()->json([
            'message' => 'Hola ' . $user->name,
            'accessToken' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function logout()
    {
        // Borrar el token actual (Cerrar sesión)
        auth()->user()->tokens()->delete();

        return response()->json(['message' => 'Sesión cerrada exitosamente']);
    }
}