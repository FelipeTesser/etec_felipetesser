<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcademicRecordController;
use Illuminate\Support\Facades\Route;

// Rota da Página Inicial (Home)
Route::get('/', function () {
    return view('welcome');
});

// Rotas Institucionais do Portal (Focadas no eixo do Felipe)
Route::get('/cursos', function () {
    return view('cursos');
});

Route::get('/eventos', function () {
    return view('eventos');
});

// Rota do Dashboard (Busca os dados dinâmicos do banco através do Controller)
Route::get('/dashboard', [AcademicRecordController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rotas de Perfil Protegidas por Autenticação (Padrão do Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Carrega as rotas automáticas de autenticação (Login, Register, etc.)
require __DIR__.'/auth.php';

// Rota de Fallback para capturar erros 404 e renderizar a view customizada
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});