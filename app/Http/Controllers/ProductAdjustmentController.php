<?php

namespace App\Http\Controllers;

use App\Models\ProductAdjustment;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductAdjustmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:product-adjustment.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:product-adjustment.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:product-adjustment.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:product-adjustment.delete'])->only(['destroy']);
    }

    /**
     * Display a listing of the adjustments with Intelligence KPIs.
     */
    public function index(Request $request)
    {
        $setting = Setting::first();
        $search = $request->query('search');

        // Fetch Intelligence KPIs for the top cards
        $kpis = [
            'total_logs'     => ProductAdjustment::count(),
            'positive_flux'  => ProductAdjustment::where('quantity_change', '>', 0)->count(),
            'negative_flux'  => ProductAdjustment::where('quantity_change', '<', 0)->count(),
            'recent_24h'     => ProductAdjustment::where('created_at', '>=', now()->subDay())->count(),
        ];

        $adjustments = ProductAdjustment::with(['product', 'user'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('product', fn($p) => $p->where('name', 'LIKE', "%{$search}%"))
                    ->orWhere('reason', 'LIKE', "%{$search}%");
            })
            ->orderBy('adjusted_at', 'desc')
            ->paginate(20);

        return view('inventory.adjustment.index', compact('adjustments', 'search', 'setting', 'kpis'));
    }

    /**
     * Show the form for creating a new adjustment.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $setting = Setting::first();

        return view('inventory.adjustment.create', compact('products', 'setting'));
    }

    /**
     * Store a newly created adjustment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id'      => 'required|exists:products,id',
            'quantity_change' => 'required|integer|not_in:0',
            'reason'          => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);
            $oldStock = $product->stock;
            $newStock = $oldStock + $request->quantity_change;

            // 1. Update the actual Product stock
            $product->update(['stock' => $newStock]);

            // 2. Log the adjustment in the ledger
            ProductAdjustment::create([
                'product_id'      => $product->id,
                'old_stock'       => $oldStock,
                'new_stock'       => $newStock,
                'quantity_change' => $request->quantity_change,
                'reason'          => $request->reason,
                'adjusted_by'     => Auth::id(),
                'adjusted_at'     => now(),
            ]);

            return redirect()->route('product-adjustments.index')
                ->with('success', "Stock for {$product->name} updated successfully.");
        });
    }

    /**
     * Display the specified adjustment record.
     */
    public function show(ProductAdjustment $productAdjustment)
    {
        $productAdjustment->load(['product', 'user']);
        $setting = Setting::first();

        return view('inventory.adjustment.show', compact('productAdjustment', 'setting'));
    }

    /**
     * Show the form for editing (Note: Audits are usually immutable, but included for CRUD).
     */
    public function edit($id)
    {
        $productAdjustment = ProductAdjustment::findOrFail($id);
        $products = Product::where('is_active', true)->get();
        $setting = Setting::first();

        return view('inventory.adjustment.edit', compact('productAdjustment', 'products', 'setting'));
    }

    /**
     * Update the adjustment record.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $adjustment = ProductAdjustment::findOrFail($id);
        $adjustment->update([
            'reason' => $request->reason
        ]);

        return redirect()->route('product-adjustments.index')
            ->with('success', 'Adjustment notes updated successfully.');
    }

    /**
     * Remove the adjustment from the ledger.
     */
    public function destroy(ProductAdjustment $productAdjustment)
    {
        $productAdjustment->delete();
        return redirect()->route('product-adjustments.index')
            ->with('success', 'Audit record purged from ledger.');
    }

    /**
     * Export the Ledger to a Premium PDF Report.
     */
    public function exportPdf()
    {
        $adjustments = ProductAdjustment::with(['product', 'user'])->latest()->get();

        $stats = [
            'total_count'     => $adjustments->count(),
            'net_fluctuation' => $adjustments->sum('quantity_change'),
            'generated_at'    => now()->format('d M, Y H:i A'),
            'author'          => auth()->user()->name
        ];

        // Ensure path matches: resources/views/inventory/adjustment/pdf.blade.php
        $pdf = Pdf::loadView('inventory.adjustment.pdf', compact('adjustments', 'stats'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Stock_Audit_Report_' . now()->format('Y-m-d') . '.pdf');
    }

    public function bulkCreate()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $setting = Setting::first();
        return view('inventory.adjustment.bulk', compact('products', 'setting'));
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'adjustments' => 'required|array',
            'adjustments.*.product_id' => 'required|exists:products,id',
            'adjustments.*.change' => 'nullable|integer',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->adjustments as $adj) {
                // Only process if a change value was actually entered
                if (!empty($adj['change']) && $adj['change'] != 0) {
                    $product = Product::findOrFail($adj['product_id']);
                    $oldStock = $product->stock;
                    $newStock = $oldStock + $adj['change'];

                    // Update Product
                    $product->update(['stock' => $newStock]);

                    // Create Log
                    ProductAdjustment::create([
                        'product_id' => $product->id,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'quantity_change' => $adj['change'],
                        'reason' => $request->reason ?? 'Bulk Adjustment',
                        'adjusted_by' => Auth::id(),
                        'adjusted_at' => now(),
                    ]);
                }
            }
        });

        return redirect()->route('product-adjustments.index')->with('success', 'Bulk stock adjustments processed successfully.');
    }
}
