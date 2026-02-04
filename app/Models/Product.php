<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    // -----------------------
    // Mass Assignment
    // -----------------------
    protected $fillable = [
        'uuid',
        'name',
        'sku',
        'slug',
        'description',
        'image',
        'brand_id',
        'category_id',
        'unit_id',
        'warehouse_id',
        'tax_id',
        'supplier_id',
        'purchase_price',
        'selling_price',
        'wholesale_price',
        'discount_price',
        'stock',
        'alert_quantity',
        'min_stock',
        'max_stock',
        'manufactured_date',
        'shelf_life_days',
        'expiry_date',
        'batch_number',
        'lot_number',
        'attributes',
        'is_active',
        'is_featured',
        'stock_status',
        'created_by',
        'updated_by',
    ];

    // -----------------------
    // Casts
    // -----------------------
    protected $casts = [
        'expiry_date'        => 'date',
        'manufactured_date'  => 'date',
        'purchase_price'     => 'decimal:2',
        'selling_price'      => 'decimal:2',
        'wholesale_price'    => 'decimal:2',
        'discount_price'     => 'decimal:2',
        'stock'              => 'integer',
        'alert_quantity'     => 'integer',
        'min_stock'          => 'integer',
        'max_stock'          => 'integer',
        'is_active'          => 'boolean',
        'is_featured'        => 'boolean',
        'attributes'         => 'array',
    ];

    // -----------------------
    // Route Key
    // -----------------------
    public function getRouteKeyName()
    {
        return 'slug';
    }

    // -----------------------
    // Model Booted
    // -----------------------
    protected static function booted()
    {
        static::creating(function ($product) {
            // UUID
            if (empty($product->uuid)) {
                $product->uuid = (string) Str::uuid();
            }

            // SKU
            if (empty($product->sku)) {
                $product->sku = 'SKU-' . strtoupper(Str::random(8));
            }

            // Slug
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . strtolower(Str::random(5));
            }

            // Auto-calculate expiry
            if ($product->manufactured_date && $product->shelf_life_days) {
                $product->expiry_date = Carbon::parse($product->manufactured_date)
                    ->addDays($product->shelf_life_days);
            }

            // Initial stock status
            $product->updateStockStatusLocal();
        });

        static::updating(function ($product) {
            // Re-calculate expiry if manufacturing info changes
            if ($product->isDirty(['manufactured_date', 'shelf_life_days'])) {
                if ($product->manufactured_date && $product->shelf_life_days) {
                    $product->expiry_date = Carbon::parse($product->manufactured_date)
                        ->addDays($product->shelf_life_days);
                }
            }

            // Update stock status if stock changes or is_active changes
            if ($product->isDirty(['stock', 'is_active'])) {
                $product->updateStockStatusLocal();
            }
        });
    }

    // -----------------------
    // Relationships
    // -----------------------
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }
    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // -----------------------
    // Scopes
    // -----------------------
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'alert_quantity');
    }

    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    // -----------------------
    // Stock Status Helper
    // -----------------------
    private function updateStockStatusLocal(): void
    {
        if (!$this->is_active) {
            $this->stock_status = 'discontinued';
        } elseif ($this->stock <= 0) {
            $this->stock_status = 'out_of_stock';
        } elseif ($this->stock <= $this->alert_quantity) {
            $this->stock_status = 'on_backorder';
        } else {
            $this->stock_status = 'in_stock';
        }
    }

    // -----------------------
    // KPI Dashboard Helper
    // -----------------------
    public static function getDashboardStats(): array
    {
        return [
            'totalProducts'  => self::count(),
            'activeProducts' => self::active()->count(),
            'lowStock'       => self::lowStock()->count(),
            'expiringSoon'   => self::expiringSoon(7)->count(),
        ];
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function barcodes()
    {
        return $this->hasMany(Barcode::class);
    }
}
