<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:brand.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:brand.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:brand.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:brand.delete'])->only(['destroy']);
    }

    /**
     * Display brand list + KPIs + search
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $brands = Brand::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('slug', 'LIKE', "%{$search}%");
            })
            ->orderBy('name', 'ASC')
            ->paginate(15);

        // KPIs
        $kpis = [
            'totalBrands'     => Brand::count(),
            'activeBrands'    => Brand::where('is_active', true)->count(),
            'inactiveBrands'  => Brand::where('is_active', false)->count(),
            'totalProducts'   => Brand::sum('total_products'),
            'totalStock'      => Brand::sum('total_stock'),
            'totalSales'      => Brand::sum('total_sales'),
        ];

         $setting = Setting::first();

        return view('inventory.brand.index', compact('brands', 'search', 'kpis', 'setting'));
    }

    /**
     * Create page
     */
    public function create()
    {
        $setting = Setting::first();

        return view('inventory.brand.create', compact('setting'));
    }

    public function show(Brand $brand)
    {
        $setting = Setting::first();

        return view('inventory.brand.show', compact('brand', 'setting'));
    }

    /**
     * Store brand
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:brands,name',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        $logoPath = null;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brands', 'public');
        }

        Brand::create([
            'name'            => $request->name,
            'slug'            => Str::slug($request->name),
            'description'     => $request->description,
            'logo'            => $logoPath,
            'is_active'       => $request->boolean('is_active'),
            'total_products'  => 0,
            'total_stock'     => 0,
            'total_sales'     => 0,
            'created_by'      => Auth::id(),
            'updated_by'      => Auth::id(),
        ]);

        return redirect()->route('brands.index')
            ->with('success', 'Brand created successfully!');
    }

    /**
     * Edit page
     */
    public function edit(Brand $brand)
    {
        $setting = Setting::first();

        return view('inventory.brand.edit', compact('brand', 'setting'));
    }

    /**
     * Update brand
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        // Replace logo
        if ($request->hasFile('logo')) {
            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }

            $brand->logo = $request->file('logo')->store('brands', 'public');
        }

        $brand->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active'),
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->route('brands.index')
            ->with('success', 'Brand updated successfully!');
    }

    /**
     * Delete brand
     */
    public function destroy(Brand $brand)
    {
        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()->route('brands.index')
            ->with('success', 'Brand deleted successfully!');
    }
}
