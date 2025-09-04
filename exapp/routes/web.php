<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TesteController;

Route::get('/teste', [TesteController::class, 'index']);


Route::get('/', function () {
    return view('welcome');
});
