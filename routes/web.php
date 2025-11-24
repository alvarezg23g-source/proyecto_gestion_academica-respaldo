<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MatriculaController;

// Página principal (login + registro)
Route::get('/', function () {
    return view('auth');
})->name('home');

// Rutas de autenticación
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login con Google
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Dashboard y gestión de matrículas (requieren autenticación)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MatriculaController::class, 'index'])->name('dashboard');
    Route::post('/matriculas', [MatriculaController::class, 'store'])->name('matriculas.store');
    Route::get('/matriculas/{id}/edit', [MatriculaController::class, 'edit'])->name('matriculas.edit');
    Route::put('/matriculas/{id}', [MatriculaController::class, 'update'])->name('matriculas.update');
    Route::delete('/matriculas/{id}', [MatriculaController::class, 'destroy'])->name('matriculas.destroy');

    // Ruta adicional para obtener datos de matrícula en JSON
    Route::get('/matriculas/{id}', [MatriculaController::class, 'show'])->name('matriculas.show');

    // Ruta para exportar matrículas a Excel
    Route::get('/exportar-matriculas-excel/{tipo?}', [MatriculaController::class, 'exportarExcel'])->name('matriculas.exportar.excel');

    // RUTAS DE GESTIÓN DE ASISTENCIAS - AGREGAR DENTRO DEL GRUPO AUTH
    Route::post('/asistencias', [MatriculaController::class, 'storeAsistencia'])->name('asistencias.store');
    Route::delete('/asistencias/{id}', [MatriculaController::class, 'destroyAsistencia'])->name('asistencias.destroy');
    Route::get('/exportar-asistencias-excel', [MatriculaController::class, 'exportarAsistenciasExcel'])->name('asistencias.exportar.excel');
});
