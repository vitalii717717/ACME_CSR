<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSuspensionStatus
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
            
            // Check if user is suspended
            if (strtolower($user->status) === 'suspended') {
                // Define routes that are allowed even when suspended
                $allowedRoutes = [
                    'auth/user',
                    'auth/logout',
                    'auth/notifications',
                    'auth/notification-preferences',
                    'auth/profile',
                    'dashboard/donations/summary',
                    'dashboard/recent-activity',
                    'campaigns' // Read-only campaign viewing
                ];
                
                $currentRoute = $request->path();
                
                // Check if current route is in allowed list or is a read operation
                $isAllowed = false;
                foreach ($allowedRoutes as $allowedRoute) {
                    if (str_starts_with($currentRoute, $allowedRoute)) {
                        $isAllowed = true;
                        break;
                    }
                }
                
                // Allow GET requests for viewing content (but not POST/PUT/PATCH/DELETE)
                if ($request->isMethod('GET') && (
                    str_starts_with($currentRoute, 'campaigns') || 
                    str_starts_with($currentRoute, 'dashboard')
                )) {
                    $isAllowed = true;
                }
                
                // Block if not allowed
                if (!$isAllowed) {
                    return response()->json([
                        'error' => 'Account suspended',
                        'message' => 'Your account is currently suspended. You cannot perform this action.',
                        'suspended' => true
                    ], 403);
                }
            }
        }

        return $next($request);
    }
}