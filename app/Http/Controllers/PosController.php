<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    Category,
    Sale,
    SaleItem,
    SalePayment,
    Customer,
    Warehouse,
    Product,
    PaymentMethod,
    Setting
};

class PosController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:access-pos']);
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $from   = $request->query('from');
        $to     = $request->query('to');

        $sales = Sale::with(['customer', 'warehouse', 'user', 'items', 'payments'])
            ->when($search, fn($q) => $q->where('invoice_no', 'like', "%$search%"))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($from && $to, fn($q) => $q->whereBetween('sale_date', [$from, $to]))
            ->orderByDesc('sale_date')
            ->paginate(15);

        $setting = Setting::first();
        $customers = Customer::active()->get();
        $warehouses = Warehouse::active()->get();
        $products = Product::active()->get();
        $paymentMethods = PaymentMethod::active()->get();
        $categories = Category::active()->get();
        $heldSales = Sale::where('status', 'held')->get();

        $kpis = [
            'today_sales'      => Sale::whereDate('sale_date', today())->sum('total_amount'),
            'customer_count'   => Customer::count(),
            'gross_revenue'    => Sale::sum('total_amount'),
            'pending_payments' => Sale::where('status', 'draft')->sum('due_amount'),
        ];

        return view('sales.sale.pos.index', compact('sales', 'heldSales', 'search', 'status', 'from', 'to', 'setting', 'kpis', 'customers', 'warehouses', 'products', 'paymentMethods', 'categories'));
    }

    public function products(Request $request)
    {
        $query = Product::query()->active();

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                ->orWhere('barcode', $request->search);
        }

        return response()->json($query->limit(20)->get());
    }

    public function hold(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
        ]);

        $invoice_no = 'HOLD-' . time();

        $sale = Sale::create([
            'invoice_no'   => $invoice_no,
            'status'       => 'draft',
            'channel'      => 'pos',
            'sale_date'    => now(),
            'user_id'      => Auth::id(),
            'warehouse_id' => $request->warehouse_id,
        ]);

        foreach ($request->cart as $item) {
            $sale->items()->create([
                'product_id'    => $item['id'],
                'quantity'      => $item['qty'],
                'unit_price'    => $item['price'],
                'discount'      => $item['discount'] ?? 0,
                'discount_type' => 'fixed',
                'tax_amount'    => 0,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sale placed on HOLD successfully!',
        ]);
    }

    public function holdList()
    {
        return response()->json(
            Sale::where('status', 'draft')
                ->where('channel', 'pos')
                ->with('items.product')
                ->latest()
                ->get()
        );
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'cart'                      => 'required|array|min:1',
            'payment.amount'            => 'required|numeric|min:0.01',
            'payment.payment_method_id' => 'required|exists:payment_methods,id',
            'customer_id'               => 'nullable|exists:customers,id',
            'warehouse_id'              => 'required|exists:warehouses,id',
        ]);

        $sale = DB::transaction(function () use ($validated) {

            $invoice_no = 'POS-' . str_pad((Sale::max('id') ?? 0) + 1, 6, '0', STR_PAD_LEFT);

            $sale = Sale::create([
                'invoice_no'   => $invoice_no,
                'customer_id'  => $validated['customer_id'] ?? null,
                'warehouse_id' => $validated['warehouse_id'],
                'user_id'      => Auth::id(),
                'sale_date'    => now(),
                'status'       => 'completed',
                'channel'      => 'pos',
                'total_amount' => 0,
                'paid_amount'  => 0,
                'due_amount'   => 0,
            ]);

            foreach ($validated['cart'] as $item) {
                $sale->items()->create([
                    'product_id'    => $item['id'],
                    'quantity'      => $item['qty'],
                    'unit_price'    => $item['price'],
                    'discount'      => $item['discount'] ?? 0,
                    'discount_type' => 'fixed',
                    'tax_amount'    => 0,
                ]);
            }

            $sale->payments()->create([
                'amount'            => $validated['payment']['amount'],
                'payment_method_id' => $validated['payment']['payment_method_id'],
                'created_by'        => Auth::id(),
            ]);

            if (method_exists($sale, 'calculateTotals')) {
                $sale->calculateTotals();
            }

            if (method_exists($sale, 'deductStock')) {
                $sale->deductStock();
            }

            return $sale;
        });

        return response()->json([
            'success'      => true,
            'message'      => 'Sale completed successfully!',
            'redirectTo'   => route('sales.print-receipt', $sale->id),
        ]);
    }
}
