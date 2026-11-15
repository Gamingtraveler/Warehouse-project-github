<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ItemsController;


Route::get('/suppliers', [SupplierController::class, 'index']);
Route::post('/suppliers', [SupplierController::class, 'store']); 

Route::get('/items', [ItemsController::class, 'index']);
Route::post('/items', [ItemsController::class, 'store']); 



Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});