<?php

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserPostController;
use Illuminate\Support\Facades\Route;



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/posts/create', [UserPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [UserPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{id}/edit', [UserPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{id}', [UserPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [UserPostController::class, 'destroy'])->name('posts.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('posts', PostController::class);
});

Route::get('/', [UserPostController::class, 'index'])->name('home');
Route::get('/posts', [UserPostController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [UserPostController::class, 'show'])->name('posts.show');

require __DIR__.'/auth.php';
