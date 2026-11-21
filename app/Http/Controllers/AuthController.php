<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validamos los datos de entrada
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // 2. Creamos el usuario con la contraseña cifrada
        $user = User::create([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 3. Generamos el token de acceso con Sanctum
        $token = $user->createToken('token_de_acceso')->plainTextToken;

        // 4. Devolvemos el usuario y su token en JSON
        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function login(Request $request)
    {
        // 1. Validar campos requeridos
        $credentials = $request->validate([
            'email'  => 'required|email',
            'password'  => 'required',
        ]);

        // 2. Comprobar credenciales con Auth::attempt
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        // 3. Obtener el usuario autenticado
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 4. Generar el token de Sanctum
        $token = $user->createToken('token_de_acceso')->plainTextToken;

        // 5. Devolver la respuesta en JSON
        return response()->json([
            'message' => 'Login correcto',
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        // Elimina el token actual que utilizó el usuario para autenticarse
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente (Token revocado)'
        ]);
    }
}
