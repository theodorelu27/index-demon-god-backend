<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\SetController;

Route::apiResource('cards', CardController::class)->only(['index', 'show']);
Route::apiResource('families', FamilyController::class)->only(['index', 'show']);
Route::apiResource('sets', SetController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('cards', CardController::class)->except(['index', 'show']);
    Route::apiResource('families', FamilyController::class)->except(['index', 'show']);
    Route::apiResource('sets', SetController::class)->except(['index', 'show']);
});