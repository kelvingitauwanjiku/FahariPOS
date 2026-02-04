<?php

namespace App\Http\Controllers;

use App\Models\{
    Product,
    ProductImage,
    Setting,
    Category,
    Brand,
    Unit,
    Warehouse,
    Currency,
    Tax,
    Barcode
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage, DB};
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:product.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:product.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:product.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:product.delete'])->only(['destroy', 'destroyImage']);
    }

    /* -------------------------------------------------------------
     | INDEX: Optimized with Search & Automatic KPIs
     |-------------------------------------------------------------*/
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        // Using Eager Loading to prevent N+1 query issues
        $products = Product::with(['brand', 'category', 'unit', 'warehouse', 'primaryImage'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('batch_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // High-performance KPIs leveraging your Model Scopes
        $kpis = [
            'totalProducts'    => Product::count(),
            'activeProducts'   => Product::active()->count(),
            'lowStock'         => Product::lowStock()->count(),
            'expiringSoon'     => Product::expiringSoon(15)->count(), // Next 15 days
            'outOfStock'       => Product::where('stock', '<=', 0)->count(),
        ];

        return view('inventory.product.index', [
            'products' => $products,
            'search'   => $search,
            'kpis'     => $kpis,
            'setting'  => Setting::first(),
        ]);
    }

    /* -------------------------------------------------------------
     | CREATE
     |-------------------------------------------------------------*/
    public function create()
    {
        return view('inventory.product.create', array_merge(
            $this->dropdowns(),
            ['setting' => Setting::first()]
        ));
    }

    /* -------------------------------------------------------------
     | STORE: Transactional Save
     |-------------------------------------------------------------*/
    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        return DB::transaction(function () use ($request, $data) {
            // Force Booleans for Checkboxes (HTML sends nothing if unchecked)
            $data['is_active'] = $request->has('is_active');
            $data['is_featured'] = $request->has('is_featured');

            $product = Product::create(array_merge($data, [
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]));

            $this->handleImages($request, $product);

            return redirect()
                ->route('products.index')
                ->with('success', 'Product created successfully with gallery!');
        });
    }

    /* -------------------------------------------------------------
     | SHOW: Uses Route Model Binding (Automatic Slug Lookup)
     |-------------------------------------------------------------*/
    public function show(Product $product)
    {
        $product->load(['brand', 'category', 'unit', 'warehouse', 'currency', 'tax', 'barcodes', 'images', 'creator']);

        return view('inventory.product.show', [
            'product' => $product,
            'setting' => Setting::first(),
        ]);
    }

    /* -------------------------------------------------------------
     | EDIT
     |-------------------------------------------------------------*/
    public function edit(Product $product)
    {
        $product->load('images');

        return view('inventory.product.edit', array_merge(
            $this->dropdowns(),
            [
                'product' => $product,
                'setting' => Setting::first(),
            ]
        ));
    }

    /* -------------------------------------------------------------
     | UPDATE
     |-------------------------------------------------------------*/
    public function update(Request $request, Product $product)
    {
        $data = $this->validatedData($request, $product->id);

        return DB::transaction(function () use ($request, $data, $product) {
            $data['is_active'] = $request->has('is_active');
            $data['is_featured'] = $request->has('is_featured');

            $product->update(array_merge($data, [
                'updated_by' => Auth::id(),
            ]));

            $this->handleImages($request, $product);

            return redirect()
                ->route('products.index')
                ->with('success', 'Product updated successfully!');
        });
    }

    /* -------------------------------------------------------------
     | DELETE: Handles physical file cleanup
     |-------------------------------------------------------------*/
    public function destroy(Product $product)
    {
        return DB::transaction(function () use ($product) {
            // Delete physical files before the DB records
            $product->images->each(fn($image) => $this->deleteImageFile($image));
            $product->delete();

            return back()->with('success', 'Product and associated files deleted!');
        });
    }

    public function destroyImage(ProductImage $image)
    {
        $this->deleteImageFile($image);
        $image->delete();

        return back()->with('success', 'Image removed.');
    }

    /* =============================================================
     | HELPERS
     |=============================================================*/

    private function handleImages(Request $request, Product $product): void
    {
        if (!$request->hasFile('images')) return;

        // Reset existing primary image if a new one is designated
        if ($request->filled('primary_image')) {
            $product->images()->update(['is_primary' => false]);
        }

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('products', 'public');
            $isPrimary = (int) $request->primary_image === $index;

            $product->images()->create([
                'image_path' => $path,
                'is_primary' => $isPrimary,
            ]);

            // Sync main 'image' column in products table for fast dashboard rendering
            if ($isPrimary) {
                $product->update(['image' => $path]);
            }
        }
    }

    private function deleteImageFile(ProductImage $image): void
    {
        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
    }

    private function validatedData(Request $request, ?int $productId = null): array
    {
        return $request->validate([
            'name'             => 'required|string|max:255',
            'sku'              => 'nullable|string|max:100|unique:products,sku,' . $productId,
            'brand_id'         => 'nullable|exists:brands,id',
            'category_id'      => 'nullable|exists:categories,id',
            'unit_id'          => 'nullable|exists:units,id',
            'warehouse_id'     => 'nullable|exists:warehouses,id',
            'currency_id'      => 'nullable|exists:currencies,id',
            'tax_id'           => 'nullable|exists:taxes,id',
            'purchase_price'   => 'required|numeric|min:0',
            'selling_price'    => 'required|numeric|min:0',
            'wholesale_price'  => 'nullable|numeric|min:0',
            'stock'            => 'required|integer',
            'alert_quantity'   => 'nullable|integer|min:0',
            'manufactured_date'=> 'nullable|date',
            'shelf_life_days'  => 'nullable|integer|min:0',
            'batch_number'     => 'nullable|string|max:100',
            'lot_number'       => 'nullable|string|max:100',
            'description'      => 'nullable|string',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
            'images.*'         => 'nullable|image|max:2048',
            'primary_image'    => 'nullable|integer',
        ]);
    }

    private function dropdowns(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'brands'     => Brand::orderBy('name')->get(),
            'units'      => Unit::orderBy('name')->get(),
            'warehouses' => Warehouse::orderBy('name')->get(),
            'currencies' => Currency::orderBy('code')->get(),
            'taxes'      => Tax::orderBy('name')->get(),
        ];
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xlsx']);
        Excel::import(new ProductsImport, $request->file('file'));
        return back()->with('success', 'Products imported successfully!');
    }
}
