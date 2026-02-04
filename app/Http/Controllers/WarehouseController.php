<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WarehouseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:warehouse.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:warehouse.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:warehouse.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:warehouse.delete'])->only(['destroy']);
    }

    public function index(Request $request)
    {
        $search = $request->query('search');

        $warehouses = Warehouse::query()
            ->when($search, fn($q) => $q->where('name', 'LIKE', "%{$search}%")
                                       ->orWhere('code', 'LIKE', "%{$search}%")
                                       ->orWhere('location', 'LIKE', "%{$search}%"))
            ->orderBy('name', 'ASC')
            ->paginate(15);

        $kpis = [
            'totalWarehouses' => Warehouse::count(),
            'activeWarehouses' => Warehouse::where('is_active', true)->count(),
            'inactiveWarehouses' => Warehouse::where('is_active', false)->count(),
        ];
         $setting = Setting::first();

        return view('inventory.warehouse.index', compact('warehouses', 'search', 'kpis', 'setting'));
    }

    public function create()
    {
        $setting = Setting::first();

        return view('inventory.warehouse.create', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:warehouses,name',
            'code' => 'required|string|max:50|unique:warehouses,code',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        Warehouse::create([
            'name' => $request->name,
            'code' => Str::upper($request->code),
            'location' => $request->location,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'is_active' => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('warehouses.index')->with('success', 'Warehouse created successfully!');
    }

    public function edit(Warehouse $warehouse)
    {
        $setting = Setting::first();

        return view('inventory.warehouse.edit', compact('warehouse', 'setting'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:warehouses,name,' . $warehouse->id,
            'code' => 'required|string|max:50|unique:warehouses,code,' . $warehouse->id,
            'location' => 'nullable|string',
            'description' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $warehouse->update([
            'name' => $request->name,
            'code' => Str::upper($request->code),
            'location' => $request->location,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'is_active' => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('warehouses.index')->with('success', 'Warehouse updated successfully!');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();

        return redirect()->route('warehouses.index')->with('success', 'Warehouse deleted successfully!');
    }

    public function show(Warehouse $warehouse)
    {
        $setting = Setting::first();

        return view('inventory.warehouse.show', compact('warehouse', 'setting'));
    }
}
