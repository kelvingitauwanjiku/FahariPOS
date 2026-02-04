<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'warehouse_id',
        'invoice_no',
        'purchase_date',
        'status',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_method',
        'notes',
        'reference_no',
        'attachment',
        'created_by',
        'updated_by',
        'tax_amount',
        'discount_amount',
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function payments()
    {
        return $this->hasMany(PurchasePayment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Accessors for formatted amounts
    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total_amount, 2);
    }

    public function getFormattedPaidAttribute(): string
    {
        return number_format($this->paid_amount, 2);
    }

    public function getFormattedDueAttribute(): string
    {
        return number_format($this->due_amount, 2);
    }

    // Auto-calculate totals
    public function calculateTotals(bool $save = true): void
    {
        $items = $this->items()->get();

        $taxTotal = $items->sum('tax');
        $discountTotal = $items->sum('discount');
        $itemsTotal = $items->sum('total_price');

        $this->tax_amount = $taxTotal;
        $this->discount_amount = $discountTotal;
        $this->total_amount = $itemsTotal + $taxTotal - $discountTotal;

        // Auto-update paid amount from payments
        $this->paid_amount = $this->payments()->sum('amount');
        $this->due_amount = max($this->total_amount - $this->paid_amount, 0);

        // Update status
        $this->status = match (true) {
            $this->due_amount <= 0 && $this->total_amount > 0 => 'completed',
            $this->paid_amount > 0 => 'partial',
            default => 'pending',
        };

        if ($save) {
            $this->saveQuietly(); // Avoid infinite loops
        }
    }

    // Scopes for filtering
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Dashboard helpers
    public static function totalPurchases(): float
    {
        return (float) self::sum('total_amount');
    }

    public static function totalPaid(): float
    {
        return (float) self::sum('paid_amount');
    }

    public static function totalDue(): float
    {
        return (float) self::sum('due_amount');
    }

    public static function countByStatus(string $status): int
    {
        return self::where('status', $status)->count();
    }

    public static function countPaid()
    {
        return self::where('status', 'completed')->count();
    }
    public static function countCompleted()
    {
        return self::where('status', 'completed')->count();
    }


    public static function countPartial()
    {
        return self::where('status', 'partial')->count();
    }

    public static function countPending()
    {
        return self::where('status', 'pending')->count();
    }

    // Event-based recalculation
    protected static function booted()
    {
        // Recalculate totals when items or payments are updated
        static::saved(function (Purchase $purchase) {
            $purchase->calculateTotals(false);
        });
    }

      public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
