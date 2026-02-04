<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAuditLog extends Model
{
    use HasFactory;

    protected $table = 'user_audit_logs';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'event',
        'ip_address',
        'user_agent',
        'details',
    ];

    // Automatically cast timestamps
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Each audit log belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
