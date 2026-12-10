<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    //metodo pra autenticar con username y contrase;a y generar token de acceso para la api
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        // Generar token de acceso para la API valido  por 2  horas
        $token = $user->createToken('postman', ['*'], now()->addHours(2))->plainTextToken;
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
       ;
    } 
    
    //metodo para cerrar sesion y revocar el token de acceso
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ]); 
    }

    //metod me pera retornar el usuario autenticado
    public function me(Request $request)
    {
        return response()->json($request->user());      
    }
}
