<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades;
use App\Http\Controllers\Auth\RegisteredUserController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// web.php
Route::get('/verificar-email/{id}', [RegisteredUserController::class, 'showVerificationForm'])
    ->name('confirma.email.view');
    
Route::post('/verifica-email/{id}', [RegisteredUserController::class, 'verifica_email'])
    ->name('verifica.email');




require __DIR__.'/auth.php';
