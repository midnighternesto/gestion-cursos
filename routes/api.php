<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\CursoController;

Route::apiResource('docentes', DocenteController::class);
Route::apiResource('cursos', CursoController::class);