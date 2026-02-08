<?php 
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.auth', 'active'])->group(function () {
    Route::prefix('auth')->group(function (){
        Route::get('user', [AuthController::class, 'user']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('deactivate', [AuthController::class, 'deactivate']);
    });
});
