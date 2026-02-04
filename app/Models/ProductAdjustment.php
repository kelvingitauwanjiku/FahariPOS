<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'old_stock',
        'new_stock',
        'quantity_change',
        'reason',
        'adjusted_by',
        'adjusted_at'
    ];

    protected $casts = [
        'adjusted_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }
}
