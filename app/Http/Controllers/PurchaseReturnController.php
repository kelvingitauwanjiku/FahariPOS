<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    PurchaseReturn,
    PurchaseReturnItem,
    PurchaseReturnPayment,
    Purchase,
    Supplier,
    Warehouse,
    Product,
    PaymentMethod,
    Setting
};

class PurchaseReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:purchase-return.manage'])->only(['index', 'show', 'printInvoice']);
        $this->middleware(['role.permission:purchase-return.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:purchase-return.edit'])->only(['edit', 'update', 'approve']);
        $this->middleware(['role.permission:purchase-return.delete'])->only(['destroy']);
    }

    // -----------------------------
    // List purchase returns with filters & KPIs
    // -----------------------------
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $from   = $request->query('from');
        $to     = $request->query('to');

        $returns = PurchaseReturn::with(['supplier', 'warehouse', 'items', 'payments'])
            ->search($search)
            ->status($status)
            ->dateRange($from, $to)
            ->orderBy('return_date', 'desc')
            ->paginate(15);

        $kpis = [
            'totalReturns' => PurchaseReturn::with('items')
                ->get()
                ->sum(fn($pr) => $pr->items->sum(fn($item) => $item->quantity * $item->unit_price)),
            'total_refunded' => PurchaseReturn::with('payments')
                ->get()
                ->sum(fn($pr) => $pr->payments->sum('amount')),
            'pendingReturns' => PurchaseReturn::where('status', 'approved')->count(),
            'processedReturns' => PurchaseReturn::whereIn('status', ['refunded', 'closed'])->count(),
        ];

        $suppliers = Supplier::active()->get();
         $setting = Setting::first();

        return view('inventory.purchaseReturn.index', compact('returns', 'setting', 'kpis', 'suppliers', 'search', 'status', 'from', 'to'));
    }

    // -----------------------------
    // Show create form
    // -----------------------------
    public function create()
    {
        $warehouses = Warehouse::active()->get();
        $suppliers  = Supplier::active()->get();
        $purchases  = Purchase::with(['supplier', 'items.product'])->get();
        $products   = Product::active()->get();
        $paymentMethods = PaymentMethod::active()->get();
        $setting = Setting::first();

        return view('inventory.purchaseReturn.create', compact('warehouses', 'setting', 'suppliers', 'purchases', 'products', 'paymentMethods'));
    }

    // -----------------------------
    // Store purchase return
    // -----------------------------
    public function store(Request $request)
    {
        $return_no = 'PR-' . str_pad((PurchaseReturn::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);

        $validated = $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'return_date' => 'required|date',
            'reason'      => 'nullable|string|max:500',
            'notes'       => 'nullable|string|max:1000',

            'total_return_amount' => 'required|numeric|min:0.01',
            'total_refunded'      => 'nullable|numeric|min:0',
            'initial_payment_method_id' => 'required_if:total_refunded,>,0|nullable|exists:payment_methods,id',
            'initial_payment_reference' => 'nullable|string|max:255',

            'items'                 => 'required|array|min:1',
            'items.*.product_id'    => 'required|exists:products,id',
            'items.*.purchase_item_id' => 'required|exists:purchase_items,id',
            'items.*.quantity'      => 'required|numeric|min:0.01',
            'items.*.unit_price'    => 'required|numeric|min:0',
            'items.*.reason'        => 'nullable|string|max:255',
        ]);

        // Add return_no to validated array for creation
        $validated['return_no'] = $return_no;

        DB::transaction(function () use ($validated) {

            $return = PurchaseReturn::create([
                'purchase_id' => $validated['purchase_id'],
                'supplier_id' => $validated['supplier_id'],
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'return_date' => $validated['return_date'],
                'reason'      => $validated['reason'] ?? null,
                'notes'       => $validated['notes'] ?? null,
                'status'      => 'draft',
                'created_by'  => Auth::id(),
                'total_refunded' => $validated['total_refunded'] ?? 0,
                'return_no'   => $validated['return_no'], // ← fix applied here
            ]);

            foreach ($validated['items'] as $item) {
                $return->items()->create([
                    'product_id' => $item['product_id'],
                    'purchase_item_id' => $item['purchase_item_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'reason'     => $item['reason'] ?? null,
                ]);
            }

            $return->calculateTotals();

            $refundAmount = $validated['total_refunded'] ?? 0;

            if ($refundAmount > 0) {
                $return->payments()->create([
                    'amount' => $refundAmount,
                    'payment_method_id' => $validated['initial_payment_method_id'],
                    'payment_date' => now(),
                    'reference' => $validated['initial_payment_reference'] ?? 'INITIAL_REFUND_' . $return->id,
                    'note' => 'Initial refund processed during return creation.',
                    'created_by' => Auth::id()
                ]);

                if ($return->total_return_amount <= $refundAmount) {
                    $return->update(['status' => 'refunded']);
                } else {
                    $return->update(['status' => 'partial_refund']);
                }
            }
        });

        return redirect()->route('purchase-returns.index')->with('success', 'Purchase return created successfully.');
    }

    // -----------------------------
    // Show details
    // -----------------------------
    public function show(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load(['items.product', 'payments.method', 'purchase', 'supplier', 'warehouse']);
        $setting = Setting::first();

        return view('inventory.purchaseReturn.show', compact('purchaseReturn', 'setting'));
    }

    // -----------------------------
    // Edit form
    // -----------------------------
    public function edit(PurchaseReturn $purchaseReturn)
    {
        $warehouses = Warehouse::active()->get();
        $suppliers  = Supplier::active()->get();
        $products   = Product::active()->get();
        $paymentMethods = PaymentMethod::active()->get();
        // $purchases = Purchase::active()->get();
        $purchases = Purchase::active()->get();

        $purchaseReturn->load('items', 'payments');
        $setting = Setting::first();

        return view('inventory.purchaseReturn.edit', compact('purchaseReturn', 'setting', 'purchases', 'warehouses', 'suppliers', 'products', 'paymentMethods'));
    }

    // -----------------------------
    // Update purchase return
    // -----------------------------
    public function update(Request $request, PurchaseReturn $purchaseReturn)
    {
        $return_no = 'PR-' . str_pad((PurchaseReturn::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);

        $validated = $request->validate([
            'return_date' => 'required|date',
            'reason'      => 'nullable|string|max:500',
            'notes'       => 'nullable|string|max:1000',

            'items'                 => 'required|array|min:1',
            'items.*.product_id'    => 'required|exists:products,id',
            'items.*.purchase_item_id' => 'required|exists:purchase_items,id',
            'items.*.quantity'      => 'required|numeric|min:0.01',
            'items.*.unit_price'    => 'required|numeric|min:0',
            'items.*.reason'        => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($purchaseReturn, $validated) {
            foreach ($purchaseReturn->items as $oldItem) {
                if (!$oldItem->trashed()) {
                    $oldItem->restoreStock();
                }
            }

            $purchaseReturn->update([
                'return_date' => $validated['return_date'],
                'reason'      => $validated['reason'] ?? null,
                'notes'       => $validated['notes'] ?? null,
            ]);

            $purchaseReturn->items()->forceDelete();

            foreach ($validated['items'] as $item) {
                $purchaseReturn->items()->create([
                    'product_id' => $item['product_id'],
                    'purchase_item_id' => $item['purchase_item_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'reason'     => $item['reason'] ?? null,
                ]);
            }

            $purchaseReturn->calculateTotals();
        });

        return redirect()->route('purchase-returns.index')->with('success', 'Purchase return updated successfully.');
    }

    // -----------------------------
    // Delete purchase return
    // -----------------------------
    public function destroy(PurchaseReturn $purchaseReturn)
    {
        DB::transaction(function () use ($purchaseReturn) {
            if (!$purchaseReturn->canBeDeleted()) {
                abort(403, "Cannot delete a return that is processed or refunded.");
            }

            $purchaseReturn->delete();
        });

        return redirect()->route('purchase-returns.index')->with('success', 'Purchase return deleted successfully.');
    }

    // -----------------------------
    // Approve purchase return
    // -----------------------------
    public function approve(PurchaseReturn $purchaseReturn)
    {
        DB::transaction(function () use ($purchaseReturn) {
            $purchaseReturn->status = 'approved';
            $purchaseReturn->save();
        });

        return redirect()->route('purchase-returns.index')->with('success', 'Purchase return approved.');
    }

    // -----------------------------
    // Process refund
    // -----------------------------
    public function refund(Request $request, PurchaseReturn $purchaseReturn)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'reference' => 'nullable|string|max:255',
        ]);

        $maxRefundable = $purchaseReturn->total_return_amount - $purchaseReturn->total_refunded;
        if ($validated['amount'] > $maxRefundable) {
            return redirect()->back()->withErrors(['amount' => "The refund amount exceeds the remaining refundable balance of $" . number_format($maxRefundable, 2) . "."]);
        }

        DB::transaction(function () use ($purchaseReturn, $validated) {
            $purchaseReturn->payments()->create([
                'amount' => $validated['amount'],
                'payment_method_id' => $validated['payment_method_id'],
                'payment_date' => now(),
                'reference' => $validated['reference'] ?? null,
                'created_by' => Auth::id()
            ]);

            $purchaseReturn->total_refunded += $validated['amount'];

            if (abs($purchaseReturn->total_refunded - $purchaseReturn->total_return_amount) < 0.001) {
                $purchaseReturn->status = 'refunded';
            } else {
                $purchaseReturn->status = 'partial_refund';
            }

            $purchaseReturn->save();
        });

        return redirect()->back()->with('success', 'Refund processed successfully.');
    }

    // -----------------------------
    // Print invoice / credit note
    // -----------------------------
    public function printInvoice(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load(['items.product', 'payments.method', 'purchase', 'supplier', 'warehouse']);
        $setting = Setting::first();

        return view('inventory.purchaseReturn.invoice', compact('purchaseReturn', 'setting'));
    }

    // -----------------------------
    // Print Receipt / credit note
    // -----------------------------
    public function printReceipt(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load(['items.product', 'payments.method', 'purchase', 'supplier', 'warehouse']);
        $setting = Setting::first();

        return view('inventory.purchaseReturn.receipt', compact('purchaseReturn', 'setting'));
    }

    // -----------------------------
    // Get items for return
    // -----------------------------
    public function getItemsForReturn(Purchase $purchase)
    {
        $items = $purchase->items->map(function ($item) {
            $maxReturnableQty = $item->quantity - $item->total_returned_qty;

            return [
                'purchase_item_id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_sku' => $item->product->sku,
                'unit_cost' => (float) ($item->unit_price ?? 0), // <--- fixed
                'max_qty' => max(0, $maxReturnableQty),
            ];
        })->filter(fn($item) => $item['max_qty'] > 0)
            ->values();

        return response()->json(['items' => $items]);
    }
}
