<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'company_name',
        'email',
        'phone',
        'alternate_phone',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'status',
        'notes',

        // NEW CREDIT SYSTEM FIELDS
        'credit_limit',
        'current_balance',
        'credit_remaining',

        'created_by',
        'updated_by',
    ];

    /**
     * Full Name Accessor:
     * If first/last name exists → use full name.
     * If not → fallback to company name.
     */
    public function getFullNameAttribute()
    {
        if ($this->first_name || $this->last_name) {
            return trim("{$this->first_name} {$this->last_name}");
        }

        if ($this->company_name) {
            return $this->company_name;
        }

        return 'No Name';
    }

    /**
     * Automatically calculate remaining credit.
     */
    public function updateCreditRemaining()
    {
        // If current_balance is positive → customer owes (debt)
        // If negative → customer has overpaid (excess cash)

        $debt = $this->current_balance > 0 ? $this->current_balance : 0;

        $this->credit_remaining = max($this->credit_limit - $debt, 0);

        $this->save();
    }

    /** Creator relationship */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Updater relationship */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function saleReturns()
    {
        return $this->hasMany(\App\Models\SaleReturn::class);
    }
}
