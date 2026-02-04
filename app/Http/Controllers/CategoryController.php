<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:category.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:category.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:category.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:category.delete'])->only(['destroy']);
    }

    /**
     * Display category list + KPIs + search
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $categories = Category::with('parent')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('slug', 'LIKE', "%{$search}%");
            })
            ->orderBy('name', 'ASC')
            ->paginate(15);

        // KPIs
        $kpis = [
            'totalCategories' => Category::count(),
            'activeCategories'=> Category::where('is_active', true)->count(),
            'inactiveCategories'=> Category::where('is_active', false)->count(),
            'totalProducts' => Category::sum('total_products'),
        ];

         $setting = Setting::first();

        return view('inventory.category.index', compact('categories', 'search', 'kpis', 'setting'));
    }

    /**
     * Create page
     */
    public function create()
    {
        $categories = Category::active()->get();
        $setting = Setting::first();

        return view('inventory.category.create', compact('categories', 'setting'));
    }

    /**
     * Store category
     */
    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        Category::create([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('categories.index')
                ->with('success', 'Category created successfully!');
    }

    /**
     * Edit page
     */
    public function edit(Category $category)
    {
        $categories = Category::active()->where('id', '!=', $category->id)->get();
        $setting = Setting::first();

        return view('inventory.category.edit', compact('category', 'categories', 'setting'));
    }

    /**
     * Update category
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'parent_id' => 'nullable|exists:categories,id|not_in:'.$category->id,
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $category->update([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully!');
    }

    /**
     * Delete category
     */
    public function destroy(Category $category)
    {
        $category->deleted_by = Auth::id();
        $category->save();
        $category->delete();

        return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully!');
    }

    /**
     * Show single category
     */
    public function show(Category $category)
    {
        $category->load('parent', 'children', 'products');
        $setting = Setting::first();

        return view('inventory.category.show', compact('category', 'setting'));
    }
}
