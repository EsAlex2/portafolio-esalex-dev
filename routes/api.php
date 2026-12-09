<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\perfil_controller;

// Route::middleware(['system.jwt'])->group(function() {

    Route::prefix('perfil')->group(function () {
        Route::post('createPerfil', [perfil_controller::class, 'crear_perfil']);
        Route::post('getPerfil', [perfil_controller::class, 'obtener_perfil']);
    });
// });
