<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:customer.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:customer.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:customer.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:customer.delete'])->only(['destroy']);
    }

    // ------------------------------------------------------
    // INDEX - LIST CUSTOMERS WITH SEARCH & KPIs
    // ------------------------------------------------------
    public function index(Request $request)
    {
        $search = $request->query('search');

        $customers = Customer::query()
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

        $total_customers = Customer::count();
        $active_customers = Customer::where('status', 'active')->count();
        $inactive_customers = Customer::where('status', 'inactive')->count();
        $total_credit_balance = Customer::sum('current_balance');

         $setting = Setting::first();


        return view('people.customer.index', compact('customers', 'setting', 'search', 'total_customers', 'active_customers', 'inactive_customers', 'total_credit_balance'));
    }

    // ------------------------------------------------------
    // CREATE FORM
    // ------------------------------------------------------
    public function create()
    {
        $setting = Setting::first();

        return view('people.customer.create', compact('setting'));
    }

    // ------------------------------------------------------
    // STORE NEW CUSTOMER
    // ------------------------------------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'        => 'nullable|string|max:50',
            'last_name'         => 'nullable|string|max:50',
            'company_name'      => 'nullable|string|max:100',
            'email'             => 'nullable|email|unique:customers,email',
            'phone'             => 'nullable|string|max:20',
            'alternate_phone'   => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:50',
            'state'             => 'nullable|string|max:50',
            'postal_code'       => 'nullable|string|max:20',
            'country'           => 'nullable|string|max:50',
            'status'            => 'required|in:active,inactive',
            'notes'             => 'nullable|string|max:1000',

            // NEW FIELDS
            'credit_limit'      => 'nullable|numeric|min:0',
            'current_balance'   => 'nullable|numeric', // Can be negative for overpaid
        ]);

        $validated['created_by'] = Auth::id();
        $validated['credit_remaining'] = $validated['credit_limit'] - ($validated['current_balance'] ?? 0);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully!');
    }

    // ------------------------------------------------------
    // SHOW CUSTOMER DETAILS + KPIs
    // ------------------------------------------------------
    public function show(Customer $customer)
    {
        $setting = Setting::first();

        // KPIs Auto Calculation
        $credit_usage_percent = $customer->credit_limit > 0
            ? round(($customer->current_balance / $customer->credit_limit) * 100, 2)
            : 0;

        $status_flag =
            $customer->current_balance > $customer->credit_limit ? 'Over Credit Limit' : ($customer->current_balance < 0 ? 'Overpaid' : ($customer->current_balance == 0 ? 'Zero Balance' : 'Good Standing'));

        return view('people.customer.show', compact(
            'customer',
            'setting',
            'credit_usage_percent',
            'status_flag'
        ));
    }

    // ------------------------------------------------------
    // EDIT FORM
    // ------------------------------------------------------
    public function edit(Customer $customer)
    {
        $setting = Setting::first();

        return view('people.customer.edit', compact('customer', 'setting'));
    }

    // ------------------------------------------------------
    // UPDATE CUSTOMER
    // ------------------------------------------------------
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'first_name'        => 'nullable|string|max:50',
            'last_name'         => 'nullable|string|max:50',
            'company_name'      => 'nullable|string|max:100',
            'email'             => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone'             => 'nullable|string|max:20',
            'alternate_phone'   => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:50',
            'state'             => 'nullable|string|max:50',
            'postal_code'       => 'nullable|string|max:20',
            'country'           => 'nullable|string|max:50',
            'status'            => 'required|in:active,inactive',
            'notes'             => 'nullable|string|max:1000',

            // CREDIT FIELDS
            'credit_limit'      => 'nullable|numeric|min:0',
            'current_balance'   => 'nullable|numeric',
        ]);

        $validated['updated_by'] = Auth::id();

        // Auto compute credit remaining
        $validated['credit_remaining'] =
            $validated['credit_limit'] - ($validated['current_balance'] ?? $customer->current_balance);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    // ------------------------------------------------------
    // DELETE CUSTOMER
    // ------------------------------------------------------
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully!');
    }
}
