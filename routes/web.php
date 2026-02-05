<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [AdminController::class, 'showHome'])->name('home');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected admin routes
Route::middleware('auth')->group(function () {
    Route::get('/administrador', [AdminController::class, 'edit'])->name('admin.edit');
    Route::post('/administrador', [AdminController::class, 'update'])->name('admin.update');

    // Product CRUD routes
    Route::get('/administrador/productos', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/administrador/productos/crear', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/administrador/productos', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/administrador/productos/{product}/editar', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/administrador/productos/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/administrador/productos/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
});
