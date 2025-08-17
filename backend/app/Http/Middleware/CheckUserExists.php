<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check authenticated users
        if ($request->user()) {
            $user = $request->user();
            
            // Check if user still exists in database
            if (!$user->exists || !$user->id) {
                return response()->json([
                    'error' => 'User account no longer exists',
                    'message' => 'Your account has been deleted. Please contact support if this is an error.',
                    'deleted' => true
                ], 401);
            }
        }

        return $next($request);
    }
}