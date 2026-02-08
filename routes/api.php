<?php
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('reactivate', [AuthController::class, 'reactivate']);
    Route::post('checkEmail', [AuthController::class, 'checkEmail']);

    Route::get('google/redirect', [GoogleController::class, 'redirectToGoogle']);
});

Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


Route::middleware(['auth:api', 'active'])->group(function () {
    Route::prefix('auth')->group(function (){
        Route::get('user', [AuthController::class, 'user']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('deactivate', [AuthController::class, 'deactivate']);
    });
});
