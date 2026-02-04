<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Get a single role by ID
     */
    public static function getSingle($id)
    {
        return self::find($id);
    }

    /**
     * Get all roles
     */
    public static function getRecord()
    {
        return self::all();
    }

    /**
     * Role has many users
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Role has many permissions
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')->withTimestamps();
    }

    /**
     * Check if role has a specific permission
     */
    public function hasPermission($slug)
    {
        return $this->permissions()->where('slug', $slug)->exists();
    }

    /**
     * Assign permission to this role
     */
    public function assignPermission($permissionId)
    {
        return $this->permissions()->syncWithoutDetaching([$permissionId]);
    }

    /**
     * Remove permission from this role
     */
    public function removePermission($permissionId)
    {
        return $this->permissions()->detach($permissionId);
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
}
