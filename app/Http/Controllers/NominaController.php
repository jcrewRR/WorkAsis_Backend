<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Asistencia;
use App\Models\Novedad;
use Carbon\Carbon;

class NominaController extends Controller
{
    // NOMINA GENERAL (todos los usuarios)
    public function general()
    {
        $usuarios = User::with('area')->get();
        $nomina = [];

        foreach ($usuarios as $usuario) {
            $nomina[] = $this->calcularNominaUsuario($usuario->id);
        }

        return response()->json($nomina);
    }

    // NOMINA POR USUARIO
    public function porUsuario($usuario_id)
    {
        $usuario = User::find($usuario_id);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        return response()->json($this->calcularNominaUsuario($usuario_id));
    }

    // NOMINA POR ÁREA
    public function porArea($area_id)
    {
        $usuarios = User::where('area_id', $area_id)->get();
        $nomina = [];

        foreach ($usuarios as $usuario) {
            $nomina[] = $this->calcularNominaUsuario($usuario->id);
        }

        return response()->json([
            'area_id' => $area_id,
            'nomina'  => $nomina
        ]);
    }

    // NOMINA POR RANGO DE FECHAS
    public function porRango(Request $request)
    {
        $request->validate([
            'inicio' => 'required|date',
            'fin'    => 'required|date'
        ]);

        $usuarios = User::all();
        $nomina = [];

        foreach ($usuarios as $usuario) {
            $nomina[] = $this->calcularNominaUsuario($usuario->id, $request->inicio, $request->fin);
        }

        return response()->json($nomina);
    }

    // FUNCIÓN PRINCIPAL DE CÁLCULO
    private function calcularNominaUsuario($usuario_id, $inicio = null, $fin = null)
    {
        $usuario = User::with('area')->find($usuario_id);

        if (!$usuario) {
            return null;
        }

        // Rango de fechas
        $inicio = $inicio ? Carbon::parse($inicio) : Carbon::now()->startOfMonth();
        $fin    = $fin ? Carbon::parse($fin) : Carbon::now()->endOfMonth();

        // Asistencias del rango
        $asistencias = Asistencia::where('usuario_id', $usuario_id)
            ->whereBetween('fecha', [$inicio, $fin])
            ->get();

        // Novedades del rango
        $novedades = Novedad::where('usuario_id', $usuario_id)
            ->whereBetween('fecha', [$inicio, $fin])
            ->get();

        // Horas trabajadas
        $horasTrabajadas = $asistencias->sum('horas_trabajadas');

        // Ausencias
        $ausencias = $novedades->where('tipo', 'ausencia')->count();

        // Incapacidades
        $incapacidades = $novedades->where('tipo', 'incapacidad')->count();

        // Permisos
        $permisos = $novedades->where('tipo', 'permiso')->count();

        // Cálculo básico de pago (ejemplo)
        $valorHora = 10000; // Ajustable según tu sistema
        $totalPagar = $horasTrabajadas * $valorHora;

        return [
            'usuario'        => $usuario,
            'horas_trabajadas' => $horasTrabajadas,
            'ausencias'        => $ausencias,
            'incapacidades'    => $incapacidades,
            'permisos'         => $permisos,
            'total_pagar'      => $totalPagar,
            'rango' => [
                'inicio' => $inicio->toDateString(),
                'fin'    => $fin->toDateString()
            ]
        ];
    }
}
