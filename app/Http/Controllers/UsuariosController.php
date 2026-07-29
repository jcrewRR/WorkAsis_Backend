<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Area;

class UsuariosController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTAR USUARIOS
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $usuarios = User::with('area')->get();
        return response()->json($usuarios);
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR USUARIO (ADMIN) — FORMULARIO INTERNO
    |--------------------------------------------------------------------------
    | Este método recibe FormData, acepta foto, y usa los nombres reales de la BD.
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:100',
            'documento' => 'required|string|unique:usuarios,documento',
            'telefono'  => 'nullable|string|max:50',
            'correo'    => 'required|email|unique:usuarios,correo',
            'direccion' => 'nullable|string|max:150',
            'genero'    => 'nullable|string|max:20',
            'rol'       => 'required|in:Administrador,Supervisor,Operario',
            'photo'     => 'nullable|image|max:2048'
        ]);

        // Área por defecto si no se envía
        $area = Area::firstOrCreate(['nombre' => 'Administración']);

        // Guardar foto si existe
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('colaboradores', 'public');
        }

        $usuario = User::create([
            'nombre'    => $request->nombre,
            'apellido'  => '', // El formulario interno no envía apellido
            'correo'    => $request->correo,
            'password'  => Hash::make($request->documento),
            'documento' => $request->documento,
            'telefono'  => $request->telefono,
            'direccion' => $request->direccion,
            'genero'    => $request->genero,
            'rol'       => $request->rol,
            'estado'    => 'activo',
            'area_id'   => $area->id,
            'photo'     => $photoPath,
            'debe_cambiar_password' => true
        ]);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'usuario' => $usuario
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | VER USUARIO POR ID
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $usuario = User::with('area')->find($id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        return response()->json($usuario);
    }

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR USUARIO
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $request->validate([
            'nombre'    => 'sometimes|string|max:100',
            'apellido'  => 'sometimes|string|max:100',
            'correo'    => 'sometimes|email|unique:usuarios,correo,' . $id,
            'password'  => 'sometimes|string|min:6',
            'documento' => 'sometimes|string|max:50|unique:usuarios,documento,' . $id,
            'telefono'  => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:150',
            'genero'    => 'nullable|string|max:20',
            'rol'       => 'sometimes|in:Administrador,Supervisor,Operario',
            'area_id'   => 'sometimes|exists:areas,id',
            'photo'     => 'nullable|image|max:2048',
            'debe_cambiar_password' => 'sometimes|boolean'
        ]);

        // Guardar nueva foto si se envía
        if ($request->hasFile('photo')) {
            $usuario->photo = $request->file('photo')->store('colaboradores', 'public');
        }

        $usuario->update([
            'nombre'    => $request->nombre ?? $usuario->nombre,
            'apellido'  => $request->apellido ?? $usuario->apellido,
            'correo'    => $request->correo ?? $usuario->correo,
            'password'  => $request->password ? Hash::make($request->password) : $usuario->password,
            'documento' => $request->documento ?? $usuario->documento,
            'telefono'  => $request->telefono ?? $usuario->telefono,
            'direccion' => $request->direccion ?? $usuario->direccion,
            'genero'    => $request->genero ?? $usuario->genero,
            'rol'       => $request->rol ?? $usuario->rol,
            'area_id'   => $request->area_id ?? $usuario->area_id,
            'debe_cambiar_password' => $request->password ? false : ($request->debe_cambiar_password ?? $usuario->debe_cambiar_password)
        ]);

        return response()->json([
            'message' => 'Usuario actualizado correctamente',
            'usuario' => $usuario
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ELIMINAR USUARIO
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }

    /*
    |--------------------------------------------------------------------------
    | CAMBIAR ROL
    |--------------------------------------------------------------------------
    */
    public function cambiarRol(Request $request, $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $request->validate([
            'rol' => 'required|string'
        ]);

        $usuario->rol = $request->rol;
        $usuario->save();

        return response()->json([
            'message' => 'Rol actualizado correctamente',
            'usuario' => $usuario
        ]);
    }
}
