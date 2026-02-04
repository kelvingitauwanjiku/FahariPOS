<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    SaleReturn,
    SaleReturnItem,
    SaleReturnPayment,
    Sale,
    Customer,
    Warehouse,
    Product,
    PaymentMethod,
    Setting,
};

class SaleReturnController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:sale-return.manage'])->only(['index', 'show', 'printInvoice', 'printReceipt']);
        $this->middleware(['role.permission:sale-return.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:sale-return.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:sale-return.delete'])->only(['destroy']);
    }

    /* ============================================================
       INDEX — List Sale Returns With Filters
    ============================================================ */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $from   = $request->query('from');
        $to     = $request->query('to');

        $saleReturns = SaleReturn::with(['sale', 'customer', 'warehouse', 'user', 'items', 'payments'])
            ->when($search, fn($q) => $q->where('invoice_no', 'like', "%$search%"))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($from && $to, fn($q) => $q->whereBetween('return_date', [$from, $to]))
            ->orderByDesc('return_date')
            ->paginate(15);

        // -----------------------
        // KPIs for dashboard top
        // -----------------------
        $kpis = [
            'today_returns'        => SaleReturn::whereDate('return_date', today())->sum('total_amount'),
            'today_transactions'   => SaleReturn::whereDate('return_date', today())->count(),
            'total_customers'      => Customer::whereHas('saleReturns')->count(),
            'gross_refund'         => SaleReturn::sum('total_refund'),
            'pending_refunds'      => SaleReturn::where('status', 'pending')->sum('due_amount'),
            'completed_returns'    => SaleReturn::where('status', 'completed')->count(),
            'top_returned_product' => SaleReturnItem::selectRaw('product_id, SUM(quantity) as qty')
                ->groupBy('product_id')
                ->orderByDesc('qty')
                ->with('product')
                ->first(),
        ];

        $setting = Setting::first();

        return view('sales.saleReturn.index', compact('saleReturns', 'search', 'status', 'from', 'to', 'setting', 'kpis'));
    }

    /* ============================================================
       CREATE — Show Create Sale Return Form
    ============================================================ */
    public function create()
    {
        $warehouses = Warehouse::active()->get();
        $customers  = Customer::active()->get();
        $sales      = Sale::with(['customer', 'items.product'])->get();
        $products   = Product::active()->get();
        $paymentMethods = PaymentMethod::active()->get();
        $setting = Setting::first();

        return view('sales.saleReturn.create', compact(
            'warehouses',
            'setting',
            'customers',
            'sales',
            'products',
            'paymentMethods'
        ));
    }



    /* ============================================================
       STORE — Save a New Sale Return
    ============================================================ */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id'                     => 'required|exists:sales,id',
            'customer_id'                 => 'nullable|exists:customers,id',
            'warehouse_id'                => 'nullable|exists:warehouses,id',
            'return_date'                 => 'required|date',
            'status'                      => 'required|in:pending,completed,cancelled',
            'notes'                       => 'nullable|string|max:1000',

            'items'                       => 'required|array|min:1',
            'items.*.product_id'          => 'required|exists:products,id',
            'items.*.quantity'            => 'required|numeric|min:0.01',
            'items.*.unit_price'          => 'required|numeric|min:0',
            'items.*.tax_amount'          => 'nullable|numeric|min:0',
            'items.*.discount'            => 'nullable|numeric|min:0',
            'items.*.discount_type'       => 'nullable|string|in:fixed,percent',

            'payments'                    => 'nullable|array',
            'payments.*.amount'           => 'required|numeric|min:0.01',
            'payments.*.payment_method_id' => 'required|exists:payment_methods,id',
            'payments.*.type'             => 'required|string|in:payment,refund',
            'payments.*.reference'        => 'nullable|string|max:255',
        ]);

        $invoice_no = 'RET-' . str_pad((SaleReturn::max('id') ?? 0) + 1, 6, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($validated, $invoice_no) {
            // Create Sale Return
            $saleReturn = SaleReturn::create([
                'invoice_no'   => $invoice_no,
                'sale_id'      => $validated['sale_id'],
                'customer_id'  => $validated['customer_id'] ?? null,
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'user_id'      => Auth::id(),
                'return_date'  => $validated['return_date'],
                'status'       => $validated['status'],
                'notes'        => $validated['notes'] ?? null,
                'total_amount' => 0,
                'paid_amount'  => 0,
                'due_amount'   => 0,
            ]);

            // Create Return Items
            foreach ($validated['items'] as $item) {
                $saleReturn->items()->create([
                    'product_id'    => $item['product_id'],
                    'quantity'      => $item['quantity'],
                    'unit_price'    => $item['unit_price'],
                    'tax_amount'    => $item['tax_amount'] ?? 0,
                    'discount'      => $item['discount'] ?? 0,
                    'discount_type' => $item['discount_type'] ?? 'fixed',
                ]);
            }

            // Create Payments
            if (!empty($validated['payments'])) {
                foreach ($validated['payments'] as $payment) {
                    $saleReturn->payments()->create([
                        'amount'            => $payment['amount'],
                        'payment_method_id' => $payment['payment_method_id'],
                        'type'              => $payment['type'] ?? 'refund',
                        'reference'         => $payment['reference'] ?? null,
                        'created_by'        => Auth::id(),
                    ]);
                }
            }

            $saleReturn->calculateTotals();
        });

        return redirect()->route('saleReturns.index')->with('success', 'Sale Return created successfully.');
    }

    /* ============================================================
       SHOW — View Single Sale Return
    ============================================================ */
    public function show(SaleReturn $saleReturn)
    {
        $saleReturn->load(['sale', 'items.product', 'payments.paymentMethod', 'customer', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('sales.saleReturn.show', compact('saleReturn', 'setting'));
    }

    /* ============================================================
       EDIT — Show Edit Form
    ============================================================ */
    public function edit(SaleReturn $saleReturn)
    {
        $saleReturn->load(['items', 'payments']);
        $setting = Setting::first();

        return view('sales.saleReturn.edit', [
            'saleReturn'     => $saleReturn,
            'customers'      => Customer::active()->get(),
            'warehouses'     => Warehouse::active()->get(),
            'products'       => Product::active()->get(),
            'paymentMethods' => PaymentMethod::all(),
            'setting'        => $setting,
        ]);
    }

    /* ============================================================
       UPDATE — Save Updated Sale Return
    ============================================================ */
    public function update(Request $request, SaleReturn $saleReturn)
    {
        $validated = $request->validate([
            'customer_id'                 => 'nullable|exists:customers,id',
            'warehouse_id'                => 'nullable|exists:warehouses,id',
            'return_date'                 => 'required|date',
            'status'                      => 'required|in:pending,completed,cancelled',
            'notes'                       => 'nullable|string|max:1000',

            'items'                       => 'required|array|min:1',
            'items.*.product_id'          => 'required|exists:products,id',
            'items.*.quantity'            => 'required|numeric|min:0.01',
            'items.*.unit_price'          => 'required|numeric|min:0',
            'items.*.tax_amount'          => 'nullable|numeric|min:0',
            'items.*.discount'            => 'nullable|numeric|min:0',
            'items.*.discount_type'       => 'nullable|string|in:fixed,percent',
        ]);

        DB::transaction(function () use ($saleReturn, $validated) {
            $saleReturn->update([
                'customer_id' => $validated['customer_id'] ?? null,
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'return_date' => $validated['return_date'],
                'status'      => $validated['status'],
                'notes'       => $validated['notes'] ?? null,
                'user_id'     => Auth::id(),
            ]);

            // Sync Items
            $saleReturn->items()->forceDelete();
            foreach ($validated['items'] as $item) {
                $saleReturn->items()->create([
                    'product_id'    => $item['product_id'],
                    'quantity'      => $item['quantity'],
                    'unit_price'    => $item['unit_price'],
                    'tax_amount'    => $item['tax_amount'] ?? 0,
                    'discount'      => $item['discount'] ?? 0,
                    'discount_type' => $item['discount_type'] ?? 'fixed',
                ]);
            }

            $saleReturn->calculateTotals();
        });

        return redirect()->route('saleReturns.index')->with('success', 'Sale Return updated successfully.');
    }

    /* ============================================================
       DELETE — Remove Sale Return
    ============================================================ */
    public function destroy(SaleReturn $saleReturn)
    {
        DB::transaction(function () use ($saleReturn) {
            $saleReturn->items()->forceDelete();
            $saleReturn->payments()->forceDelete();
            $saleReturn->delete();
        });

        return redirect()->route('saleReturns.index')->with('success', 'Sale Return deleted successfully.');
    }

    /* ============================================================
       PRINT INVOICE
    ============================================================ */
    public function printInvoice(SaleReturn $saleReturn)
    {
        $saleReturn->load(['sale', 'items.product', 'payments.paymentMethod', 'customer', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('sales.saleReturn.invoice', compact('saleReturn', 'setting'));
    }

    /* ============================================================
       PRINT RECEIPT
    ============================================================ */
    public function printReceipt(SaleReturn $saleReturn)
    {
        $saleReturn->load(['sale', 'items.product', 'payments.paymentMethod', 'customer', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('sales.saleReturn.receipt', compact('saleReturn', 'setting'));
    }
}
