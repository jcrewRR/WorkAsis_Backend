<?php

use Illuminate\Support\Facades\Route;

// CONTROLADORES
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\AreasController;
use App\Http\Controllers\TurnosController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\NovedadesController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\SoporteController;
use App\Http\Controllers\NominaController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (SIN JWT)
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/refresh', [AuthController::class, 'refresh']);

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (JWT OBLIGATORIO)
|--------------------------------------------------------------------------
*/

Route::middleware([\App\Http\Middleware\JwtMiddleware::class])->group(function () {

    // Perfil del usuario autenticado
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | ASISTENCIA
    |--------------------------------------------------------------------------
    */
    Route::post('/asistencia/entrada', [AsistenciaController::class, 'entrada']);
    Route::post('/asistencia/salida', [AsistenciaController::class, 'salida']);
    Route::get('/asistencia', [AsistenciaController::class, 'index']);
    Route::get('/asistencia/{id}', [AsistenciaController::class, 'show']);
    Route::get('/asistencia/usuario/{usuario_id}', [AsistenciaController::class, 'porUsuario']);
    Route::post('/asistencia/fecha', [AsistenciaController::class, 'porFecha']);
    Route::get('/asistencia/area/{area_id}', [AsistenciaController::class, 'porArea']);

    /*
    |--------------------------------------------------------------------------
    | NOVEDADES
    |--------------------------------------------------------------------------
    */
    Route::get('/novedades', [NovedadesController::class, 'index']);
    Route::post('/novedades', [NovedadesController::class, 'store']);
    Route::get('/novedades/{id}', [NovedadesController::class, 'show']);
    Route::put('/novedades/{id}', [NovedadesController::class, 'update']);
    Route::delete('/novedades/{id}', [NovedadesController::class, 'destroy']);
    Route::get('/novedades/usuario/{usuario_id}', [NovedadesController::class, 'porUsuario']);
    Route::post('/novedades/fecha', [NovedadesController::class, 'porFecha']);
    Route::get('/novedades/area/{area_id}', [NovedadesController::class, 'porArea']);

    /*
    |--------------------------------------------------------------------------
    | SOPORTE
    |--------------------------------------------------------------------------
    */
    Route::get('/soporte', [SoporteController::class, 'index']);
    Route::post('/soporte', [SoporteController::class, 'store']);
    Route::get('/soporte/{id}', [SoporteController::class, 'show']);
    Route::put('/soporte/{id}/estado', [SoporteController::class, 'actualizarEstado']);
    Route::put('/soporte/{id}/respuesta', [SoporteController::class, 'responder']);
    Route::delete('/soporte/{id}', [SoporteController::class, 'destroy']);
    Route::get('/soporte/usuario/{usuario_id}', [SoporteController::class, 'porUsuario']);
    Route::get('/soporte/estado/{estado}', [SoporteController::class, 'porEstado']);
    Route::post('/soporte/fecha', [SoporteController::class, 'porFecha']);
});

/*
|--------------------------------------------------------------------------
| RUTAS SOLO ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['jwt.verify', 'role:admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USUARIOS
    |--------------------------------------------------------------------------
    */
    Route::get('/usuarios', [UsuariosController::class, 'index']);
    Route::post('/usuarios', [UsuariosController::class, 'store']);
    Route::get('/usuarios/{id}', [UsuariosController::class, 'show']);
    Route::put('/usuarios/{id}', [UsuariosController::class, 'update']);
    Route::delete('/usuarios/{id}', [UsuariosController::class, 'destroy']);
    Route::put('/usuarios/{id}/rol', [UsuariosController::class, 'cambiarRol']);

    /*
    |--------------------------------------------------------------------------
    | ÁREAS
    |--------------------------------------------------------------------------
    */
    Route::get('/areas', [AreasController::class, 'index']);
    Route::post('/areas', [AreasController::class, 'store']);
    Route::get('/areas/{id}', [AreasController::class, 'show']);
    Route::put('/areas/{id}', [AreasController::class, 'update']);
    Route::delete('/areas/{id}', [AreasController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | TURNOS
    |--------------------------------------------------------------------------
    */
    Route::get('/turnos', [TurnosController::class, 'index']);
    Route::post('/turnos', [TurnosController::class, 'store']);
    Route::get('/turnos/{id}', [TurnosController::class, 'show']);
    Route::put('/turnos/{id}', [TurnosController::class, 'update']);
    Route::delete('/turnos/{id}', [TurnosController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| RUTAS ADMIN Y SUPERVISOR
|--------------------------------------------------------------------------
*/

Route::middleware(['jwt.verify', 'role:admin,supervisor'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | REPORTES
    |--------------------------------------------------------------------------
    */
    Route::get('/reportes/general', [ReportesController::class, 'general']);
    Route::get('/reportes/usuario/{usuario_id}', [ReportesController::class, 'porUsuario']);
    Route::get('/reportes/area/{area_id}', [ReportesController::class, 'porArea']);
    Route::post('/reportes/rango', [ReportesController::class, 'porRangoFechas']);
    Route::get('/reportes/horas/{usuario_id}', [ReportesController::class, 'horasTrabajadas']);
    Route::post('/reportes/combinado', [ReportesController::class, 'combinadoPorFecha']);

    /*
    |--------------------------------------------------------------------------
    | NÓMINA
    |--------------------------------------------------------------------------
    */
    Route::get('/nomina/general', [NominaController::class, 'general']);
    Route::get('/nomina/usuario/{usuario_id}', [NominaController::class, 'porUsuario']);
    Route::get('/nomina/area/{area_id}', [NominaController::class, 'porArea']);
    Route::post('/nomina/rango', [NominaController::class, 'porRango']);
});
