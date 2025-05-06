<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use App\Helpers\ResponseHelper;

class AuthHelper
{
    /**
     * Get the authenticated user or return a 401 response.
     *
     * @return \Illuminate\Contracts\Auth\Authenticatable|null|\Illuminate\Http\JsonResponse
     */
    public static function requireAuth()
    {
        if (!Auth::parser()->setRequest(app('request'))->hasToken()) {
            abort(response()->json([
                'statusCode' => 401,
                'message' => 'Token not provided',
                'data' => null,
            ], 401));
        }

        $user = Auth::user();
        if (!$user) {
            abort(response()->json([
                'statusCode' => 401,
                'message' => 'Unauthorized',
                'data' => null,
            ], 401));
        }
        return $user;
    }

    public static function getAuthUserId()
    {
        return auth()->user()->id;
    }
}
