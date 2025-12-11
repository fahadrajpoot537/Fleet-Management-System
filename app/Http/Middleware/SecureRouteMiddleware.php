<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SecureRoute;

class SecureRouteMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token');
        
        if ($token) {
            $secureRoute = SecureRoute::resolveSecureToken($token);
            
            if (!$secureRoute) {
                abort(404, 'Secure route not found or expired');
            }

            // Redirect to actual route
            return redirect()->route($secureRoute->route_name, $secureRoute->route_params ?? []);
        }

        return $next($request);
    }
}
