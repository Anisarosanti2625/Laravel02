<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
Use App\Http\Controllers\AuthController;
Use App\Http\Controllers\KategoriController;
Use App\Http\Controllers\BeritaController;

Route::get('/hash', function () {
    return Hash::make('12345678');
});

Route::get('login',[AuthController::class, 'showLogin']);
Route::post('login',[AuthController::class, 'login']);

Route::get('/register',[AuthController::class, 'showRegister']);
Route::post('/register',[AuthController::class, 'register']);

Route::middleware('auth')->group(function() {
    Route::get('/dashboard', function(){
        return view('admin.index');
    })->middleware('auth');

    Route::resource('/kategori', KategoriController::class);
    Route::resource('/berita', BeritaController::class);
});

Route::post('/logout',[AuthController::class, 'logout']);