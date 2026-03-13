<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\AlbumController;

Route::get('/', [AuthController::class, 'ShowLoginForm'])->name('home');


Route::get('/login', [AuthController::class, 'ShowLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'ShowRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('fotos', FotoController::class);
    Route::resource('albums', AlbumController::class);
    
   
    Route::post('/fotos/{id}/like', [FotoController::class, 'toggleLike'])->name('fotos.like');
    Route::post('/fotos/{id}/comment', [FotoController::class, 'storeComment'])->name('fotos.comment');
    Route::delete('/fotos/{fotoId}/comment/{komentarId}', [FotoController::class, 'deleteComment'])->name('fotos.comment.delete');
});
