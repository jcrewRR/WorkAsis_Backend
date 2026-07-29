<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soporte;
use App\Models\User;
use Carbon\Carbon;

class SoporteController extends Controller
{
    // LISTAR TODAS LAS SOLICITUDES DE SOPORTE
    public function index()
    {
        $soportes = Soporte::with('usuario')->get();
        return response()->json($soportes);
    }

    // CREAR SOLICITUD DE SOPORTE
    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'categoria'  => 'required|string|max:100', // técnico, acceso, administrativo, etc.
            'descripcion'=> 'required|string|max:500'
        ]);

        $soporte = Soporte::create([
            'usuario_id' => $request->usuario_id,
            'categoria'  => $request->categoria,
            'descripcion'=> $request->descripcion,
            'estado'     => 'pendiente',
            'fecha'      => Carbon::now()->toDateString(),
        ]);

        return response()->json([
            'message' => 'Solicitud de soporte creada correctamente',
            'soporte' => $soporte
        ], 201);
    }

    // VER SOLICITUD POR ID
    public function show($id)
    {
        $soporte = Soporte::with('usuario')->find($id);

        if (!$soporte) {
            return response()->json(['error' => 'Solicitud de soporte no encontrada'], 404);
        }

        return response()->json($soporte);
    }

    // ACTUALIZAR ESTADO DE SOPORTE
    public function actualizarEstado(Request $request, $id)
    {
        $soporte = Soporte::find($id);

        if (!$soporte) {
            return response()->json(['error' => 'Solicitud de soporte no encontrada'], 404);
        }

        $request->validate([
            'estado' => 'required|string|max:50' // pendiente, en proceso, resuelto
        ]);

        $soporte->estado = $request->estado;
        $soporte->save();

        return response()->json([
            'message' => 'Estado actualizado correctamente',
            'soporte' => $soporte
        ]);
    }

    // AGREGAR RESPUESTA DEL EQUIPO DE SOPORTE
    public function responder(Request $request, $id)
    {
        $soporte = Soporte::find($id);

        if (!$soporte) {
            return response()->json(['error' => 'Solicitud de soporte no encontrada'], 404);
        }

        $request->validate([
            'respuesta' => 'required|string|max:500'
        ]);

        $soporte->respuesta = $request->respuesta;
        $soporte->estado = 'resuelto';
        $soporte->fecha_respuesta = Carbon::now()->toDateTimeString();
        $soporte->save();

        return response()->json([
            'message' => 'Respuesta registrada correctamente',
            'soporte' => $soporte
        ]);
    }

    // ELIMINAR SOLICITUD DE SOPORTE
    public function destroy($id)
    {
        $soporte = Soporte::find($id);

        if (!$soporte) {
            return response()->json(['error' => 'Solicitud de soporte no encontrada'], 404);
        }

        $soporte->delete();

        return response()->json(['message' => 'Solicitud de soporte eliminada correctamente']);
    }

    // FILTRAR POR USUARIO
    public function porUsuario($usuario_id)
    {
        $soportes = Soporte::where('usuario_id', $usuario_id)
            ->with('usuario')
            ->get();

        return response()->json($soportes);
    }

    // FILTRAR POR ESTADO
    public function porEstado($estado)
    {
        $soportes = Soporte::where('estado', $estado)
            ->with('usuario')
            ->get();

        return response()->json($soportes);
    }

    // FILTRAR POR FECHA
    public function porFecha(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date'
        ]);

        $soportes = Soporte::whereDate('fecha', $request->fecha)
            ->with('usuario')
            ->get();

        return response()->json($soportes);
    }
}
