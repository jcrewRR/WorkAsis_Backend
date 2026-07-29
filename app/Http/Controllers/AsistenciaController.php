<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asistencia;
use App\Models\User;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    // LISTAR TODAS LAS ASISTENCIAS
    public function index()
    {
        $asistencias = Asistencia::with(['usuario', 'turno'])->get();
        return response()->json($asistencias);
    }

    // REGISTRAR ENTRADA
    public function entrada(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'turno_id'   => 'required|exists:turnos,id'
        ]);

        $usuario_id = $request->usuario_id;

        // Validar si ya marcó entrada hoy
        $yaMarco = Asistencia::where('usuario_id', $usuario_id)
            ->whereDate('fecha', Carbon::today())
            ->whereNotNull('hora_entrada')
            ->first();

        if ($yaMarco) {
            return response()->json(['error' => 'El usuario ya registró entrada hoy'], 400);
        }

        $asistencia = Asistencia::create([
            'usuario_id'   => $usuario_id,
            'turno_id'     => $request->turno_id,
            'fecha'        => Carbon::today(),
            'hora_entrada' => Carbon::now()->format('H:i:s'),
        ]);

        return response()->json([
            'message'    => 'Entrada registrada correctamente',
            'asistencia' => $asistencia
        ], 201);
    }

    // REGISTRAR SALIDA
    public function salida(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id'
        ]);

        $usuario_id = $request->usuario_id;

        // Buscar asistencia del día
        $asistencia = Asistencia::where('usuario_id', $usuario_id)
            ->whereDate('fecha', Carbon::today())
            ->first();

        if (!$asistencia) {
            return response()->json(['error' => 'No se encontró asistencia registrada hoy'], 404);
        }

        if ($asistencia->hora_salida) {
            return response()->json(['error' => 'El usuario ya registró salida hoy'], 400);
        }

        $asistencia->hora_salida = Carbon::now()->format('H:i:s');

        // Calcular horas trabajadas
        $entrada = Carbon::parse($asistencia->hora_entrada);
        $salida  = Carbon::parse($asistencia->hora_salida);

        $asistencia->horas_trabajadas = $entrada->diffInHours($salida);
        $asistencia->save();

        return response()->json([
            'message'    => 'Salida registrada correctamente',
            'asistencia' => $asistencia
        ]);
    }

    // VER ASISTENCIA POR ID
    public function show($id)
    {
        $asistencia = Asistencia::with(['usuario', 'turno'])->find($id);

        if (!$asistencia) {
            return response()->json(['error' => 'Asistencia no encontrada'], 404);
        }

        return response()->json($asistencia);
    }

    // FILTRAR POR USUARIO
    public function porUsuario($usuario_id)
    {
        $asistencias = Asistencia::where('usuario_id', $usuario_id)
            ->with(['usuario', 'turno'])
            ->get();

        return response()->json($asistencias);
    }

    // FILTRAR POR FECHA
    public function porFecha(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date'
        ]);

        $asistencias = Asistencia::whereDate('fecha', $request->fecha)
            ->with(['usuario', 'turno'])
            ->get();

        return response()->json($asistencias);
    }

    // FILTRAR POR ÁREA
    public function porArea($area_id)
    {
        $asistencias = Asistencia::whereHas('usuario', function ($q) use ($area_id) {
            $q->where('area_id', $area_id);
        })
        ->with(['usuario', 'turno'])
        ->get();

        return response()->json($asistencias);
    }
}
