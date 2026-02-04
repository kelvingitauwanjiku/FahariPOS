<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sale_id',
        'customer_id',
        'warehouse_id',
        'user_id',
        'invoice_no',
        'return_date',
        'status',
        'total_amount',
        'total_tax',
        'total_discount',
        'total_refund',
        'due_amount',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'return_date' => 'datetime',
        'metadata' => 'array',
        'total_amount' => 'decimal:2',
        'total_tax' => 'decimal:2',
        'total_discount' => 'decimal:2',
        'total_refund' => 'decimal:2',
        'due_amount' => 'decimal:2',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleReturnItem::class, 'sale_return_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SaleReturnPayment::class, 'sale_return_id');
    }

    // -----------------------------
    // Helpers / Business Logic
    // -----------------------------

    public function calculateTotals(): void
    {
        $this->loadMissing('items', 'payments');

        $subtotal = $this->items->sum(fn($item) => $item->quantity * $item->unit_price);
        $totalTax = $this->items->sum('tax_amount');
        $totalDiscount = $this->items->sum('discount');
        $totalRefund = $this->payments->sum('amount');

        $finalTotal = $subtotal + $totalTax - $totalDiscount;
        $due = max(0, $finalTotal - $totalRefund);

        $this->update([
            'total_amount' => $finalTotal,
            'total_tax' => $totalTax,
            'total_discount' => $totalDiscount,
            'total_refund' => $totalRefund,
            'due_amount' => $due,
            'status' => $due < 0.01 ? 'processed' : 'pending'
        ]);
    }

    public function isProcessed(): bool
    {
        return $this->status === 'processed';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
