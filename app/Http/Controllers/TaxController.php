<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TaxController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:tax.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:tax.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:tax.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:tax.delete'])->only(['destroy']);
    }

    /**
     * List taxes with KPIs and search
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $taxes = Tax::query()
            ->when($search, fn($q) => $q->where('name', 'LIKE', "%{$search}%")
                                       ->orWhere('code', 'LIKE', "%{$search}%"))
            ->orderBy('name', 'ASC')
            ->paginate(15);

        $kpis = [
            'totalTaxes'   => Tax::count(),
            'activeTaxes'  => Tax::where('is_active', true)->count(),
            'inactiveTaxes'=> Tax::where('is_active', false)->count(),
        ];
         $setting = Setting::first();

        return view('inventory.tax.index', compact('taxes', 'search', 'kpis', 'setting'));
    }

    /**
     * Show create page
     */
    public function create()
    {
        $setting = Setting::first();

        return view('inventory.tax.create', compact('setting'));
    }

    /**
     * Store tax
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:taxes,name',
            'code' => 'required|string|max:50|unique:taxes,code',
            'rate' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        Tax::create([
            'name' => $request->name,
            'code' => Str::upper($request->code),
            'rate' => $request->rate,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('tax-rates.index')
                         ->with('success', 'Tax created successfully!');
    }

    /**
     * Show edit page
     */
    public function edit(Tax $tax)
    {
        $setting = Setting::first();

        return view('inventory.tax.edit', compact('tax', 'setting'));
    }

    /**
     * Update tax
     */
    public function update(Request $request, Tax $tax)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:taxes,name,' . $tax->id,
            'code' => 'required|string|max:50|unique:taxes,code,' . $tax->id,
            'rate' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $tax->update([
            'name' => $request->name,
            'code' => Str::upper($request->code),
            'rate' => $request->rate,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('tax-rates.index')
                         ->with('success', 'Tax updated successfully!');
    }

    /**
     * Delete tax
     */
    public function destroy(Tax $tax)
    {
        $tax->delete();

        return redirect()->route('tax-rates.index')
                         ->with('success', 'Tax deleted successfully!');
    }

    /**
     * Show single tax
     */
    public function show(Tax $tax)
    {
        $setting = Setting::first();

        return view('inventory.tax.show', compact('tax', 'setting'));
    }
}
