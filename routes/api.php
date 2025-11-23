<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(
    function () {
        Route::get('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile'] );

        #projects
        Route::prefix('projects')->group(function(){
            Route::post('/', [ProjectController::class, 'create'] );
            Route::put('/{id}', [ProjectController::class, 'edit'] );
            Route::delete('/{id}', [ProjectController::class, 'delete'] );
            Route::put('add-users/{id}', [ProjectController::class, 'addUsers'] );
        });

    }
);
