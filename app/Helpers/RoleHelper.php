<?php

if (!function_exists('hasRole')) {
    /**
     * Check if authenticated user has a specific role.
     */
    function hasRole(string $roleSlug): bool
    {
        return auth()->check() && auth()->user()->hasRole($roleSlug);
    }
}

if (!function_exists('hasAnyRole')) {
    /**
     * Check if authenticated user has any of the given roles.
     */
    function hasAnyRole(array $roleSlugs): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole($roleSlugs);
    }
}

if (!function_exists('hasPermission')) {
    /**
     * Check if authenticated user has a specific permission.
     */
    function hasPermission(string $permissionSlug): bool
    {
        return auth()->check() && auth()->user()->hasPermission($permissionSlug);
    }
}

if (!function_exists('hasAnyPermission')) {
    /**
     * Check if authenticated user has any of the given permissions.
     */
    function hasAnyPermission(array $permissionSlugs): bool
    {
        return auth()->check() && auth()->user()->hasAnyPermission($permissionSlugs);
    }
}

