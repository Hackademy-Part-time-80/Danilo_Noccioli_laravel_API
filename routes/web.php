<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimeController;

Route::get('/', [AnimeController::class, 'index']);
Route::get('/category/{id}', [AnimeController::class, 'category'])->name('category');
Route::get('/anime/{id}', [AnimeController::class, 'anime'])->name('anime');                            