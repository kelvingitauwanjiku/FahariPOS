<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturnItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'purchase_return_id',
        'purchase_item_id',
        'product_id',
        'quantity',
        'unit_price',
        'tax_amount',
        'discount',
        'total',
        'reason'
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    public function return() {
        return $this->belongsTo(PurchaseReturn::class, 'purchase_return_id');
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function purchaseItem() {
        return $this->belongsTo(PurchaseItem::class, 'purchase_item_id');
    }

    // Auto-calculate total before saving
    protected static function booted()
    {
        static::saving(function ($item) {
            $item->total = ($item->quantity * $item->unit_price) + $item->tax_amount - $item->discount;
        });

        static::created(function ($item) {
            $item->deductStock(); // custom method to deduct from warehouse
        });

        static::deleted(function ($item) {
            $item->restoreStock(); // rollback stock on deletion
        });
    }

    public function deductStock()
    {
        // Implement stock deduction logic (warehouse product table)
    }

    public function restoreStock()
    {
        // Implement stock rollback logic
    }
}
