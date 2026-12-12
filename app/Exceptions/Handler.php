<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // モデル未検出
        $this->renderable(function (
            ModelNotFoundException $e,
            $request
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => '指定された書籍は存在しません。',
                ], 404);
            }
        });

        // 認可エラー
        $this->renderable(function (
            AuthorizationException $e,
            $request
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'この書籍を操作する権限がありません。',
                ], 403);
            }
        });
    }
}
