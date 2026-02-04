<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleReturnPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sale_return_id',
        'amount',
        'payment_method_id',
        'account_id',
        'type',
        'payment_date',
        'reference',
        'note',
        'metadata',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'metadata' => 'array',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    public function saleReturn(): BelongsTo
    {
        return $this->belongsTo(SaleReturn::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // -----------------------------
    // Events
    // -----------------------------

    protected static function booted(): void
    {
        static::created(function (self $payment) {
            $payment->saleReturn->calculateTotals();
        });

        static::updated(function (self $payment) {
            $payment->saleReturn->calculateTotals();
        });

        static::deleted(function (self $payment) {
            $payment->saleReturn->calculateTotals();
        });
    }

    // -----------------------------
    // Business Logic
    // -----------------------------

    public function isRefund(): bool
    {
        return $this->type === 'refund';
    }

    public function formattedAmount(): string
    {
        return number_format($this->amount, 2);
    }

    public function addMetadata(array $data): void
    {
        $this->metadata = array_merge($this->metadata ?? [], $data);
        $this->save();
    }
}
