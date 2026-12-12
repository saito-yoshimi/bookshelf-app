<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookController;
use Illuminate\Support\Facades\Route;

Route::post(
    'v1/token',
    [AuthController::class, 'token']
);

Route::prefix('v1')->group(function () {

    // 公開API
    Route::get('books', [BookController::class, 'index']);
    Route::get('books/{book}', [BookController::class, 'show']);

    // anctum APIトークン認証
    Route::middleware('auth:sanctum')->group(function () {

        // 認証必須
        Route::post('books', [BookController::class, 'store']);

        // 認証 + 認可
        Route::put('books/{book}', [BookController::class, 'update']);
        Route::patch('books/{book}', [BookController::class, 'update']);
        Route::delete('books/{book}', [BookController::class, 'destroy']);
    });
});
