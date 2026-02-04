<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UnitController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:unit.manage'])->only(['index', 'show']);
        $this->middleware(['role.permission:unit.create'])->only(['create', 'store']);
        $this->middleware(['role.permission:unit.edit'])->only(['edit', 'update']);
        $this->middleware(['role.permission:unit.delete'])->only(['destroy']);
    }

    /**
     * Display list of units with KPIs + search
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $units = Unit::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('slug', 'LIKE', "%{$search}%")
                      ->orWhere('symbol', 'LIKE', "%{$search}%");
            })
            ->orderBy('name', 'ASC')
            ->paginate(15);

        $kpis = [
            'totalUnits'    => Unit::count(),
            'activeUnits'   => Unit::where('is_active', true)->count(),
            'inactiveUnits' => Unit::where('is_active', false)->count(),
        ];
         $setting = Setting::first();

        return view('inventory.unit.index', compact('units', 'search', 'kpis', 'setting'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $setting = Setting::first();

        return view('inventory.unit.create', compact('setting'));
    }

    /**
     * Store a new unit
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:units,name',
            'symbol'      => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        Unit::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'symbol'     => $request->symbol,
            'description'=> $request->description,
            'is_active'  => $request->boolean('is_active'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Unit created successfully!');
    }

    /**
     * Show single unit
     */
    public function show(Unit $unit)
    {
        $setting = Setting::first();

        return view('inventory.unit.show', compact('unit', 'setting'));
    }

    /**
     * Show edit form
     */
    public function edit(Unit $unit)
    {
        $setting = Setting::first();

        return view('inventory.unit.edit', compact('unit', 'setting'));
    }

    /**
     * Update a unit
     */
    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:units,name,' . $unit->id,
            'symbol'      => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        $unit->update([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'symbol'     => $request->symbol,
            'description'=> $request->description,
            'is_active'  => $request->boolean('is_active'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Unit updated successfully!');
    }

    /**
     * Delete a unit
     */
    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('units.index')
            ->with('success', 'Unit deleted successfully!');
    }
}
