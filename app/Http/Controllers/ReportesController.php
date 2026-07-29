<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asistencia;
use App\Models\Novedad;
use App\Models\User;
use Carbon\Carbon;

class ReportesController extends Controller
{
    // REPORTE GENERAL (todo)
    public function general()
    {
        return response()->json([
            'asistencias' => Asistencia::with(['usuario', 'turno'])->get(),
            'novedades'   => Novedad::with('usuario')->get(),
            'usuarios'    => User::with('area')->get()
        ]);
    }

    // REPORTE POR USUARIO
    public function porUsuario($usuario_id)
    {
        $usuario = User::find($usuario_id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        return response()->json([
            'usuario'     => $usuario,
            'asistencias' => Asistencia::where('usuario_id', $usuario_id)->with('turno')->get(),
            'novedades'   => Novedad::where('usuario_id', $usuario_id)->get()
        ]);
    }

    // REPORTE POR ÁREA
    public function porArea($area_id)
    {
        $usuarios = User::where('area_id', $area_id)->get();

        return response()->json([
            'area_id'     => $area_id,
            'usuarios'    => $usuarios,
            'asistencias' => Asistencia::whereHas('usuario', function ($q) use ($area_id) {
                $q->where('area_id', $area_id);
            })->with(['usuario', 'turno'])->get(),
            'novedades'   => Novedad::whereHas('usuario', function ($q) use ($area_id) {
                $q->where('area_id', $area_id);
            })->with('usuario')->get()
        ]);
    }

    // REPORTE POR RANGO DE FECHAS
    public function porRangoFechas(Request $request)
    {
        $request->validate([
            'inicio' => 'required|date',
            'fin'    => 'required|date'
        ]);

        return response()->json([
            'asistencias' => Asistencia::whereBetween('fecha', [$request->inicio, $request->fin])
                ->with(['usuario', 'turno'])
                ->get(),

            'novedades' => Novedad::whereBetween('fecha', [$request->inicio, $request->fin])
                ->with('usuario')
                ->get()
        ]);
    }

    // REPORTE DE HORAS TRABAJADAS POR USUARIO
    public function horasTrabajadas($usuario_id)
    {
        $usuario = User::find($usuario_id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $asistencias = Asistencia::where('usuario_id', $usuario_id)->get();

        $totalHoras = $asistencias->sum('horas_trabajadas');

        return response()->json([
            'usuario'      => $usuario,
            'total_horas'  => $totalHoras,
            'asistencias'  => $asistencias
        ]);
    }

    // REPORTE COMBINADO (asistencia + novedades por fecha)
    public function combinadoPorFecha(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date'
        ]);

        return response()->json([
            'asistencias' => Asistencia::whereDate('fecha', $request->fecha)
                ->with(['usuario', 'turno'])
                ->get(),

            'novedades' => Novedad::whereDate('fecha', $request->fecha)
                ->with('usuario')
                ->get()
        ]);
    }
}
