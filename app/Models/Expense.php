<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_category_id',
        'title',
        'description',
        'amount',
        'paid_amount',
        'due_amount',
        'status',
        'payment_method',
        'created_by',
        'updated_by',
        'notes',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // -----------------------------
    // Calculate due amount and status
    // -----------------------------
    public function calculateDue()
    {
        $this->due_amount = max($this->amount - $this->paid_amount, 0);

        if ($this->due_amount == 0) {
            $this->status = 'paid';
        } elseif ($this->paid_amount > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'pending';
        }

        $this->save();
    }

    // -----------------------------
    // KPIs / Helpers
    // -----------------------------
    public static function totalExpenses()
    {
        return self::sum('amount');
    }

    public static function totalPaid()
    {
        return self::sum('paid_amount');
    }

    public static function totalDue()
    {
        return self::sum('due_amount');
    }

    public static function countPending()
    {
        return self::where('status', 'pending')->count();
    }

    public static function countPartial()
    {
        return self::where('status', 'partial')->count();
    }

    public static function countPaid()
    {
        return self::where('status', 'paid')->count();
    }
}
