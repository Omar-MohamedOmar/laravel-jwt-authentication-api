<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (\Exception $ex) {
            if ($ex instanceof TokenInvalidException) {
                return response()->json([
                    'message' => 'Token is invalid'
                ], 401);
            } elseif ($ex instanceof TokenExpiredException) {
                return response()->json([
                    'message' => 'Token is Expired'
                ], 401);
            } else {
                return response()->json([
                    'message' => 'Authorized Token not found'
                ], 401);
            }
        }
        return $next($request);
    }
}
