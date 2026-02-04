<?php

namespace App\Http\Controllers;

use App\Models\Barcode;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarcodeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:barcode.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:barcode.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:barcode.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:barcode.delete'])->only(['destroy']);
    }

    /**
     * Display list with KPIs and search
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $barcodes = Barcode::query()
            ->when($search, fn($q) => $q->where('code', 'LIKE', "%{$search}%")
                                       ->orWhere('type', 'LIKE', "%{$search}%"))
            ->orderBy('id', 'DESC')
            ->paginate(15);

        $kpis = [
            'totalBarcodes' => Barcode::count(),
            'activeBarcodes' => Barcode::where('is_active', true)->count(),
            'inactiveBarcodes' => Barcode::where('is_active', false)->count(),
        ];

         $setting = Setting::first();

        return view('inventory.barcode.index', compact('barcodes', 'search', 'kpis', 'setting'));
    }

    /**
     * Show create page
     */
    public function create()
    {
        $setting = Setting::first();

        return view('inventory.barcode.create', compact('setting'));
    }

    /**
     * Store barcode
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:100|unique:barcodes,code',
            'type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        Barcode::create([
            'code' => $request->code,
            'type' => $request->type,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('barcodes.index')
                         ->with('success', 'Barcode created successfully!');
    }

    /**
     * Show edit page
     */
    public function edit(Barcode $barcode)
    {
        $setting = Setting::first();

        return view('inventory.barcode.edit', compact('barcode', 'setting'));
    }

    /**
     * Update barcode
     */
    public function update(Request $request, Barcode $barcode)
    {
        $request->validate([
            'code' => 'required|string|max:100|unique:barcodes,code,' . $barcode->id,
            'type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $barcode->update([
            'code' => $request->code,
            'type' => $request->type,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('barcodes.index')
                         ->with('success', 'Barcode updated successfully!');
    }

    /**
     * Delete barcode
     */
    public function destroy(Barcode $barcode)
    {
        $barcode->delete();

        return redirect()->route('barcodes.index')
                         ->with('success', 'Barcode deleted successfully!');
    }

    /**
     * Show single barcode
     */
    public function show(Barcode $barcode)
    {
        $setting = Setting::first();

        return view('inventory.barcode.show', compact('barcode', 'setting'));
    }
}
