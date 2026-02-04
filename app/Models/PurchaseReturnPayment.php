<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturnPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'purchase_return_id',
        'payment_method_id',
        'amount',
        'payment_date',
        'reference',
        'note',
        'created_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'datetime'
    ];

    public function return() {
        return $this->belongsTo(PurchaseReturn::class, 'purchase_return_id');
    }

    public function method() {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
