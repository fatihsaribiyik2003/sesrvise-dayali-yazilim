<?php
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V2\AuthController as V2AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'service' => 'user']));
Route::get('/documentation', fn () => response()->file(base_path('openapi.json')));
Route::prefix('internal')->withoutMiddleware('throttle:api')
    ->middleware([\App\Http\Middleware\InternalService::class, 'auth:api'])
    ->group(fn () => Route::get('/validate', [UserController::class, 'validateToken']));
foreach (['v1' => AuthController::class, 'v2' => V2AuthController::class] as $version => $controller) {
    Route::prefix($version)->group(function () use ($controller) {
        Route::post('/auth/register', [$controller, 'register'])->middleware('throttle:10,1');
        Route::post('/auth/login', [$controller, 'login'])->middleware('throttle:10,1');
        Route::post('/auth/refresh', [$controller, 'refresh']);
        Route::middleware('auth:api')->group(function () use ($controller) {
            Route::post('/auth/logout', [$controller, 'logout']);
            Route::get('/auth/me', [$controller, 'me']);
            Route::get('/users', [UserController::class, 'index'])->middleware('role:admin|superAdmin,api');
            Route::post('/users', [UserController::class, 'store'])->middleware('role:admin|superAdmin,api');
            Route::delete('/users/{id}', [UserController::class, 'destroy'])->whereNumber('id')->middleware('role:admin|superAdmin,api');
            Route::get('/users/{id}', [UserController::class, 'show'])->whereNumber('id');
            Route::patch('/users/{id}', [UserController::class, 'update'])->whereNumber('id');
            Route::put('/users/{id}/role', [UserController::class, 'updateRole'])->whereNumber('id')->middleware('role:admin|superAdmin,api');
        });
    });
}

Route::get('/ready', \App\Http\Controllers\ReadinessController::class)->withoutMiddleware('throttle:api');
