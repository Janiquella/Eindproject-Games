<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/games/create', [GameController::class, 'create'])->name('games.create');

Route::get('/games/search', [GameController::class, 'search'])->name('games.search');
Route::get('/games', [\App\Http\Controllers\GameController::class, 'index'])->name('games.index');
Route::post('/games', [GameController::class, 'store'])->name('game.store');

Route::get('/games/create', [GameController::class, 'create'])->name('games.create');

Route::delete('games/{game}', [GameController::class, 'destroy'])->name('games.destroy');

Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');

Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');
Route::put('/games/{game}/update', [GameController::class, 'update'])->name('games.update');
Route::middleware('auth')->group(function () {
    Route::post('/games/{game}/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('review.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
Route::middleware(['auth', \App\Http\Middleware\UserAdmin::class])->group(function () {
    Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/{game}', [AdminController::class, 'update'])->name('admin.status');
    Route::delete('/admin/{game}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.destroy');
    Route::resource('genres', GenreController::class);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
