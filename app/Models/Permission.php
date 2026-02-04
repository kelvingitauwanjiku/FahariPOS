<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';

    protected $fillable = [
        'group',
        'name',
        'slug',
        'description',
    ];

    /**
     * Each permission can belong to many roles
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions')->withTimestamps();
    }

    /**
     * Check if this permission is assigned to a specific role
     */
    public function assignedToRole($roleId)
    {
        return $this->roles()->where('roles.id', $roleId)->exists();
    }
}
