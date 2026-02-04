<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ExpenseCategory extends Model
{
    use SoftDeletes;

    protected $table = 'expense_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'status',
        'created_by',
        'updated_by',
    ];

    // -----------------------------
    // Relationships
    // -----------------------------

    public function parent()
    {
        return $this->belongsTo(ExpenseCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ExpenseCategory::class, 'parent_id');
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
    // Automatic Slug + Created By
    // -----------------------------
    protected static function booted()
    {
        static::creating(function ($category) {
            // Automatically set slug
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name . '-' . uniqid());
            }

            // Track who created it
            $category->created_by = Auth::id();
        });

        static::updating(function ($category) {
            // Re-generate slug if name changed
            if ($category->isDirty('name')) {
                $category->slug = Str::slug($category->name . '-' . uniqid());
            }

            // Track who updated it
            $category->updated_by = Auth::id();
        });
    }

    // -----------------------------
    // Scopes
    // -----------------------------

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }

    // -----------------------------
    // Helpers
    // -----------------------------

    /**
     * Generates full category chain
     * Example:
     * "Administration > Transport > Fuel"
     */
    public function fullPath()
    {
        $names = [];
        $category = $this;

        while ($category) {
            $names[] = $category->name;
            $category = $category->parent;
        }

        return implode(' > ', array_reverse($names));
    }
}
