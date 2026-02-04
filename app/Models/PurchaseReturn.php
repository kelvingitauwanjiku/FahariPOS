<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'purchase_id',
        'supplier_id',
        'warehouse_id',
        'return_no',
        'return_date',
        'reason',
        'reason_type',
        'notes',
        'refund_method',
        'status',
        'total_return_amount',
        'total_refunded',
        'created_by',
        'approved_by'
    ];

    protected $casts = [
        'return_date' => 'datetime',
        'total_return_amount' => 'decimal:2',
        'total_refunded' => 'decimal:2'
    ];

    // ------------------------
    // RELATIONSHIPS
    // ------------------------
    public function purchase() {
        return $this->belongsTo(Purchase::class);
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse() {
        return $this->belongsTo(Warehouse::class);
    }

    public function items() {
        return $this->hasMany(PurchaseReturnItem::class);
    }

    public function payments() {
        return $this->hasMany(PurchaseReturnPayment::class);
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver() {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ------------------------
    // SCOPES
    // ------------------------
    public function scopeSearch($query, $term)
    {
        if (!$term) return $query;
        return $query->where('return_no', 'like', "%{$term}%")
                     ->orWhere('reason', 'like', "%{$term}%");
    }

    public function scopeStatus($query, $status)
    {
        if (!$status) return $query;
        return $query->where('status', $status);
    }

    public function scopeDateRange($query, $from, $to)
    {
        if ($from) $query->whereDate('return_date', '>=', $from);
        if ($to) $query->whereDate('return_date', '<=', $to);
        return $query;
    }

    // ------------------------
    // METHODS
    // ------------------------
    public function calculateTotals()
    {
        $total = $this->items->sum(fn($item) => $item->total);
        $this->total_return_amount = $total;
        $this->save();
    }

    public function canBeDeleted()
    {
        return !in_array($this->status, ['approved', 'refunded', 'closed']);
    }
}
