<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaCatastralController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/layers', [CategoriaCatastralController::class, 'showLayerData']);
Route::get('/data-element', [CategoriaCatastralController::class, 'getDataElement']);
Route::get('/data-element-filter', [CategoriaCatastralController::class, 'getDataElementFilter']);
Route::get('/data-streettype', [CategoriaCatastralController::class, 'getDataStreetType']);
