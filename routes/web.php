<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [StoryController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {

    Route::get('/stories/create', [StoryController::class, 'create'])->name('stories.create');
    Route::get('/profile', [StoryController::class, 'myStories'])->name('profile');

    Route::get('/stories/{story}/edit', [StoryController::class, 'edit'])->name('stories.edit');

    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
    Route::put('/stories/{story}', [StoryController::class, 'update'])->name('stories.update');
    Route::delete('/stories/{story}', [StoryController::class, 'destroy'])->name('stories.destroy');
});


Route::get('/stories/{story}', [StoryController::class, 'card'])->name('card.show');
Route::get('/tags/{tag:slug}', [TagController::class, 'show'])->name('tags.show');

Route::middleware('moderator')->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::post('/admin/approve/{id}', [AdminController::class, 'approve']);
    Route::delete('/admin/delete/{id}', [AdminController::class, 'delete']);
});