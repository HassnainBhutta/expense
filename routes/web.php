<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// redirect login or dashboard
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard.index')
        : redirect()->route('show_login_form');
});

// guest routes
Route::middleware('guest')->group(function () {
    // show register and login forms
    Route::get('/register', [AuthController::class, 'register_form'])->name('show_register_form');
    Route::get('/login', [AuthController::class, 'login_form'])->name('show_login_form');

    // register and login actions
    Route::post('/register', [AuthController::class, 'register'])->name('register_user');
    Route::post('/login', [AuthController::class, 'login'])->name('login_user');
});

// authenticated routes
Route::middleware('auth')->group(function () {
    // show dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // logout route
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // categories routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');

    // delete a category
    Route::delete('/categories/destroy/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});
