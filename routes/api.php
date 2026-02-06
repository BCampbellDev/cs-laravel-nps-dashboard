<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NpsAlertIngestController;
use App\Http\Controllers\Api\WpAlertPublishedController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'abilities:nps:ingest'])
    ->post('/nps-alerts/ingest', [NpsAlertIngestController::class, 'ingest']);



Route::post('/nps-alerts/wp-nps-status-changed', [WpAlertPublishedController::class, 'handle'])
    ->middleware(['auth:sanctum', 'abilities:nps:wp-published']);
