<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;
use App\Models\{
    Purchase,
    Supplier,
    Product,
    Warehouse,
    Currency,
    PaymentMethod,
    Setting,
    Unit
};
use App\Helpers\PurchaseHelper;

class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:purchase.manage'])->only(['index', 'show', 'printReceipt', 'printInvoice']);
        $this->middleware(['role.permission:purchase.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:purchase.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:purchase.delete'])->only(['destroy']);
    }

    // -----------------------------
    // List purchases with filters & KPIs
    // -----------------------------
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $purchases = Purchase::with(['supplier', 'warehouse'])
            ->when($search, fn($q) => $q->where('invoice_no', 'like', "%{$search}%")
                                         ->orWhere('reference_no', 'like', "%{$search}%")
                                         ->orWhereHas('supplier', fn($s) => $s->where('company_name', 'like', "%{$search}%")
                                                                             ->orWhere('first_name', 'like', "%{$search}%")
                                                                             ->orWhere('last_name', 'like', "%{$search}%")))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('purchase_date', 'desc')
            ->paginate(10); // PAGINATED TO 10

        $kpis = [
            'total_purchases' => Purchase::totalPurchases(),
            'total_paid'      => Purchase::totalPaid(),
            'total_due'       => Purchase::totalDue(),
            'count_pending'   => Purchase::countPending(),
            'partial_count'   => Purchase::countPartial(),
            'paid_count'      => Purchase::countPaid(),
            'count_completed' => Purchase::countCompleted(),
        ];
        $suppliers  = Supplier::active()->get();
        $setting = Setting::first();

        return view('inventory.purchase.index', compact('purchases', 'search', 'status', 'kpis', 'suppliers', 'setting'));
    }

    // -----------------------------
    // Create purchase form
    // -----------------------------
    public function create()
    {
        $warehouses = Warehouse::active()->get();
        $currencies = Currency::active()->get();
        $suppliers  = Supplier::active()->get();
        $products   = Product::active()->get();
        $paymentMethods = PaymentMethod::active()->get();
        $setting = Setting::first();
        $statuses = ['pending','partial','completed','cancelled','received','paid','processing','on_hold','returned','approved','rejected'];

        return view('inventory.purchase.create', compact('suppliers', 'setting', 'warehouses', 'currencies', 'products', 'paymentMethods', 'statuses'));
    }

    // -----------------------------
    // Store purchase (with stock update)
    // -----------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'warehouse_id'  => 'nullable|exists:warehouses,id',
            'invoice_no'    => 'nullable|string|unique:purchases,invoice_no',
            'reference_no'  => 'nullable|string|unique:purchases,reference_no',
            'purchase_date' => 'required|date',
            'status'        => 'required|in:pending,partial,received,paid',
            'notes'         => 'nullable|string|max:1000',
            'currency_id'   => 'nullable|exists:currencies,id',
            'exchange_rate' => 'nullable|numeric|min:0.0001',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'   => 'nullable|numeric|min:0',
            'items.*.tax_amount' => 'nullable|numeric|min:0',
            'payments' => 'nullable|array',
            'payments.*.date' => 'required|date',
            'payments.*.payment_method_id' => 'required|exists:payment_methods,id', // Validated against DB
            'payments.*.amount' => 'required|numeric|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('purchase_attachments');
        }

        DB::transaction(function() use ($validated) {
            $purchase = PurchaseHelper::createPurchase(
                $validated['supplier_id'],
                $validated['warehouse_id'] ?? null,
                $validated['items'],
                $validated['payments'] ?? [],
                $validated['notes'] ?? null,
                Auth::id(),
                $validated['status'] ?? 'pending'
            );

            if ($purchase->status === 'received' || $purchase->status === 'paid') {
                $purchase->load('items');
                foreach ($purchase->items as $item) {
                    Product::find($item->product_id)?->incrementStock($item->quantity, $purchase->warehouse_id);
                }
            }
        });

        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully.');
    }

    // -----------------------------
    // Show purchase details
    // -----------------------------
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'items.product', 'payments.paymentMethod']);
        $setting = Setting::first();

        return view('inventory.purchase.show', compact('purchase', 'setting'));
    }

    // -----------------------------
    // Edit purchase form
    // -----------------------------
    public function edit(Purchase $purchase)
    {
        $warehouses = Warehouse::active()->get();
        $suppliers  = Supplier::active()->get(); // FETCH ACTIVE SUPPLIERS
        $products   = Product::active()->get();
        $currencies = Currency::active()->get();
        $units = Unit::all();
        $paymentMethods = PaymentMethod::active()->get();

        $purchase->load('items', 'payments');
        $setting = Setting::first();
         $statuses = ['pending','partial','completed','cancelled','received','paid','processing','on_hold','returned','approved','rejected'];

        return view('inventory.purchase.edit', compact('purchase', 'setting' , 'suppliers', 'warehouses', 'products', 'currencies', 'paymentMethods', 'statuses', 'units'));
    }

    // -----------------------------
    // Update purchase (with stock rollback & update)
    // -----------------------------
    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'warehouse_id'  => 'nullable|exists:warehouses,id',
            'invoice_no'    => 'required|string|unique:purchases,invoice_no,' . $purchase->id,
            'reference_no'  => 'nullable|string|unique:purchases,reference_no,' . $purchase->id,
            'purchase_date' => 'required|date',
            'status'        => 'required|in:pending,partial,received,paid',
            'notes'         => 'nullable|string|max:1000',
            'currency_id'   => 'nullable|exists:currencies,id',
            'exchange_rate' => 'nullable|numeric|min:0.0001',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount'   => 'nullable|numeric|min:0',
            'items.*.tax_amount' => 'nullable|numeric|min:0',
            'payments' => 'nullable|array',
            'payments.*.id' => 'nullable|integer|exists:purchase_payments,id', // Added ID for helper sync
            'payments.*.date' => 'required|date',
            'payments.*.payment_method_id' => 'required|exists:payment_methods,id',
            'payments.*.amount' => 'required|numeric|min:0',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('purchase_attachments');
        }

        DB::transaction(function() use ($purchase, $validated) {
            $oldStatus = $purchase->status;

            if ($oldStatus === 'received' || $oldStatus === 'paid') {
                $purchase->load('items');
                foreach ($purchase->items as $item) {
                    Product::find($item->product_id)?->decrementStock($item->quantity, $purchase->warehouse_id);
                }
            }

            $purchase = PurchaseHelper::updatePurchase(
                $purchase,
                $validated['items'],
                $validated['payments'] ?? [],
                $validated['notes'] ?? null,
                Auth::id(),
                $validated['status']
            );

            $purchase->load('items');
            $newStatus = $purchase->status;

            if ($newStatus === 'received' || $newStatus === 'paid') {
                foreach ($purchase->items as $item) {
                    Product::find($item->product_id)?->incrementStock($item->quantity, $purchase->warehouse_id);
                }
            }
        });

        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    // -----------------------------
    // Delete purchase (with stock rollback)
    // -----------------------------
    public function destroy(Purchase $purchase)
    {
        DB::transaction(function() use ($purchase) {
            if ($purchase->status === 'received' || $purchase->status === 'paid') {
                $purchase->load('items');
                foreach ($purchase->items as $item) {
                    Product::find($item->product_id)?->decrementStock($item->quantity, $purchase->warehouse_id);
                }
            }

            PurchaseHelper::deletePurchase($purchase);
        });

        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully.');
    }

    // -----------------------------
    // Print receipt (thermal)
    // -----------------------------
    public function printReceipt(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'payments']);
        $setting = Setting::first();

        return view('inventory.purchase.receipt', compact('purchase', 'setting'));
    }

    // -----------------------------
    // Print invoice (PDF optional)
    // -----------------------------
    public function printInvoice(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'items.product', 'payments']);
        $setting = Setting::first();

        return view('inventory.purchase.invoice', compact('purchase', 'setting'));
    }
}
