<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function token(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            return response()->json([
                'message' => '認証に失敗しました。',
            ], 401);
        }

        $user = Auth::user();

        $token = $user->createToken('api-token')
            ->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }
}
