<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_photo',
        'address',
        'role_id',
        'is_active',
        'is_online',
        'is_admin',
        'last_login_at',
        'last_login_ip',
        'last_logout_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'last_logout_at' => 'datetime',
        'is_active' => 'boolean',
        'is_online' => 'boolean',
        'is_admin' => 'boolean',
    ];

    /**
     * User belongs to a Role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get permissions through the user's role
     */
    public function permissions()
    {
        return $this->role ? $this->role->permissions() : collect();
    }

    /**
     * User audit logs
     */
    public function auditLogs()
    {
        return $this->hasMany(UserAuditLog::class);
    }

    public function hasPermission($slug)
    {
        if ($this->is_admin) {
            return true;
        }

        if (!$this->role) {
            return false;
        }

        return $this->role->permissions->pluck('slug')->contains($slug);
    }

    public function hasAnyPermission(array $slugs)
    {
        foreach ($slugs as $slug) {
            if ($this->hasPermission($slug)) {
                return true;
            }
        }
        return false;
    }
}
