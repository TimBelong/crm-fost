<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Users\AuthRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(AuthRequest $request): JsonResponse
    {
        $credentials = [
            'username' => $request->getUsername(),
            'password' => $request->getPassword()
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('SSO Token')->accessToken;

            return response()->json(['token' => $token, 'user' => $user]);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }
}
