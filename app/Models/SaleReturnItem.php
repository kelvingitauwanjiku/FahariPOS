<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleReturnItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sale_return_id',
        'sale_item_id',
        'product_id',
        'quantity',
        'unit_price',
        'tax_amount',
        'discount',
        'discount_type',
        'total',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'metadata' => 'array',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    public function saleReturn(): BelongsTo
    {
        return $this->belongsTo(SaleReturn::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    // -----------------------------
    // Accessors
    // -----------------------------

    public function getSubTotalBeforeDiscountAttribute(): float
    {
        return $this->unit_price * $this->quantity;
    }

    public function getDiscountAmountAttribute(): float
    {
        if (!$this->discount || $this->discount <= 0) return 0;

        if ($this->discount_type === 'percent') {
            return round($this->getSubTotalBeforeDiscountAttribute() * ($this->discount / 100), 2);
        }

        return round($this->discount, 2);
    }

    // -----------------------------
    // Events
    // -----------------------------

    protected static function booted(): void
    {
        static::saving(function (self $item) {
            $item->calculateLineTotal();
        });

        static::created(function (self $item) {
            $item->updateStock('increase');
            $item->saleReturn->calculateTotals();
        });

        static::updated(function (self $item) {
            $item->saleReturn->calculateTotals();
        });

        static::deleted(function (self $item) {
            $item->updateStock('decrease');
            $item->saleReturn->calculateTotals();
        });
    }

    // -----------------------------
    // Business Logic
    // -----------------------------

    protected function calculateLineTotal(): void
    {
        $subtotal = $this->getSubTotalBeforeDiscountAttribute();
        $discountAmount = $this->getDiscountAmountAttribute();
        $finalTotal = ($subtotal - $discountAmount) + $this->tax_amount;

        $this->total = round($finalTotal, 2);
    }

    protected function updateStock(string $action): void
    {
        if (!$this->product) return;

        if ($action === 'increase') {
            $this->product->incrementStock($this->quantity, $this->saleReturn->warehouse_id);
        } elseif ($action === 'decrease') {
            $this->product->decrementStock($this->quantity, $this->saleReturn->warehouse_id);
        }
    }
}
