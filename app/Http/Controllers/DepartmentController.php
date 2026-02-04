<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Setting;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');

        // Permissions middleware
        $this->middleware('role.permission:department.manage')->only(['index', 'show']);
        $this->middleware('role.permission:department.create')->only(['create', 'store']);
        $this->middleware('role.permission:department.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:department.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the departments with KPIs.
     */
    public function index()
    {
        // departments for listing (with relations)
        $departments = Department::with(['parent', 'manager', 'staffs'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        // KPIs used by your blade
        $kpis = [
            'total_departments' => Department::count(),
            'total_staff'       => Staff::count(),
            'active_staff'      => Staff::where('status', 'active')->count(),
            'inactive_staff'    => Staff::where('status', 'inactive')->count(),
        ];

         $setting = Setting::first();

        return view('hrm.departments.index', compact('departments', 'kpis', 'setting'));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        $departments = Department::all();
        $staff = Staff::all(); // Manager List
        $setting = Setting::first();

        return view('hrm.departments.create', compact('departments', 'staff', 'setting'));
    }

    /**
     * Store a newly created department in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:255|unique:departments,code',
            'description'=> 'nullable|string',
            'parent_id'  => 'nullable|exists:departments,id',
            'manager_id' => 'nullable|exists:staff,id',
            'status'     => 'required|in:active,inactive,archived',
            'location'   => 'nullable|string|max:255',
            'budget'     => 'nullable|numeric',
            'notes'      => 'nullable|string',
        ]);

        Department::create([
            'name'       => $request->name,
            'code'       => $request->code,
            'description'=> $request->description,
            'parent_id'  => $request->parent_id,
            'manager_id' => $request->manager_id,
            'status'     => $request->status,
            'location'   => $request->location,
            'budget'     => $request->budget,
            'notes'      => $request->notes,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Display a specific department.
     */
    public function show(Department $department)
    {
        $setting = Setting::first();
        // KPI values for a single department
        $staffCount = Staff::where('department_id', $department->id)->count();
        $activeStaff = Staff::where('department_id', $department->id)
                            ->where('status', 'active')
                            ->count();

        $kpis = [
            'total_staff'   => $staffCount,
            'active_staff'  => $activeStaff,
            'budget'        => $department->budget,
            'status'        => $department->status,
        ];

        return view('hrm.departments.show', compact('department', 'kpis', 'setting'));
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department)
    {
        $departments = Department::where('id', '!=', $department->id)->get();
        $staff = Staff::all();
        $setting = Setting::first();

        return view('hrm.departments.edit', compact('department', 'departments', 'staff', 'setting'));
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|max:255|unique:departments,code,' . $department->id,
            'description'=> 'nullable|string',
            'parent_id'  => 'nullable|exists:departments,id',
            'manager_id' => 'nullable|exists:staff,id',
            'status'     => 'required|in:active,inactive,archived',
            'location'   => 'nullable|string|max:255',
            'budget'     => 'nullable|numeric',
            'notes'      => 'nullable|string',
        ]);

        $department->update([
            'name'       => $request->name,
            'code'       => $request->code,
            'description'=> $request->description,
            'parent_id'  => $request->parent_id,
            'manager_id' => $request->manager_id,
            'status'     => $request->status,
            'location'   => $request->location,
            'budget'     => $request->budget,
            'notes'      => $request->notes,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
