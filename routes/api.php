<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\Creator\MediaController as CreatorMediaController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE (tanpa token)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Katalog media: siapa saja boleh melihat
// ->parameters(): nama parameter tetap {media} (bukan {medium}) agar route model binding cocok
Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTE (wajib token: middleware auth:api) -> tanpa token = 401
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {
    // Akun
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Pengguna dan koleksi pribadi (role user maupun creator)
    Route::apiResource('users', UserController::class)->only(['index', 'show']);
    Route::get('/users/{user}/collection', [CollectionController::class, 'index']);
    Route::post('/users/{user}/collection', [CollectionController::class, 'store']);
    Route::patch('/users/{user}/collection/{media}', [CollectionController::class, 'update']);
    Route::delete('/users/{user}/collection/{media}', [CollectionController::class, 'destroy']);

    /*
    |----------------------------------------------------------------------
    | CREATOR STUDIO (auth:api + role:creator) -> role user = 403
    |----------------------------------------------------------------------
    */
    Route::prefix('creator')->middleware('role:creator')->group(function () {
        Route::apiResource('media', CreatorMediaController::class)
            ->parameters(['media' => 'media'])
            ->names('creator.media');
    });
});
