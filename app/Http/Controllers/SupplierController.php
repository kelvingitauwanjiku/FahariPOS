<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:supplier.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:supplier.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:supplier.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:supplier.delete'])->only(['destroy']);
    }

    // ------------------------------------------------------
    // INDEX - LIST SUPPLIERS WITH SEARCH & KPIs
    // ------------------------------------------------------
    public function index(Request $request)
    {
        $search = $request->query('search');

        $suppliers = Supplier::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('company_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // KPIs
        $total_suppliers = Supplier::count();
        $active_suppliers = Supplier::where('status', 'active')->count();
        $inactive_suppliers = Supplier::where('status', 'inactive')->count();
        $total_credit_balance = Supplier::sum('current_balance');

         $setting = Setting::first();

        return view('people.supplier.index', compact(
            'suppliers',
            'search',
            'total_suppliers',
            'active_suppliers',
            'inactive_suppliers',
            'total_credit_balance',
            'setting'
        ));
    }

    // ------------------------------------------------------
    // CREATE FORM
    // ------------------------------------------------------
    public function create()
    {
        $setting = Setting::first();

        return view('people.supplier.create', compact('setting'));
    }

    // ------------------------------------------------------
    // STORE NEW SUPPLIER
    // ------------------------------------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'        => 'nullable|string|max:50',
            'last_name'         => 'nullable|string|max:50',
            'company_name'      => 'nullable|string|max:100',
            'email'             => 'nullable|email|unique:suppliers,email',
            'phone'             => 'nullable|string|max:20',
            'alternate_phone'   => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:50',
            'state'             => 'nullable|string|max:50',
            'postal_code'       => 'nullable|string|max:20',
            'country'           => 'nullable|string|max:50',
            'status'            => 'required|in:active,inactive',
            'notes'             => 'nullable|string|max:1000',

            // Credit Fields
            'credit_limit'      => 'nullable|numeric|min:0',
            'current_balance'   => 'nullable|numeric',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['credit_remaining'] = $validated['credit_limit'] - ($validated['current_balance'] ?? 0);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully!');
    }

    // ------------------------------------------------------
    // SHOW SUPPLIER DETAILS + KPIs
    // ------------------------------------------------------
    public function show(Supplier $supplier)
    {
        $credit_usage_percent = $supplier->credit_limit > 0
            ? round(($supplier->current_balance / $supplier->credit_limit) * 100, 2)
            : 0;

        $status_flag = $supplier->current_balance > $supplier->credit_limit
            ? 'Over Credit Limit'
            : ($supplier->current_balance < 0
                ? 'Overpaid'
                : ($supplier->current_balance == 0
                    ? 'Zero Balance'
                    : 'Good Standing'));

        $setting = Setting::first();

        return view('people.supplier.show', compact(
            'supplier',
            'credit_usage_percent',
            'status_flag',
            'setting'
        ));
    }

    // ------------------------------------------------------
    // EDIT FORM
    // ------------------------------------------------------
    public function edit(Supplier $supplier)
    {
        $setting = Setting::first();

        return view('people.supplier.edit', compact('supplier', 'setting'));
    }

    // ------------------------------------------------------
    // UPDATE SUPPLIER
    // ------------------------------------------------------
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'first_name'        => 'nullable|string|max:50',
            'last_name'         => 'nullable|string|max:50',
            'company_name'      => 'nullable|string|max:100',
            'email'             => 'nullable|email|unique:suppliers,email,' . $supplier->id,
            'phone'             => 'nullable|string|max:20',
            'alternate_phone'   => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:50',
            'state'             => 'nullable|string|max:50',
            'postal_code'       => 'nullable|string|max:20',
            'country'           => 'nullable|string|max:50',
            'status'            => 'required|in:active,inactive',
            'notes'             => 'nullable|string|max:1000',

            // Credit Fields
            'credit_limit'      => 'nullable|numeric|min:0',
            'current_balance'   => 'nullable|numeric',
        ]);

        $validated['updated_by'] = Auth::id();
        $validated['credit_remaining'] = $validated['credit_limit'] - ($validated['current_balance'] ?? $supplier->current_balance);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully!');
    }

    // ------------------------------------------------------
    // DELETE SUPPLIER
    // ------------------------------------------------------
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully!');
    }
}
