<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CurrencyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:currency.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:currency.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:currency.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:currency.delete'])->only(['destroy']);
    }

    /**
     * Display list of currencies with KPIs + search
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $currencies = Currency::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('code', 'LIKE', "%{$search}%")
                      ->orWhere('symbol', 'LIKE', "%{$search}%");
            })
            ->orderBy('name', 'ASC')
            ->paginate(15);

        $kpis = [
            'totalCurrencies'    => Currency::count(),
            'activeCurrencies'   => Currency::where('is_active', true)->count(),
            'inactiveCurrencies' => Currency::where('is_active', false)->count(),
        ];

         $setting = Setting::first();

        return view('inventory.currency.index', compact('currencies', 'search', 'kpis', 'setting'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $setting = Setting::first();

        return view('inventory.currency.create', compact('setting'));
    }

    /**
     * Store a new currency
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:currencies,name',
            'code'        => 'required|string|max:10|unique:currencies,code',
            'symbol'      => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        Currency::create([
            'name'       => $request->name,
            'code'       => Str::upper($request->code),
            'symbol'     => $request->symbol,
            'description'=> $request->description,
            'is_active'  => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('currencies.index')
            ->with('success', 'Currency created successfully!');
    }

    /**
     * Show single currency
     */
    public function show(Currency $currency)
    {
        $setting = Setting::first();

        return view('inventory.currency.show', compact('currency', 'setting'));
    }

    /**
     * Show edit form
     */
    public function edit(Currency $currency)
    {
        $setting = Setting::first();

        return view('inventory.currency.edit', compact('currency', 'setting'));
    }

    /**
     * Update a currency
     */
    public function update(Request $request, Currency $currency)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:currencies,name,' . $currency->id,
            'code'        => 'required|string|max:10|unique:currencies,code,' . $currency->id,
            'symbol'      => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        $currency->update([
            'name'       => $request->name,
            'code'       => Str::upper($request->code),
            'symbol'     => $request->symbol,
            'description'=> $request->description,
            'is_active'  => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('currencies.index')
            ->with('success', 'Currency updated successfully!');
    }

    /**
     * Delete a currency
     */
    public function destroy(Currency $currency)
    {
        $currency->delete();

        return redirect()->route('currencies.index')
            ->with('success', 'Currency deleted successfully!');
    }
}
