<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ViewController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AgentAuthController;
use App\Http\Controllers\Web\DashboardController;

// Páginas estáticas
Route::get('/', [ViewController::class, 'index']);
Route::get('web/sobre', [ViewController::class, 'sobre']);
Route::get('/login', [AuthController::class, 'loginPage'])->name('login.page');
Route::get('/dashboard', [ViewController::class, 'dashboard']);


// Relatos (apenas para usuários logados)
Route::get('web/relatar', [ReportController::class, 'relatar'])
    ->middleware('auth')
    ->name('reports.create');
Route::post('web/relatar', [ReportController::class, 'store'])
    ->middleware('auth')
    ->name('reports.store');

// Listagem de relatos (pode ser pública)
Route::get('web/relatos', [ReportController::class, 'index'])->name('reports.index');

// Meus Relatos
Route::get('web/meus-relatos', [ReportController::class, 'meusRelatos'])
    ->middleware('auth')
    ->name('reports.my');
Route::get('web/meus-relatos/{id}/edit', [ReportController::class, 'edit'])
    ->middleware('auth')
    ->name('reports.edit');
Route::put('web/meus-relatos/{id}', [ReportController::class, 'update'])
    ->middleware('auth')
    ->name('reports.update');
Route::delete('web/meus-relatos/{id}', [ReportController::class, 'destroy'])
    ->middleware('auth')
    ->name('reports.destroy');

//Autenticação do usuário
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login dos agentes
Route::get('/agente', [AgentAuthController::class, 'page'])->name('agent.page');
Route::post('/agente', [AgentAuthController::class, 'registerOrLogin'])->name('agent.auth');
Route::post('/agente/logout', [AgentAuthController::class, 'logout'])->name('agent.logout');

// Dashboard protegido
Route::middleware('auth:agent')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});


