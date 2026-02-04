<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'staff_id',
        'date',
        'clock_in_time',
        'clock_out_time',
        'status', // present, absent, late, etc.
        'notes',
        'created_by',
        'updated_by',
    ];

    // CASTS
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Attendance belongs to a Staff
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * User who created this attendance record
     */
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who last updated this attendance record
     */
    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope for today's attendance
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }

    /**
     * Check if attendance is present
     */
    public function isPresent()
    {
        return $this->status === 'present';
    }

    /**
     * Check if attendance is absent
     */
    public function isAbsent()
    {
        return $this->status === 'absent';
    }
}
