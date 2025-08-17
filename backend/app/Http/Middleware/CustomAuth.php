<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\User;

class CustomAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'error' => 'Token required',
                'message' => 'Authentication token is required',
            ], 401);
        }

        // Find the token in the database
        $accessToken = PersonalAccessToken::findToken($token);
        
        if (!$accessToken) {
            return response()->json([
                'error' => 'Invalid token',
                'message' => 'Authentication token is invalid',
            ], 401);
        }

        // Check if the user still exists
        $user = User::find($accessToken->tokenable_id);
        
        if (!$user) {
            // User was deleted but token still exists (edge case)
            $accessToken->delete(); // Clean up the orphaned token
            
            return response()->json([
                'error' => 'User account deleted',
                'message' => 'Your account has been deleted',
                'deleted' => true
            ], 401);
        }

        // Set the user for the request
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        return $next($request);
    }
}