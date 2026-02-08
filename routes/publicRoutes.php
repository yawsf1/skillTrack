<?php 
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;

Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('reactivate', [AuthController::class, 'reactivate']);
    Route::post('checkEmail', [AuthController::class, 'checkEmail']);
    Route::get('google/redirect', [GoogleController::class, 'redirectToGoogle']);
});
