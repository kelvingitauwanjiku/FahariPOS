<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Permissions
        $this->middleware('role.permission:expense.manage')->only(['index', 'show']);
        $this->middleware('role.permission:expense.create')->only(['create', 'store']);
        $this->middleware('role.permission:expense.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:expense.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the expenses with KPIs
     */
    public function index()
    {
        $expenses = Expense::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // KPIs
        $kpis = [
            'total_expenses' => Expense::totalExpenses(),
            'total_paid'     => Expense::totalPaid(),
            'total_due'      => Expense::totalDue(),
            'pending_count'  => Expense::countPending(),
            'partial_count'  => Expense::countPartial(),
            'paid_count'     => Expense::countPaid(),
        ];

         $setting = Setting::first();

        return view('finance.expense.index', compact('expenses', 'kpis', 'setting'));
    }

    /**
     * Show the form for creating a new expense
     */
    public function create()
    {
        $categories = ExpenseCategory::all();
        $setting = Setting::first();

        return view('finance.expense.create', compact('categories', 'setting'));
    }

    /**
     * Store a newly created expense
     */
    public function store(Request $request)
    {
        // Dump all request data
        // dd($request->all());

        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount'              => 'required|numeric|min:0',
            'paid_amount'         => 'nullable|numeric|min:0',
            'payment_method'      => 'nullable|string|max:255',
            'notes'               => 'nullable|string|max:1000',
        ]);

        $validated['paid_amount'] = $validated['paid_amount'] ?? 0;
        $validated['due_amount']  = max($validated['amount'] - $validated['paid_amount'], 0);
        $validated['status']      = $validated['paid_amount'] >= $validated['amount'] ? 'paid' : ($validated['paid_amount'] > 0 ? 'partial' : 'pending');
        $validated['created_by']  = Auth::id();

        $expense = Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense created successfully!');
    }

    /**
     * Show the specific expense details
     */
    public function show(Expense $expense)
    {
        $expense->load('category', 'creator', 'updater');
        $setting = Setting::first();

        return view('finance.expense.show', compact('expense', 'setting'));
    }

    /**
     * Show the form for editing a specific expense
     */
    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::all();
        $setting = Setting::first();

        return view('finance.expense.edit', compact('expense', 'categories', 'setting'));
    }

    /**
     * Update a specific expense
     */
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount'              => 'required|numeric|min:0',
            'paid_amount'         => 'nullable|numeric|min:0',
            'payment_method'      => 'nullable|string|max:255',
            'notes'               => 'nullable|string|max:1000',
        ]);

        $validated['paid_amount'] = $validated['paid_amount'] ?? 0;
        $validated['due_amount']  = max($validated['amount'] - $validated['paid_amount'], 0);
        $validated['status']      = $validated['paid_amount'] >= $validated['amount'] ? 'paid' : ($validated['paid_amount'] > 0 ? 'partial' : 'pending');
        $validated['updated_by']  = Auth::id();

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully!');
    }

    /**
     * Delete a specific expense
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully!');
    }
}
