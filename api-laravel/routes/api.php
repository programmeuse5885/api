<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MaterialsController;
use App\Http\Controllers\Api\SuppliersController;
use App\Http\Controllers\Api\CategoriesController;

// Rutas para Materiales
Route::get('/materials', [MaterialsController::class, 'index']);
Route::get('/materials/{id}', [MaterialsController::class, 'show']);
Route::post('/materials', [MaterialsController::class, 'store']);
Route::put('/materials/{id}', [MaterialsController::class, 'update']);
Route::patch('/materials/{id}', [MaterialsController::class, 'updatePartial']);
Route::delete('/materials/{id}', [MaterialsController::class, 'destroy']);

// Rutas para Proveedores
Route::get('/suppliers', [SuppliersController::class, 'index']);
Route::get('/suppliers/{id}', [SuppliersController::class, 'show']);
Route::post('/suppliers', [SuppliersController::class, 'store']);
Route::put('/suppliers/{id}', [SuppliersController::class, 'update']);
Route::patch('/suppliers/{id}', [SuppliersController::class, 'updatePartial']);
Route::delete('/suppliers/{id}', [SuppliersController::class, 'destroy']);

// Rutas para Categorías
Route::get('/categories', [CategoriesController::class, 'index']);
Route::get('/categories/{id}', [CategoriesController::class, 'show']);
Route::post('/categories', [CategoriesController::class, 'store']);
Route::put('/categories/{id}', [CategoriesController::class, 'update']);
Route::patch('/categories/{id}', [CategoriesController::class, 'updatePartial']);
Route::delete('/categories/{id}', [CategoriesController::class, 'destroy']);
