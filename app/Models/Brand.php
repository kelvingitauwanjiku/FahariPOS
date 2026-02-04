<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'brands';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'is_active',
        'total_products',
        'total_stock',
        'total_sales',
        'created_by',
        'updated_by',
    ];

    /**
     * Cast data types
     */
    protected $casts = [
        'is_active'      => 'boolean',
        'total_products' => 'integer',
        'total_stock'    => 'integer',
        'total_sales'    => 'float',
    ];

    /**
     * Automatically generate slug when name is set
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    /**
     * Scope: Only active brands
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * User who created this brand
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who last updated this brand
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * OPTIONAL: Relation to products
     * (Only if you link products to brands)
     */
    // public function products()
    // {
    //     return $this->hasMany(Product::class);
    // }

    /**
     * Accessor for full logo URL
     */
    public function getLogoUrlAttribute()
    {
        if (!$this->logo) {
            return null;
        }

        return asset('storage/' . $this->logo);
    }
}
