<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;


Route::post('/register', [AuthController::class, 'register']);


Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});

// 🔓 Pública (registro)
Route::post('users', [UserController::class, 'store']);

// 🔒 Protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::get('users', [UserController::class, 'index']);
    Route::get('users/{user}', [UserController::class, 'show']);
    Route::put('users/{user}', [UserController::class, 'update']);
    Route::delete('users/{user}', [UserController::class, 'destroy']);
});


// Rutas generadas autom�ticamente
    Route::apiResource('clientes', \App\Http\Controllers\Api\ClienteController::class);
Route::apiResource('servicios', \App\Http\Controllers\Api\ServicioController::class);
Route::apiResource('estatus', \App\Http\Controllers\Api\EstatusController::class);
Route::apiResource('medicos', \App\Http\Controllers\Api\MedicoController::class);
Route::apiResource('citas', \App\Http\Controllers\Api\CitaController::class);
Route::apiResource('servicios-citas', \App\Http\Controllers\Api\ServiciosCitaController::class);
Route::apiResource('horarios', \App\Http\Controllers\Api\HorarioController::class);
Route::apiResource('medicos-horarios', \App\Http\Controllers\Api\MedicosHorarioController::class);
Route::apiResource('roles', \App\Http\Controllers\Api\RolController::class);
