<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Turno;

class TurnosController extends Controller
{
    // LISTAR TURNOS
    public function index()
    {
        return response()->json(Turno::all());
    }

    // CREAR TURNO
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:100',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin'    => 'required|date_format:H:i',
        ]);

        $turno = Turno::create([
            'nombre'      => $request->nombre,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin'    => $request->hora_fin,
        ]);

        return response()->json([
            'message' => 'Turno creado correctamente',
            'turno'   => $turno
        ], 201);
    }

    // VER TURNO POR ID
    public function show($id)
    {
        $turno = Turno::find($id);

        if (!$turno) {
            return response()->json(['error' => 'Turno no encontrado'], 404);
        }

        return response()->json($turno);
    }

    // ACTUALIZAR TURNO
    public function update(Request $request, $id)
    {
        $turno = Turno::find($id);

        if (!$turno) {
            return response()->json(['error' => 'Turno no encontrado'], 404);
        }

        $request->validate([
            'nombre'      => 'sometimes|string|max:100',
            'hora_inicio' => 'sometimes|date_format:H:i',
            'hora_fin'    => 'sometimes|date_format:H:i',
        ]);

        $turno->update([
            'nombre'      => $request->nombre ?? $turno->nombre,
            'hora_inicio' => $request->hora_inicio ?? $turno->hora_inicio,
            'hora_fin'    => $request->hora_fin ?? $turno->hora_fin,
        ]);

        return response()->json([
            'message' => 'Turno actualizado correctamente',
            'turno'   => $turno
        ]);
    }

    // ELIMINAR TURNO
    public function destroy($id)
    {
        $turno = Turno::find($id);

        if (!$turno) {
            return response()->json(['error' => 'Turno no encontrado'], 404);
        }

        $turno->delete();

        return response()->json(['message' => 'Turno eliminado correctamente']);
    }
}