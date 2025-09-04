<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TesteController;

Route::get('/teste', [TesteController::class, 'index']);

