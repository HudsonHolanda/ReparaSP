<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ViewController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\AuthController;

// Páginas estáticas
Route::get('web/index', [ViewController::class, 'index']);
Route::get('web/sobre', [ViewController::class, 'sobre']);
Route::get('web/relatos', [ViewController::class, 'relatos']);
Route::get('web/relatar', [ReportController::class, 'relatar']);
Route::get('web/login', [AuthController::class, 'login']);

