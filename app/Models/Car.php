<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'make_model',
        'registration_number',
        'vin',
        'chassis_number',
        'manufacturing_year',
        'plate',
        'mot',
        'phv',
        'road_tax',
        'fuel_type',
        'seating_capacity',
        'status',
        'status_reason',
        'websites',
        'notes',
        'image',
        'video',
        'color',
        'rent_price',
        'rent_to_buy_price',
        'charge_type',
    ];

    protected $casts = [
        'manufacturing_year' => 'integer',
        'seating_capacity' => 'integer',
        'mot' => 'date',
        'phv' => 'date',
        'road_tax' => 'date',
        'websites' => 'array',
        'rent_price' => 'decimal:2',
        'rent_to_buy_price' => 'decimal:2',
    ];

    /**
     * Get all images for the car.
     */
    public function images()
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary/first image for the car.
     */
    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->orderBy('sort_order')->oldest();
    }

    /**
     * Get all bookings for the car.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the current active booking for the car.
     */
    public function activeBooking()
    {
        return $this->hasOne(Booking::class)->where('status', 'active')->latest();
    }

    /**
     * Get all expenses for the car.
     */
    public function expenses()
    {
        return $this->hasMany(CarExpense::class)->orderBy('expense_date', 'desc');
    }

    /**
     * Get total repair expenses for the car.
     */
    public function getTotalRepairExpenses(): float
    {
        return $this->expenses()->where('expense_type', 'repair')->sum('amount');
    }

    /**
     * Get total tax expenses for the car.
     */
    public function getTotalTaxExpenses(): float
    {
        return $this->expenses()->where('expense_type', 'tax')->sum('amount');
    }

    /**
     * Get total expenses for the car.
     */
    public function getTotalExpenses(): float
    {
        return $this->expenses()->sum('amount');
    }

    /**
     * Get total revenue from payments for this car.
     */
    public function getTotalRevenue(): float
    {
        // Get all booking IDs for this car
        $bookingIds = $this->bookings()->pluck('id');
        
        if ($bookingIds->isEmpty()) {
            return 0;
        }
        
        // Get all paid payments for bookings of this car
        return \App\Models\DriverPayment::whereIn('booking_id', $bookingIds)
            ->where('status', 'paid')
            ->sum('total_amount');
    }

    /**
     * Calculate profit/loss for the car.
     */
    public function getProfitLoss(): float
    {
        return $this->getTotalRevenue() - $this->getTotalExpenses();
    }
}
