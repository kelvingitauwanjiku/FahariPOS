<?php

namespace App\Http\Controllers;

use App\Models\StockCount;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockCountController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:stock-count.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:stock-count.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:stock-count.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:stock-count.delete'])->only(['destroy']);
    }

    public function index(Request $request)
    {
        $search = $request->query('search');

        $stockCounts = StockCount::with(['product', 'warehouse', 'user'])
            ->when($search, fn($q) => $q->whereHas('product', fn($p) => $p->where('name', 'LIKE', "%{$search}%")))
            ->orderBy('counted_at', 'desc')
            ->paginate(20);

        $setting = Setting::first();

        return view('inventory.stock.index', compact('stockCounts', 'search', 'setting'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::all();
        $setting = Setting::first();

        return view('inventory.stock.create', compact('products', 'warehouses', 'setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'physical_stock' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        StockCount::create([
            'product_id' => $product->id,
            'warehouse_id' => $request->warehouse_id,
            'system_stock' => $product->stock, // current system stock
            'physical_stock' => $request->physical_stock,
            'notes' => $request->notes,
            'counted_by' => Auth::id(),
            'counted_at' => now(),
        ]);

        return redirect()->route('stock-counts.index')->with('success', 'Stock counted successfully!');
    }

    public function show(StockCount $stockCount)
    {
        $stockCount->load(['product', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('inventory.stock.show', compact('stockCount', 'setting'));
    }

    public function destroy(StockCount $stockCount)
    {
        $stockCount->delete();
        return redirect()->route('stock-counts.index')->with('success', 'Stock count deleted successfully!');
    }

    public function edit(StockCount $stockCount)
    {
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::all();
        $setting = Setting::first();

        return view('inventory.stock.edit', compact('stockCount', 'products', 'warehouses', 'setting'));
    }

    public function update(Request $request, StockCount $stockCount)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'physical_stock' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $stockCount->update([
            'product_id' => $request->product_id,
            'warehouse_id' => $request->warehouse_id,
            'physical_stock' => $request->physical_stock,
            'notes' => $request->notes,
        ]);

        return redirect()->route('stock-counts.index')->with('success', 'Stock count updated successfully!');
    }

    public function export()
    {
        $fileName = 'inventory_audit_' . now()->format('Y-m-d') . '.csv';
        $stockCounts = StockCount::with(['product', 'warehouse', 'user'])->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Audit ID', 'Date', 'Product', 'SKU', 'Warehouse', 'System Stock', 'Physical Stock', 'Variance', 'Auditor');

        $callback = function () use ($stockCounts, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($stockCounts as $sc) {
                $variance = $sc->physical_stock - $sc->system_stock;
                fputcsv($file, array(
                    $sc->id,
                    $sc->counted_at->format('Y-m-d H:i'),
                    $sc->product->name,
                    $sc->product->sku,
                    $sc->warehouse->name ?? 'Main',
                    $sc->system_stock,
                    $sc->physical_stock,
                    $variance,
                    $sc->user->name
                ));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
