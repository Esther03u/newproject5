<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('user', [UserController::class, 'index']);
Route::post('user/login', [UserController::class, 'login']);

Route::get('user/register', [UserController::class, 'register']);
Route::post('user/register', [UserController::class, 'processRegister']);

Route::middleware('checkuser')->group(function () {
    Route::get('user/home', function () {
        return view('home');
    });
    Route::get('user/change-password', [UserController::class, 'changePassword']);
    Route::post('user/change-password', [UserController::class, 'processChangePassword']);
    Route::get('user/logout', [UserController::class, 'logout']);
});
