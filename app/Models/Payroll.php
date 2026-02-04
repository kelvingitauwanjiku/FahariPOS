<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payrolls';

    protected $fillable = [
        'staff_id',
        'start_date',
        'end_date',
        'basic_salary',
        'allowances',
        'bonuses',
        'deductions',
        'taxes',
        'net_salary',
        'status',
        'payment_date',
        'created_by',
        'updated_by',
    ];

    /**
     * Payroll belongs to a Staff
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Created by User
     */
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Updated by User
     */
    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope for paid payrolls
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope for unpaid payrolls
     */
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Calculate net salary automatically
     */
    public function calculateNetSalary(): float
    {
        return ($this->basic_salary + $this->allowances + $this->bonuses) - ($this->deductions + $this->taxes);
    }

    /**
     * Update net salary dynamically
     */
    public function updateNetSalary()
    {
        $this->net_salary = $this->calculateNetSalary();
        $this->save();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
