<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarExpense extends Model
{
    protected $fillable = [
        'car_id',
        'expense_type',
        'amount',
        'expense_date',
        'description',
        'notes',
        'month_year',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the car for this expense.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
