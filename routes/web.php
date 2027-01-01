<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function(){
    Route::view('/register', 'auth.register');
    Route::view('/login', 'auth.login')->name('login');

    Route::post('/register',[UserController::class, 'register']);
    Route::post('/login',[UserController::class, 'login']);
    
});

Route::middleware('auth')->group(function(){
    Route::view('/', 'index');
    Route::post('/logout',[UserController::class, 'logout']);

});




