<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Ensure roles are loaded
        if (!$user->relationLoaded('roles')) {
            $user->load('roles');
        }

        // Convert roles array - handle comma-separated values
        $allowedRoles = [];
        foreach ($roles as $role) {
            // Split by comma if needed (Laravel passes comma-separated as single string)
            if (str_contains($role, ',')) {
                $roleParts = explode(',', $role);
                $allowedRoles = array_merge($allowedRoles, array_map('trim', $roleParts));
            } else {
                $allowedRoles[] = trim($role);
            }
        }

        // Remove duplicates
        $allowedRoles = array_unique($allowedRoles);

        // Check if user has any of the required roles
        if (!$user->hasAnyRole($allowedRoles)) {
            abort(403, 'Unauthorized access. You do not have the required role. Required: ' . implode(', ', $allowedRoles));
        }

        return $next($request);
    }
}
