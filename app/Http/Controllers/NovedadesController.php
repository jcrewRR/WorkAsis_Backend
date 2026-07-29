<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Novedad;
use App\Models\User;
use Carbon\Carbon;

class NovedadesController extends Controller
{
    // LISTAR TODAS LAS NOVEDADES
    public function index()
    {
        $novedades = Novedad::with('usuario')->get();
        return response()->json($novedades);
    }

    // CREAR NOVEDAD
    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'tipo'       => 'required|string|max:50', // permiso, incapacidad, ausencia, etc.
            'descripcion'=> 'nullable|string|max:500',
            'fecha'      => 'required|date'
        ]);

        $novedad = Novedad::create([
            'usuario_id' => $request->usuario_id,
            'tipo'       => $request->tipo,
            'descripcion'=> $request->descripcion,
            'fecha'      => $request->fecha,
        ]);

        return response()->json([
            'message'  => 'Novedad registrada correctamente',
            'novedad'  => $novedad
        ], 201);
    }

    // VER NOVEDAD POR ID
    public function show($id)
    {
        $novedad = Novedad::with('usuario')->find($id);

        if (!$novedad) {
            return response()->json(['error' => 'Novedad no encontrada'], 404);
        }

        return response()->json($novedad);
    }

    // ACTUALIZAR NOVEDAD
    public function update(Request $request, $id)
    {
        $novedad = Novedad::find($id);

        if (!$novedad) {
            return response()->json(['error' => 'Novedad no encontrada'], 404);
        }

        $request->validate([
            'tipo'       => 'sometimes|string|max:50',
            'descripcion'=> 'nullable|string|max:500',
            'fecha'      => 'sometimes|date'
        ]);

        $novedad->update([
            'tipo'       => $request->tipo ?? $novedad->tipo,
            'descripcion'=> $request->descripcion ?? $novedad->descripcion,
            'fecha'      => $request->fecha ?? $novedad->fecha,
        ]);

        return response()->json([
            'message' => 'Novedad actualizada correctamente',
            'novedad' => $novedad
        ]);
    }

    // ELIMINAR NOVEDAD
    public function destroy($id)
    {
        $novedad = Novedad::find($id);

        if (!$novedad) {
            return response()->json(['error' => 'Novedad no encontrada'], 404);
        }

        $novedad->delete();

        return response()->json(['message' => 'Novedad eliminada correctamente']);
    }

    // FILTRAR POR USUARIO
    public function porUsuario($usuario_id)
    {
        $novedades = Novedad::where('usuario_id', $usuario_id)
            ->with('usuario')
            ->get();

        return response()->json($novedades);
    }

    // FILTRAR POR FECHA
    public function porFecha(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date'
        ]);

        $novedades = Novedad::whereDate('fecha', $request->fecha)
            ->with('usuario')
            ->get();

        return response()->json($novedades);
    }

    // FILTRAR POR ÁREA
    public function porArea($area_id)
    {
        $novedades = Novedad::whereHas('usuario', function ($q) use ($area_id) {
            $q->where('area_id', $area_id);
        })
        ->with('usuario')
        ->get();

        return response()->json($novedades);
    }
}
