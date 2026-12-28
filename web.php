<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BugController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users & Admins can list, report, and view bugs
    Route::get('/bugs', [BugController::class, 'index'])->name('bugs.index');
    Route::get('/bugs/create', [BugController::class, 'create'])->name('bugs.create');
    Route::post('/bugs', [BugController::class, 'store'])->name('bugs.store');
    Route::get('/bugs/{bug}', [BugController::class, 'show'])->name('bugs.show');

    // Admin-only routes: edit, update, status change, delete bugs & manage users
    Route::middleware('admin')->group(function () {
        Route::get('/bugs/{bug}/edit', [BugController::class, 'edit'])->name('bugs.edit');
        Route::put('/bugs/{bug}', [BugController::class, 'update'])->name('bugs.update');
        Route::patch('/bugs/{bug}', [BugController::class, 'update']);
        Route::patch('/bugs/{bug}/status', [BugController::class, 'updateStatus'])->name('bugs.status');
        Route::delete('/bugs/{bug}', [BugController::class, 'destroy'])->name('bugs.destroy');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
