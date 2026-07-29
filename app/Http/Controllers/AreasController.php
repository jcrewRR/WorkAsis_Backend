<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;

class AreasController extends Controller
{
    // LISTAR ÁREAS
    public function index()
    {
        return response()->json(Area::all());
    }

    // CREAR ÁREA
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:areas,nombre'
        ]);

        $area = Area::create([
            'nombre' => $request->nombre
        ]);

        return response()->json([
            'message' => 'Área creada correctamente',
            'area' => $area
        ], 201);
    }

    // VER ÁREA POR ID
    public function show($id)
    {
        $area = Area::find($id);

        if (!$area) {
            return response()->json(['error' => 'Área no encontrada'], 404);
        }

        return response()->json($area);
    }

    // ACTUALIZAR ÁREA
    public function update(Request $request, $id)
    {
        $area = Area::find($id);

        if (!$area) {
            return response()->json(['error' => 'Área no encontrada'], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:100|unique:areas,nombre,' . $id
        ]);

        $area->update([
            'nombre' => $request->nombre
        ]);

        return response()->json([
            'message' => 'Área actualizada correctamente',
            'area' => $area
        ]);
    }

    // ELIMINAR ÁREA
    public function destroy($id)
    {
        $area = Area::find($id);

        if (!$area) {
            return response()->json(['error' => 'Área no encontrada'], 404);
        }

        $area->delete();

        return response()->json(['message' => 'Área eliminada correctamente']);
    }
}
