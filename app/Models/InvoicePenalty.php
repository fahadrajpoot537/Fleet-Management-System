<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoicePenalty extends Model
{
    protected $fillable = [
        'invoice_id',
        'penalty_type',
        'amount',
        'reason',
        'is_waived',
        'waived_at',
        'right_off_amount',
        'right_off_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'right_off_amount' => 'decimal:2',
        'is_waived' => 'boolean',
        'waived_at' => 'datetime',
    ];

    /**
     * Get the invoice for this penalty.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(DriverInvoice::class, 'invoice_id');
    }

    /**
     * Get effective amount (0 if waived, otherwise amount - right_off)
     */
    public function getEffectiveAmountAttribute(): float
    {
        if ($this->is_waived) {
            return 0;
        }
        return max(0, (float)$this->amount - (float)($this->right_off_amount ?? 0));
    }

    /**
     * Toggle waive status
     */
    public function toggleWaive(): void
    {
        $this->is_waived = !$this->is_waived;
        $this->waived_at = $this->is_waived ? now() : null;
        $this->save();

        // Recalculate invoice total
        if ($this->invoice) {
            $this->invoice->recalculateTotal();
        }
    }

    /**
     * Scope for active (non-waived) penalties
     */
    public function scopeActive($query)
    {
        return $query->where('is_waived', false);
    }

    /**
     * Scope for waived penalties
     */
    public function scopeWaived($query)
    {
        return $query->where('is_waived', true);
    }
}
