<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/v1/login', [App\Http\Controllers\Api\AuthController::class, 'login']);



Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::get('/v1/admin-only', function () {
        return response()->json([
            'success' => true,
            'message' => 'This is admin area',
        ]);
    });
});



Route::middleware('auth:api')->group(function () {
    Route::get('/v1/profile', [App\Http\Controllers\Api\UserController::class, 'profile']);
    Route::get('/v1/articles', [App\Http\Controllers\Api\ArticlesApiController::class, 'index']);
    Route::get('/v1/articles/{id}', [App\Http\Controllers\Api\ArticlesApiController::class, 'show']);
});




