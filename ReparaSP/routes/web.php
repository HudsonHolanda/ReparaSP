<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ViewController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\AuthController;

// Páginas estáticas
Route::get('web/index', [ViewController::class, 'index']);
Route::get('web/sobre', [ViewController::class, 'sobre']);
Route::get('web/login', [AuthController::class, 'login']);
// Relatos
Route::get('web/relatar', [ReportController::class, 'relatar'])->name('reports.create');
Route::post('web/relatar', [ReportController::class, 'store'])->name('reports.store');
Route::get('web/relatos', [ReportController::class, 'index'])->name('reports.index');



