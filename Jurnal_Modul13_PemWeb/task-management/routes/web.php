<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

// Routing login
Route::middleware('guest:web')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

});

// Routing yang dilindungi Sanctum
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');

    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])
        ->name('tasks.edit');

    Route::put('/tasks/{id}', [TaskController::class, 'update'])
        ->name('tasks.update');

    Route::delete('/tasks/{id}', [TaskController::class, 'delete'])
        ->name('tasks.delete');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});