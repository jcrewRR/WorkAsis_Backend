<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Area;

class AuthController extends Controller
{
    // LOGIN
      public function login(Request $request)
       {
          $credentials = $request->validate([
           'correo' => 'required|string|email',
           'password' => 'required|string'
         ]);

       if (! $token = auth('api')->attempt($credentials)) {
          return response()->json(['error' => 'Credenciales incorrectas'], 401);
             }

          return $this->respondWithToken($token);
       }  

    // REGISTRO
    public function register(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string',
            'apellido'  => 'required|string',
            'correo'    => 'required|email|unique:usuarios,correo',
            'password'  => 'required|string|min:6',
            'documento' => 'required|string|unique:usuarios,documento',
        ]);

        // Crear área por defecto si no existe
        $area = Area::firstOrCreate(['nombre' => 'Administración']);

        // Crear usuario externo
        $user = User::create([
            'nombre'    => $request->nombre,
            'apellido'  => $request->apellido,
            'correo'    => $request->correo,
            'password'  => Hash::make($request->password),
            'documento' => $request->documento,
            'rol'       => 'Operario',
            'estado'    => 'activo',
            'area_id'   => $area->id,
            'debe_cambiar_password' => false
        ]);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'user'    => $user
        ], 201);
    }

    // USUARIO AUTENTICADO
    public function me()
    {
        return response()->json(auth()->user());
    }

    // LOGOUT
    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }

    // REFRESCAR TOKEN
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    // FORMATO DEL TOKEN
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth()->factory()->getTTL() * 60,
            'user'         => auth()->user()
        ]);
    }
}
