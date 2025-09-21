<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;

// Главная страница - перенаправление на dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Dashboard с постами
Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');

// Ресурсные маршруты для постов
Route::resource('posts', PostController::class);

// Маршруты профиля (добавьте эту группу)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Маршруты аутентификации Breeze
require __DIR__.'/auth.php';