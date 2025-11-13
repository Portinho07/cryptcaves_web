<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MensagemController;
use App\Http\Controllers\Middleware\auth_api;



Route::post('/register_api', [RegisteredUserController::class, 'register_api']);
Route::put('/users/{id}', [RegisteredUserController::class, 'update']);

Route::post('/login_api', [AuthenticatedSessionController::class, 'login_token'] );


//Route::get('/puxa_comentario', [MensagemController::class, 'puxa_comentario']);//


Route::get('/retorna_users', [ProfileController::class, 'retorna_user']);


Route::get('/mensagem/exibe', [MensagemController::class, 'volta_mensagem'] );
Route::post('/mensagem/salvar', [MensagemController::class, 'salvar_mensagem'] );

Route::post('/pdf', [MensagemController::class, 'vem_pdf']);

Route::get('/users_show/{id}', [RegisteredUserController::class, 'show']);
Route::delete('/users/{id}', [RegisteredUserController::class, 'destroy']);



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
