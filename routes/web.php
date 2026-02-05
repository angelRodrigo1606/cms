<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'showHome'])->name('home');

Route::get('/administrador', [AdminController::class, 'edit'])->name('admin.edit');
Route::post('/administrador', [AdminController::class, 'update'])->name('admin.update');
