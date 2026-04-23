<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VoyageController;
use App\Http\Controllers\ReservationController;

Route::post('/register', [ClientController::class, 'register']);
Route::post('/login', [ClientController::class, 'login']);

Route::get('/clients', [ClientController::class, 'index']);
Route::get('/clients/{id}', [ClientController::class, 'show']);
Route::put('/clients/{id}', [ClientController::class, 'update']);
Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

Route::get('/voyages/search', [VoyageController::class, 'search']);

Route::get('/voyages', function () {
    return \App\Models\Voyage::select('ville_depart','ville_arrivee')->get();
});

Route::get('/voyages/popular', [VoyageController::class, 'popular']);

Route::post('/reservation', [ReservationController::class, 'store']);
