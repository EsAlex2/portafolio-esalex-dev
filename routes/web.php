<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Bienvenido a mi portafolio profesional EsAlex{Dev}',
        'version' => phpversion(),
        'laravel' => app()->version()
    ]);
});
