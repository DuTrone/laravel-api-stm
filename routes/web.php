<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoyageController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\RoleController;

// Route pour l'authenfication avant d'aller au dashboard
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Route vers la page users
Route::middleware('auth')->group(function () {
    // LISTE
    Route::get('/users', [UserController::class, 'index'])->name('list.user');
    // CREATE
    Route::get('/users/create', [UserController::class, 'create'])->name('add.user');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    // EDIT (IMPORTANT: ID obligatoire)
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    // UPDATE
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    // DELETE
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// VOYAGES ROUTES

Route::middleware(['auth'])->group(function () {
    // LISTE
    Route::get('/voyages', [VoyageController::class, 'index'])
        ->name('voyages.index');

    // CREATE
    Route::get('/voyages/create', [VoyageController::class, 'create'])
        ->name('voyages.create');

    // STORE
    Route::post('/voyages', [VoyageController::class, 'store'])
        ->name('voyages.store');

    // EDIT
    Route::get('/voyages/{voyage}/edit', [VoyageController::class, 'edit'])
        ->name('voyages.edit');

    // UPDATE
    Route::put('/voyages/{voyage}', [VoyageController::class, 'update'])
        ->name('voyages.update');

    // DELETE
    Route::delete('/voyages/{voyage}', [VoyageController::class, 'destroy'])
        ->name('voyages.destroy');
});

// Bus

Route::middleware('auth')->group(function(){

    Route::get('/bus', [BusController::class,'index'])->name('bus.index');

    Route::get('/bus/create', [BusController::class,'create'])->name('bus.create');

    Route::post('/bus/store', [BusController::class,'store'])->name('bus.store');

    Route::get('/bus/edit/{bus}', [BusController::class,'edit'])->name('bus.edit');

    Route::put('/bus/update/{bus}', [BusController::class,'update'])->name('bus.update');

    Route::delete('/bus/{bus}', [BusController::class,'destroy'])->name('bus.delete');

});

// Agence

Route::middleware('auth')->group(function(){

Route::get('/agences',[AgenceController::class,'index'])->name('agence.index');

Route::get('/agences/create',[AgenceController::class,'create'])->name('agence.create');

Route::post('/agences/store',[AgenceController::class,'store'])->name('agence.store');

Route::get('/agences/edit/{agence}',[AgenceController::class,'edit'])->name('agence.edit');

Route::put('/agences/update/{agence}',[AgenceController::class,'update'])->name('agence.update');

Route::delete('/agences/{agence}',[AgenceController::class,'destroy'])->name('agence.delete');

});

// Role

Route::middleware('auth')->group(function(){

    Route::get('/roles', [RoleController::class,'index'])->name('roles.index');

    Route::get('/roles/create', [RoleController::class,'create'])->name('roles.create');

    Route::post('/roles/store', [RoleController::class,'store'])->name('roles.store');

    Route::get('/roles/edit/{role}', [RoleController::class,'edit'])->name('roles.edit');

    Route::put('/roles/update/{role}', [RoleController::class,'update'])->name('roles.update');

    Route::delete('/roles/{role}', [RoleController::class,'destroy'])->name('roles.delete');

});
