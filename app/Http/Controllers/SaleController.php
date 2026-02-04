<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    Sale,
    SaleItem,
    SalePayment,
    Customer,
    Warehouse,
    Product,
    PaymentMethod,
    Setting,
};

class SaleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:sale.manage'])->only(['index', 'show', 'printInvoice', 'printReceipt']);
        $this->middleware(['role.permission:sale.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:sale.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:sale.delete'])->only(['destroy']);
    }

    /* ============================================================
        INDEX — List Sales With Filters
    ============================================================ */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $from   = $request->query('from');
        $to     = $request->query('to');

        // -----------------------
        // KPIs FOR DASHBOARD TOP
        // -----------------------
        $kpis = [
            'today_sales'       => Sale::whereDate('sale_date', today())->sum('total_amount'),
            'today_transactions' => Sale::whereDate('sale_date', today())->count(),
            'total_customers'   => Customer::count(),
            'gross_revenue'     => Sale::sum('total_amount'),
            'pending_payments'  => Sale::where('status', 'draft')->sum('due_amount'),
            'completed_sales'   => Sale::where('status', 'completed')->count(),
            'top_product'       => SaleItem::selectRaw('product_id, SUM(quantity) as qty')
                ->groupBy('product_id')
                ->orderByDesc('qty')
                ->with('product')
                ->first(),
        ];

        // -----------------------
        // Fetch all sales (paginated)
        // -----------------------
        $sales = Sale::with(['customer', 'warehouse', 'user', 'items', 'payments'])
            ->when($search, fn($q) => $q->where('invoice_no', 'like', "%$search%"))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($from && $to, fn($q) => $q->whereBetween('sale_date', [$from, $to]))
            ->orderByDesc('sale_date')
            ->paginate(15);

        // -----------------------
        // Fetch latest sale
        // -----------------------
        $latestSale = Sale::with(['customer', 'warehouse', 'user', 'items', 'payments'])
            ->orderByDesc('sale_date')
            ->first();

        $setting = Setting::first();

        return view('sales.sale.index', compact('sales', 'latestSale', 'search', 'status', 'from', 'to', 'setting', 'kpis'));
    }



    /* ============================================================
        CREATE — Show Create Sale Form
    ============================================================ */
    public function create()
    {
        $kpis = [
            'today_sales'      => Sale::whereDate('sale_date', today())->sum('total_amount'),
            'customer_count'   => \App\Models\Customer::count(),
            'gross_revenue'    => Sale::sum('total_amount'),
            'pending_payments' => Sale::where('status', 'draft')->sum('due_amount'),
        ];

        $setting = Setting::first();

        return view('sales.sale.create', [
            'kpis'            => $kpis,
            'customers'       => Customer::active()->get(),
            'warehouses'      => Warehouse::active()->get(),
            'products'        => Product::active()->get(),
            'paymentMethods'  => PaymentMethod::all(),
            'setting'        => $setting
        ]);
    }

    /* ============================================================
        STORE — Save a New Sale
    ============================================================ */
    public function store(Request $request)
    {
        // Using updated field names: charged_price, tax_amount, discount_type
        $validated = $request->validate([
            'customer_id'                 => 'nullable|exists:customers,id',
            'warehouse_id'                => 'nullable|exists:warehouses,id',
            'sale_date'                   => 'required|date',
            'status'                      => 'required|in:draft,completed,cancelled,returned',
            'channel'                     => 'nullable|string|in:pos,web,mobile',
            'notes'                       => 'nullable|string|max:1000',
            'device_id'                   => 'nullable|string|max:255',

            'items'                       => 'required|array|min:1',
            'items.*.product_id'          => 'required|exists:products,id',
            'items.*.quantity'            => 'required|numeric|min:0.01',
            'items.*.charged_price'       => 'required|numeric|min:0', // Replaces unit_price
            'items.*.discount'            => 'nullable|numeric|min:0',
            'items.*.discount_type'       => 'nullable|string|in:fixed,percent', // New field
            'items.*.tax_amount'          => 'nullable|numeric|min:0', // Replaces tax

            'payments'                    => 'nullable|array',
            'payments.*.amount'           => 'required|numeric|min:0.01',
            'payments.*.payment_method_id' => 'required|exists:payment_methods,id',
            'payments.*.type'             => 'required|string|in:payment,refund', // Added Type
            'payments.*.reference'        => 'nullable|string|max:255',
        ]);

        $invoice_no = 'INV-' . str_pad((Sale::max('id') ?? 0) + 1, 6, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($validated, $invoice_no) {
            // 1. Create the Sale header with initial values
            $sale = Sale::create([
                'invoice_no'      => $invoice_no,
                'customer_id'     => $validated['customer_id'] ?? null,
                'warehouse_id'    => $validated['warehouse_id'] ?? null,
                'user_id'         => Auth::id(),
                'sale_date'       => $validated['sale_date'],
                'status'          => $validated['status'],
                'channel'         => $validated['channel'] ?? 'pos',
                'notes'           => $validated['notes'] ?? null,
                'device_id'       => $validated['device_id'] ?? null,
                // Initialize totals to 0. The model events will populate them.
                'total_amount'    => 0,
                'paid_amount'     => 0,
                'due_amount'      => 0,
            ]);

            // 2. Create Sale Items
            foreach ($validated['items'] as $item) {
                // We delegate the line item total calculation to the SaleItem model's saving event.
                // The SaleItem::created event will then trigger $sale->calculateTotals().
                $sale->items()->create([
                    'product_id'    => $item['product_id'],
                    'quantity'      => $item['quantity'],
                    // 'charged_price' => $item['charged_price'],
                    'unit_price'    => $item['charged_price'],
                    'discount'      => $item['discount'] ?? 0,
                    'discount_type' => $item['discount_type'] ?? 'fixed',
                    'tax_amount'    => $item['tax_amount'] ?? 0,
                ]);
            }

            // 3. Create Sale Payments
            if (!empty($validated['payments'])) {
                foreach ($validated['payments'] as $payment) {
                    // The SalePayment::created event will trigger $sale->calculateTotals(),
                    // ensuring the final totals are correct after all payments are processed.
                    $sale->payments()->create([
                        'amount'            => $payment['amount'],
                        'payment_method_id' => $payment['payment_method_id'],
                        'type'              => $payment['type'] ?? 'payment',
                        'reference'         => $payment['reference'] ?? null,
                        'created_by'        => Auth::id(),
                    ]);
                }
            }
            $sale->calculateTotals();
        });

        return redirect()->route('sales.index')->with('success', 'Sale created successfully.');
    }

    /* ============================================================
        SHOW — View Single Sale Details
    ============================================================ */
    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'payments.paymentMethod', 'customer', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('sales.sale.show', compact('sale', 'setting'));
    }

    /* ============================================================
        EDIT — Show Edit Form
    ============================================================ */
    public function edit(Sale $sale)
    {
        $sale->load(['items', 'payments']);
        $setting = Setting::first();

        return view('sales.sale.edit', [
            'sale'           => $sale,
            'customers'      => Customer::active()->get(),
            'warehouses'     => Warehouse::active()->get(),
            'products'       => Product::active()->get(),
            'paymentMethods' => PaymentMethod::all(),
            'setting'        => $setting
        ]);
    }

    /* ============================================================
        UPDATE — Save Updated Sale
    ============================================================ */
    public function update(Request $request, Sale $sale)
    {
        // Using updated field names: charged_price, tax_amount, discount_type
        $validated = $request->validate([
            'customer_id'                 => 'nullable|exists:customers,id',
            'warehouse_id'                => 'nullable|exists:warehouses,id',
            'sale_date'                   => 'required|date',
            'status'                      => 'required|in:draft,completed,cancelled,returned',
            'notes'                       => 'nullable|string|max:1000',
            'device_id'                   => 'nullable|string|max:255',

            'items'                       => 'required|array|min:1',
            'items.*.product_id'          => 'required|exists:products,id',
            'items.*.quantity'            => 'required|numeric|min:0.01',
            'items.*.charged_price'       => 'required|numeric|min:0', // Replaces unit_price
            'items.*.discount'            => 'nullable|numeric|min:0',
            'items.*.discount_type'       => 'nullable|string|in:fixed,percent',
            'items.*.tax_amount'          => 'nullable|numeric|min:0', // Replaces tax

            // Note: Payments are typically managed via separate controller methods (add/remove payment)
            // but we keep the item structure here for a simplified CRUD update.
        ]);

        DB::transaction(function () use ($sale, $validated) {
            // 1. Update Sale Header
            $sale->update([
                'customer_id' => $validated['customer_id'] ?? null,
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'sale_date'   => $validated['sale_date'],
                'status'      => $validated['status'],
                'notes'       => $validated['notes'] ?? null,
                'device_id'   => $validated['device_id'] ?? null,
                'status_updated_by' => Auth::id(), // Track who updated the status
            ]);

            // 2. Sync Items: Delete existing items (which triggers restoreStock) and recreate.
            // Using forceDelete() ensures the SaleItem::deleted event fires to restore stock.
            $sale->items()->forceDelete();

            foreach ($validated['items'] as $item) {
                // SaleItem::created event handles stock deduction and triggers $sale->calculateTotals()
                $sale->items()->create([
                    'product_id'    => $item['product_id'],
                    'quantity'      => $item['quantity'],
                    // 'charged_price' => $item['charged_price'],
                    'unit_price'    => $item['charged_price'],
                    'discount'      => $item['discount'] ?? 0,
                    'discount_type' => $item['discount_type'] ?? 'fixed',
                    'tax_amount'    => $item['tax_amount'] ?? 0,
                ]);
            }

            // 3. Re-calculate Totals (Redundant but safe if no items were created)
            $sale->calculateTotals();
        });

        return redirect()->route('sales.index')->with('success', 'Sale updated successfully.');
    }

    /* ============================================================
        DELETE — Remove Sale Completely
    ============================================================ */
    public function destroy(Sale $sale)
    {
        // SaleItem::deleted and SalePayment::deleted events will trigger $sale->calculateTotals()
        // and handle stock reversal. The final $sale->delete() will complete the transaction.
        DB::transaction(function () use ($sale) {
            $sale->items()->forceDelete();
            $sale->payments()->forceDelete();
            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }

    /* ============================================================
        PRINT INVOICE
    ============================================================ */
    public function printInvoice(Sale $sale)
    {
        $sale->load(['items.product', 'payments.paymentMethod', 'customer', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('sales.sale.invoice', compact('sale', 'setting'));
    }

    /* ============================================================
        PRINT RECEIPT
    ============================================================ */
    public function printReceipt(Sale $sale)
    {
        $sale->load(['items.product', 'payments.paymentMethod', 'customer', 'warehouse', 'user']);
        $setting = Setting::first();

        return view('sales.sale.receipt', compact('sale', 'setting'));
    }
}
