<?php

use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\Auth\RegisteredUserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\CheckRoleAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::post('register', [RegisteredUserController::class, 'store']);
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:sanctum');

Route::get('user/{user}', [UserController::class, 'show']);
Route::middleware(['auth:sanctum', CheckRoleAdminMiddleware::class])->group(function () {
    Route::apiResource('user', UserController::class)->only('index', 'update', 'destroy');
});

Route::apiResource('category', CategoryController::class)->only('index', 'show', 'store');
