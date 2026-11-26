<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ItemsController;

// Home route
Route::get('/', function () {
    return view('home');
})->name('home');

Route::redirect('/home', '/');

Route::view('/create', 'create')->name('create.index');

// Suppliers routes
Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');

// Items routes
Route::get('/items', [ItemsController::class, 'index'])->name('items.index');
Route::get('/items/create', [ItemsController::class, 'create'])->name('items.create');
Route::get('/items/{item}/edit', [ItemsController::class, 'edit'])->name('items.edit');
Route::put('/items/{item}', [ItemsController::class, 'update'])->name('items.update');
Route::post('/items', [ItemsController::class, 'store'])->name('items.store');
Route::delete('/items/{item}', [ItemsController::class, 'destroy'])->name('items.destroy');