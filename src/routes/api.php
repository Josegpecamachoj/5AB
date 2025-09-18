<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Agregar el controlador EventoController
use App\Http\Controllers\EventoController;
use App\Http\Controllers\AsistentesController;
use App\Http\Controllers\PonentesController;
/**
* Rutas para el recurso Evento.
*/
// Recuperar todos los eventos
Route::get('/eventos', [EventoController::class, 'index']);
// Almacenar un evento nuevo
Route::post('/eventos', [EventoController::class, 'store']);
// Recuperar un evento específico
Route::get('/eventos/{id}', [EventoController::class, 'show']);
// Actualizar un evento específico
Route::put('/eventos/{evento}', [EventoController::class, 'update']);
// Eliminar un evento específico
Route::delete('/eventos/{id}', [EventoController::class, 'destroy']);

/**
* Rutas para el recurso Asistentes
*/
Route::get('/asistentes', [AsistentesController::class, 'index']);
Route::post('/asistentes', [AsistentesController::class, 'store']);
Route::get('/asistentes/{id}', [AsistentesController::class, 'show']);
Route::put('/asistentes/{id}', [AsistentesController::class, 'update']);
Route::delete('/asistentes/{id}', [AsistentesController::class, 'destroy']);

/**
* Rutas para el recurso Ponentes
*/
Route::get('/ponentes', [PonentesController::class, 'index']);
Route::post('/ponentes', [PonentesController::class, 'store']);
Route::get('/ponentes/{id}', [PonentesController::class, 'show']);
Route::put('/ponentes/{id}', [PonentesController::class, 'update']);
Route::delete('/ponentes/{id}', [PonentesController::class, 'destroy']);