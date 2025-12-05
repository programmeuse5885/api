<?php

use Illuminate\Support\Facades\Route;

// Página principal (vista welcome o dashboard)
Route::get('/', function () {
    return view('welcome');  // Puedes cambiar esta vista si quieres
});