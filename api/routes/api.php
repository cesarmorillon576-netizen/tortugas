<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmaController;
use App\Http\Controllers\TortugaController;

Route::apiResource('/armas', ArmaController::class);
Route::apiResource('/tortugas', TortugaController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
