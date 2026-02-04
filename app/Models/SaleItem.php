<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleItem extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * Note: Renamed 'charged_price' from 'unit_price' in the DB context,
     * but ensuring consistency with controller input.
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'cost_price',
        'selling_price',
        'unit_price',
        'tax_amount',
        'discount',
        'discount_type',
        'total',           // Final line total after discount and tax
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'charged_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'metadata' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     * These allow using $item->discount_amount, $item->sub_total_before_discount, etc.
     * @var array
     */
    protected $appends = [
        'discount_amount',
        'sub_total_before_discount',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // -----------------------------
    // Accessors (For easy display in Blade views/Receipts)
    // -----------------------------

    /**
     * Calculates the sub-total based on charged price and quantity.
     * @return float
     */
    public function getSubTotalBeforeDiscountAttribute(): float
    {
        return $this->charged_price * $this->quantity;
    }

    /**
     * Calculates the actual monetary discount applied.
     * @return float
     */
    public function getDiscountAmountAttribute(): float
    {
        // Safety check
        if (!$this->discount || $this->discount <= 0) {
            return 0.00;
        }

        $linePrice = $this->getSubTotalBeforeDiscountAttribute();

        if ($this->discount_type === 'percent') {
            // Discount amount = Line Price * (Discount Percentage / 100)
            return round($linePrice * ($this->discount / 100), 2);
        }

        // Fixed amount discount (discount value is the amount)
        return round($this->discount, 2);
    }

    // -----------------------------
    // Model Events
    // -----------------------------

    protected static function booted(): void
    {
        // 1. Calculate the line item total before saving
        static::saving(function (self $item) {
            $item->calculateLineTotal();
        });

        // 2. After creation: deduct stock and update parent invoice totals
        static::created(function (self $item) {
            // Only deduct stock if the sale status warrants it (e.g., 'completed')
            if ($item->sale?->status === 'completed') {
                $item->deductStock();
            }
            $item->sale->calculateTotals();
        });

        // 3. After deletion (e.g., when updating or deleting a sale)
        static::deleted(function (self $item) {
            // Restore stock only if the original sale was completed
            if ($item->sale && $item->sale->status === 'completed') {
                $item->restoreStock();
            }
            $item->sale->calculateTotals();
        });

        // 4. After update: re-sync stock and update totals
        static::updated(function (self $item) {
            // Stock adjustment logic should be implemented here or in a dedicated observer
            // For simplicity, we only trigger totals recalculation here.
            $item->sale->calculateTotals();
        });
    }

    // -----------------------------
    // Business Logic / Mutators
    // -----------------------------

    /**
     * Calculates and sets the final line item total (stored in the 'total' column).
     */
    protected function calculateLineTotal(): void
    {
        // 1. Get initial subtotal (Charged Price * Quantity)
        $subtotal = $this->getSubTotalBeforeDiscountAttribute();

        // 2. Get the actual discount amount
        $discountAmount = $this->getDiscountAmountAttribute();

        // 3. Calculate total: (Subtotal - Discount Amount) + Tax Amount
        $finalTotal = ($subtotal - $discountAmount) + $this->tax_amount;

        // Set the column value
        $this->total = round($finalTotal, 2);
    }

    /**
     * Reduces the inventory stock based on the quantity sold.
     * Note: Requires the Product model to have a decrementStock method.
     */
    public function deductStock(): void
    {
        if ($this->product) {
            // Assumes Product::decrementStock exists
            $this->product->decrementStock($this->quantity, $this->sale->warehouse_id);
        }
    }

    /**
     * Restores the inventory stock based on the quantity.
     * Note: Requires the Product model to have an incrementStock method.
     */
    public function restoreStock(): void
    {
        if ($this->product) {
            // Assumes Product::incrementStock exists
            $this->product->incrementStock($this->quantity, $this->sale->warehouse_id);
        }
    }

    public function getChargedPriceAttribute()
    {
        return $this->unit_price;
    }

    public function setChargedPriceAttribute($value)
    {
        $this->attributes['unit_price'] = $value;
    }
}
