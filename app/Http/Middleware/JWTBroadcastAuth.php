<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;

class JWTBroadcastAuth
{
    public function handle($request, Closure $next)
    {
        try {
            if ($token = $request->bearerToken()) {
                $user = JWTAuth::setToken($token)->authenticate();
                if ($user) {
                    auth()->login($user);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
