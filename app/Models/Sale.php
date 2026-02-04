<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_no',
        'customer_id',
        'warehouse_id',
        'user_id',
        'status_updated_by',     // New Field
        'sale_date',
        'status',
        'payment_status',        // New Field
        'channel',
        'total_amount',
        'paid_amount',
        'due_amount',
        'discount',
        'discount_type',         // New Field
        'tax',
        'total_cost',            // New Field
        'total_items',           // New Field
        'metadata',
        'delivery_info',
        'is_synced',
        'reference',
        'notes',
        'device_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_date' => 'datetime',
        'metadata' => 'array',
        'delivery_info' => 'array',
        'is_synced' => 'boolean',
        // Financial fields cast for clean float/decimal handling
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_cost' => 'decimal:2', // New Cast
        'total_items' => 'integer',  // New Cast
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    /**
     * Get the customer associated with the sale.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the warehouse from which the sale was made.
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the staff user who created the sale.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the staff user who last updated the sale status (e.g., completed or cancelled).
     */
    public function statusUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_updated_by');
    }

    /**
     * Get the line items for the sale.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'sale_id');
    }

    /**
     * Get the payments applied to the sale.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class, 'sale_id');
    }

    // -----------------------------
    // Accessors & Mutators
    // -----------------------------

    /**
     * Check if the sale is fully paid.
     *
     * @return bool
     */
    public function getIsFullyPaidAttribute(): bool
    {
        // Use a small epsilon to account for potential floating point math issues.
        return abs($this->due_amount) < 0.01;
    }


    // -----------------------------
    // Business Logic / Helpers
    // -----------------------------

    /**
     * Recalculate total, tax, discount, total cost, and due amount based on sale items and payments.
     *
     * @return void
     */
    public function calculateTotals(): void
    {
        // Ensure the items relationship is loaded before calculation
        $this->loadMissing('items');

        // Total Revenue: Charged Price * Quantity (before tax/discount)
        $subtotal = $this->items->sum(fn(SaleItem $item) => $item->quantity * $item->charged_price);

        // Total Cost: Cost Price * Quantity (for margin calculation)
        $totalCost = $this->items->sum(fn(SaleItem $item) => $item->quantity * $item->cost_price);

        // Sum up line-item financial details
        $totalTax = $this->items->sum('tax_amount');
        $totalDiscount = $this->items->sum('discount');
        $totalItems = $this->items->sum('quantity');

        // Calculate final total amount
        $finalTotal = $subtotal + $totalTax - $totalDiscount;

        // Calculate paid amount from related payments
        $totalPaid = $this->payments()->sum('amount');

        // Update model attributes
        $this->total_amount = $finalTotal;
        $this->total_cost = $totalCost;
        $this->tax = $totalTax;
        $this->discount = $totalDiscount;
        $this->total_items = $totalItems;
        $this->paid_amount = $totalPaid;
        $this->due_amount = max(0, $finalTotal - $totalPaid); // Due amount cannot be negative

        // Update payment status based on due amount
        if ($this->due_amount < 0.01) {
             $this->payment_status = 'paid';
        } elseif ($this->paid_amount > 0) {
             $this->payment_status = 'partial';
        } else {
             $this->payment_status = 'pending';
        }

        $this->save();
    }

    /**
     * Check if sale can be deleted (usually restricted to draft or cancelled status).
     *
     * @return bool
     */
    public function canBeDeleted(): bool
    {
        return in_array($this->status, ['draft', 'cancelled']);
    }

    /**
     * Check if sale is fully paid. Alias for is_fully_paid attribute.
     *
     * @return bool
     */
    public function isPaid(): bool
    {
        return $this->is_fully_paid;
    }

    /**
     * Get formatted invoice number.
     *
     * @return string
     */
    public function getInvoiceNumber(): string
    {
        return $this->invoice_no;
    }

}
