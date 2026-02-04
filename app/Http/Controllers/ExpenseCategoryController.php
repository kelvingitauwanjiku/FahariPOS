<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Models\Expense;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Permissions middleware
        $this->middleware('role.permission:expense-category.manage')->only(['index', 'show']);
        $this->middleware('role.permission:expense-category.create')->only(['create', 'store']);
        $this->middleware('role.permission:expense-category.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:expense-category.delete')->only(['destroy']);
    }

    /**
     * Display a listing of expense categories with KPIs.
     */
    public function index()
    {
        $categories = ExpenseCategory::orderBy('id', 'desc')->paginate(20);

        // KPIs
        $kpis = [
            'total_categories'   => ExpenseCategory::count(),
            'active_categories'  => ExpenseCategory::where('status', 'active')->count(),
            'inactive_categories'=> ExpenseCategory::where('status', 'inactive')->count(),
            'total_expenses'     => Expense::count(),
        ];

         $setting = Setting::first();

        return view('finance.expenseCategory.index', compact('categories', 'kpis', 'setting'));
    }

    /**
     * Show the form for creating a new expense category.
     */
    public function create()
    {
        $setting = Setting::first();

        return view('finance.expenseCategory.create', compact('setting'));
    }

    /**
     * Store a newly created expense category in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:expense_categories,name',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        ExpenseCategory::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->status,
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Expense category created successfully.');
    }

    /**
     * Display a single expense category.
     */
    public function show(ExpenseCategory $expenseCategory)
    {
        $setting = Setting::first();

        $expenses_count = Expense::where('expense_category_id', $expenseCategory->id)->count();
        $total_amount = Expense::where('expense_category_id', $expenseCategory->id)->sum('amount');

        $kpis = [
            'total_expenses' => $expenses_count,
            'total_amount'   => $total_amount,
            'status'         => $expenseCategory->status,
            'created_at'     => $expenseCategory->created_at,
        ];

        return view('finance.expenseCategory.show', compact('expenseCategory', 'kpis', 'setting'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        $setting = Setting::first();

        return view('finance.expenseCategory.edit', compact('expenseCategory', 'setting'));
    }

    /**
     * Update the specified expense category.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:expense_categories,name,' . $expenseCategory->id,
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $expenseCategory->update([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->status,
            'updated_by'  => Auth::id(),
        ]);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Expense category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')
            ->with('success', 'Expense category deleted successfully.');
    }
}
