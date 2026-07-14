<?php

use App\Http\Controllers\Api\V1\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::post('/register', [RegisteredUserController::class, 'Store'])->name('register');
Route::post('/login', [LoginController::class, 'store'])->name('login');
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->middleware('auth:sanctum')
        ->name('logout');
    Route::prefix('v1')->group(function () {
        Route::apiResource('/posts', PostController::class);
    });
});
