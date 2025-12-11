<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SecureRoute extends Model
{
    protected $fillable = [
        'secure_token',
        'route_name',
        'route_params',
        'method',
        'is_active',
        'expires_at',
        'access_count',
        'last_accessed_at',
    ];

    protected $casts = [
        'route_params' => 'array',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'last_accessed_at' => 'datetime',
    ];

    /**
     * Generate a secure token (minimum 50 characters)
     */
    public static function generateSecureToken(): string
    {
        // Generate a 64-character secure token
        return bin2hex(random_bytes(32)) . Str::random(16);
    }

    /**
     * Get or create a secure route
     */
    public static function getSecureUrl(string $routeName, array $params = [], ?Carbon $expiresAt = null): string
    {
        // Sort params for consistent comparison
        ksort($params);
        $paramsJson = json_encode($params);
        
        // Check if secure route already exists
        $secureRoute = self::where('route_name', $routeName)
            ->where('route_params', $paramsJson)
            ->where('is_active', true)
            ->where(function($query) use ($expiresAt) {
                if ($expiresAt) {
                    $query->where(function($q) use ($expiresAt) {
                        $q->where('expires_at', '>', now())
                          ->orWhereNull('expires_at');
                    });
                } else {
                    $query->whereNull('expires_at');
                }
            })
            ->first();

        if (!$secureRoute) {
            $secureRoute = self::create([
                'secure_token' => self::generateSecureToken(),
                'route_name' => $routeName,
                'route_params' => $params,
                'method' => 'GET',
                'is_active' => true,
                'expires_at' => $expiresAt,
            ]);
        }

        return url('/secure/' . $secureRoute->secure_token);
    }

    /**
     * Resolve secure token to route
     */
    public static function resolveSecureToken(string $token): ?self
    {
        $secureRoute = self::where('secure_token', $token)
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->first();

        if ($secureRoute) {
            $secureRoute->increment('access_count');
            $secureRoute->update(['last_accessed_at' => now()]);
        }

        return $secureRoute;
    }
}
