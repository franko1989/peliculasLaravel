<?php

use App\Http\Controllers\PruebaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('mostrar',[PruebaController::class,'prueba'])->name('prueba');
Route::get('prueba',[PruebaController::class,'mostrar'])->name('index');

