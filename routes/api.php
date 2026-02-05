<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NpsAlertIngestController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'abilities:nps:ingest'])
    ->post('/nps-alerts/ingest', [NpsAlertIngestController::class, 'ingest']);
