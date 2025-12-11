<?php

use App\Models\SecureRoute;
use Carbon\Carbon;

if (!function_exists('secure_route')) {
    /**
     * Generate secure route URL (helper function)
     * Returns a secure 80+ character URL for the given route
     */
    function secure_route(string $routeName, array $params = []): string
    {
        return SecureRoute::getSecureUrl($routeName, $params);
    }
}

if (!function_exists('secure_route_with_expiry')) {
    /**
     * Generate secure route URL with expiration
     * Returns a secure 80+ character URL that expires after specified hours
     */
    function secure_route_with_expiry(string $routeName, array $params = [], int $hours = 24): string
    {
        return SecureRoute::getSecureUrl($routeName, $params, now()->addHours($hours));
    }
}

if (!function_exists('get_current_route_name')) {
    /**
     * Get the current route name, resolving secure routes if needed
     */
    function get_current_route_name(): ?string
    {
        // Check if we're on a secure route first
        if (request()->is('secure/*')) {
            $token = request()->route('token');
            if ($token && strlen($token) >= 50) {
                $secureRoute = SecureRoute::where('secure_token', $token)
                    ->where('is_active', true)
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->first();
                
                if ($secureRoute) {
                    return $secureRoute->route_name;
                }
            }
        }
        
        // For normal routes
        $route = request()->route();
        return $route ? $route->getName() : null;
    }
}

if (!function_exists('is_route_active')) {
    /**
     * Check if a route pattern matches the current route (handles secure routes)
     */
    function is_route_active(string|array $patterns): bool
    {
        $currentRoute = get_current_route_name();
        
        if (!$currentRoute) {
            return false;
        }
        
        $patterns = is_array($patterns) ? $patterns : [$patterns];
        
        foreach ($patterns as $pattern) {
            // Support wildcard patterns like 'admin.cars.*'
            if (str_ends_with($pattern, '.*')) {
                $prefix = str_replace('.*', '', $pattern);
                if (str_starts_with($currentRoute, $prefix . '.')) {
                    return true;
                }
            }
            
            // Exact match
            if ($currentRoute === $pattern) {
                return true;
            }
        }
        
        return false;
    }
}

