<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\MeuDevCardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DevNoteController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\CrachaController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);
Route::get('/devnote', [DevNoteController::class, 'index']);

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/perfil', [PerfilController::class, 'index']);
    Route::get('/meudevcard', [MeuDevCardController::class, 'index']);
    Route::get('/admin', [AdminController::class, 'index']);

    Route::get('/funcionarios', [FuncionarioController::class, 'index']);
    Route::get('/funcionarios/editar/{id}', [FuncionarioController::class, 'edit']);
    Route::post('/funcionarios/salvar', [FuncionarioController::class, 'store']);
    Route::delete('/funcionarios/excluir', [FuncionarioController::class, 'destroy']);
    Route::put('/funcionarios/alterar', [FuncionarioController::class, 'update']);

    Route::get('/crachas', [CrachaController::class, 'index']);
    Route::get('/crachas/editar/{id}', [CrachaController::class, 'edit']);
    Route::post('/crachas/salvar', [CrachaController::class, 'store']);
    Route::delete('/crachas/excluir', [CrachaController::class, 'destroy']);
    Route::put('/crachas/alterar', [CrachaController::class, 'update']);

});
