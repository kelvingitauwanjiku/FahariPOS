<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'date',
        'payment_method_id',
        'amount',
        'reference',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // -------------------
    // Relationships
    // -------------------

    public function purchase()
    {
        return $this->belongsTo(Purchase::class)->withTrashed();
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // -------------------
    // Accessors
    // -------------------

    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->paymentMethod?->name . ' - ' . $this->formatted_amount;
    }

    // -------------------
    // Advanced Methods
    // -------------------

    /**
     * Apply a payment and update purchase totals
     */
    public function applyPayment(): void
    {
        $this->save();
        $this->purchase?->refresh()->calculateTotals();
    }

    /**
     * Reverse a payment
     */
    public function reversePayment(): void
    {
        $this->delete();
        $this->purchase?->refresh()->calculateTotals();
    }

    /**
     * Check if payment is fully applied
     */
    public function isFullyApplied(): bool
    {
        return $this->purchase?->paid_amount >= $this->purchase?->total_amount;
    }

    // -------------------
    // Booted Events
    // -------------------

    protected static function booted()
    {
        // Auto-update Purchase totals when payments change
        static::saved(function (PurchasePayment $payment) {
            if ($payment->purchase) {
                $payment->purchase->refresh()->calculateTotals();
            }
        });

        static::deleted(function (PurchasePayment $payment) {
            if ($payment->purchase) {
                $payment->purchase->refresh()->calculateTotals();
            }
        });
    }
}
