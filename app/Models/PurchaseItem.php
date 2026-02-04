<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_id',
        'quantity',
        'unit_price',
        'discount',
        'tax',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Relationships
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calculate total for this item
    public function calculateTotal(): void
    {
        $subtotal = ($this->quantity * $this->unit_price) - ($this->discount ?? 0) + ($this->tax ?? 0);
        $this->total_price = max($subtotal, 0);
        $this->saveQuietly(); // avoid triggering saved events
    }

    // Accessors
    public function getFormattedTotalPriceAttribute(): string
    {
        return number_format($this->total_price, 2);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format($this->unit_price, 2);
    }

    public function getFormattedDiscountAttribute(): string
    {
        return number_format($this->discount ?? 0, 2);
    }

    public function getFormattedTaxAttribute(): string
    {
        return number_format($this->tax ?? 0, 2);
    }
}
