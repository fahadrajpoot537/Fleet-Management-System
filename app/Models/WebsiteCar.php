<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WebsiteCar extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'make_model',
        'years',
        'color',
        'seating_capacity',
        'fuel_type',
        'weekly_price',
        'websites',
        'image',
        'gallery',
        'description',
        'features',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'years' => 'array',
        'websites' => 'array',
        'gallery' => 'array',
        'weekly_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active cars
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific website
     */
    public function scopeForWebsite($query, $website)
    {
        return $query->whereJsonContains('websites', $website);
    }

    /**
     * Check if car is listed on a specific website
     */
    public function isOnWebsite($website): bool
    {
        return in_array($website, $this->websites ?? []);
    }

    /**
     * Get years as comma-separated string
     */
    public function getYearsDisplayAttribute(): string
    {
        if (empty($this->years)) {
            return 'N/A';
        }
        return implode(', ', $this->years);
    }

    /**
     * Get websites as comma-separated string
     */
    public function getWebsitesDisplayAttribute(): string
    {
        if (empty($this->websites)) {
            return 'N/A';
        }
        return implode(', ', array_map('ucfirst', $this->websites));
    }
}
