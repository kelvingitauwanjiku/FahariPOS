<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockCount extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'system_stock',
        'physical_stock',
        'notes',
        'counted_by',
        'counted_at',
    ];

    protected $casts = [
        'counted_at' => 'datetime',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'counted_by');
    }

    // Accessor for difference
    public function getDifferenceAttribute()
    {
        return $this->physical_stock - $this->system_stock;
    }
}
