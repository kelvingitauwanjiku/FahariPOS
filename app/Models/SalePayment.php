<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class SalePayment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_id',
        'amount',
        'payment_method_id',
        'account_id',       // New Field
        'type',             // New Field
        'payment_date',
        'reference',
        'note',
        'metadata',
        'created_by',
        'updated_by',       // New Field
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'metadata' => 'array',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    /**
     * Get the Sale the payment belongs to.
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the Payment Method used.
     */
    public function paymentMethod(): BelongsTo
    {
        // Assuming PaymentMethod model exists
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the financial account the money was deposited into.
     */
    // public function account(): BelongsTo
    // {
    //     // Assuming Account model exists (e.g., Bank, Cash, M-Pesa)
    //     return $this->belongsTo(Account::class);
    // }

    /**
     * Get the staff user who recorded the payment.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the staff user who last updated the payment.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    // -----------------------------
    // Model Events
    // -----------------------------

    /**
     * The "booted" method of the model.
     *
     * Hooks into model lifecycle events to update the parent Sale totals.
     */
    protected static function booted(): void
    {
        // Update parent sale totals after creation
        static::created(function (self $payment) {
            $payment->sale->calculateTotals();
        });

        // Update parent sale totals after modification
        static::updated(function (self $payment) {
            $payment->sale->calculateTotals();
        });

        // Update parent sale totals after deletion/reversal
        static::deleted(function (self $payment) {
            $payment->sale->calculateTotals();
        });
    }

    // -----------------------------
    // Business Logic / Helpers
    // -----------------------------

    /**
     * Check if the payment transaction is a refund.
     */
    public function isRefund(): bool
    {
        return $this->type === 'refund';
    }

    /**
     * Format amount for display.
     */
    public function formattedAmount(): string
    {
        return number_format($this->amount, 2);
    }

    /**
     * Record metadata like POS terminal or online gateway info.
     */
    public function addMetadata(array $data): void
    {
        $existing = $this->metadata ?? [];
        $this->metadata = array_merge($existing, $data);
        $this->save();
    }
}
