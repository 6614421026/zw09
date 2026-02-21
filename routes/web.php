<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EVCarController;

Route::resource('/evcar', EVCarController::class);