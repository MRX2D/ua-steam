<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController; 
use App\Http\Controllers\FastResetController;
use App\Http\Controllers\CommunityController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('home');
Route::get('/community', [CommunityController::class, 'index'])->name('community');
Route::get('/library', [GameController::class, 'library'])->name('library');
Route::get('/game/{id}', [GameController::class, 'show'])->name('game.show');

Route::post('/fast-forgot', [FastResetController::class, 'checkEmail']);
Route::get('/fast-reset', [FastResetController::class, 'showResetForm']);
Route::post('/fast-reset', [FastResetController::class, 'updatePassword']);
Route::get('/setup-community', [CommunityController::class, 'setup']);

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/profile/visuals', [ProfileController::class, 'updateVisuals'])->name('profile.visuals');
    
    Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
    Route::post('/game/store', [GameController::class, 'store'])->name('game.store');
    Route::get('/game/{id}/edit', [GameController::class, 'edit'])->name('games.edit');
    Route::post('/game/{id}/update', [GameController::class, 'update'])->name('game.update');
    Route::delete('/game/{id}', [GameController::class, 'destroy'])->name('game.destroy');

    Route::post('/community/post', [CommunityController::class, 'store'])->name('community.store');
    Route::delete('/community/post/{id}', [CommunityController::class, 'destroy'])->name('community.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';