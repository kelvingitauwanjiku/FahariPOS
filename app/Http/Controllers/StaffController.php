<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\Setting;
use App\Models\Appraisal;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Permissions middleware
        $this->middleware('role.permission:staff.manage')->only(['index', 'show']);
        $this->middleware('role.permission:staff.create')->only(['create', 'store']);
        $this->middleware('role.permission:staff.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:staff.delete')->only(['destroy']);
    }

    /**
     * Display a listing of staff with high-level KPIs.
     */
    public function index()
    {
        $staffs = Staff::with(['department', 'supervisor', 'role', 'user'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        $kpis = [
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('status', 'active')->count(),
            'inactive_staff' => Staff::where('status', 'inactive')->count(),
            'on_leave' => Staff::whereHas('leaves', function ($q) {
                $q->where('status', 'approved')->whereDate('start_date', '<=', now())->whereDate('end_date', '>=', now());
            })->count(),
        ];

        $setting = Setting::first();

        return view('hrm.staffs.index', compact('staffs', 'kpis', 'setting'));
    }

    public function create()
    {
        $departments = Department::all();
        $roles = Role::all();
        $supervisors = Staff::where('status', 'active')->get();
        $setting = Setting::first();

        return view('hrm.staffs.create', compact('departments', 'roles', 'supervisors', 'setting'));
    }

    /**
     * Advanced Store: Creates Staff and corresponding System User Login.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'staff_code'    => 'required|string|max:50|unique:staff,staff_code',
            'email'         => 'required|email|unique:staff,email|unique:users,email',
            'role_id'       => 'required|exists:roles,id',
            'department_id' => 'required|exists:departments,id',
            'status'        => 'required|in:active,inactive,suspended,terminated',
            'password'      => 'nullable|string|min:6|confirmed',
        ]);

        DB::beginTransaction();
        try {
            $password = $request->password ?? 'qwertyui';

            // 1. Create Login Account in Users Table
            $user = User::create([
                'name'     => $request->first_name . ' ' . $request->last_name,
                'email'    => $request->email,
                'password' => Hash::make($password),
                'role_id'  => $request->role_id,
                'status'   => $request->status === 'active' ? 1 : 0,
            ]);

            // 2. Create Staff Profile
            $data = $request->all();
            $data['user_id']    = $user->id; // Link to Login
            $data['password']   = Hash::make($password);
            $data['created_by'] = Auth::id();

            Staff::create($data);

            DB::commit();
            return redirect()->route('staffs.index')
                ->with('success', "Staff & Login Account synchronized. Access Password: $password");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Critical synchronization error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Staff Portfolio: The 360-degree Intelligence View.
     */
    public function show(Staff $staff)
    {
        $staff->load(['department', 'role', 'supervisor', 'user']);
        $setting = Setting::first();

        // Fetch Intelligence Data
        $latestAppraisal = Appraisal::where('staff_id', $staff->id)->latest()->first();
        $attendanceRate  = Attendance::where('staff_id', $staff->id)
            ->whereMonth('date', now()->month)
            ->where('status', 'present')
            ->count();

        // Count working days in month (simple version)
        $workingDays = now()->day;

        return view('hrm.staffs.show', compact('staff', 'setting', 'latestAppraisal', 'attendanceRate', 'workingDays'));
    }

    public function edit(Staff $staff)
    {
        $departments = Department::all();
        $role = Role::all();
        $supervisors = Staff::where('id', '!=', $staff->id)->get();
        $setting = Setting::first();

        return view('hrm.staffs.edit', compact('staff', 'departments', 'role', 'supervisors', 'setting'));
    }

    /**
     * Advanced Update: Syncs profile changes to User Login table.
     */
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:staff,email,' . $staff->id . '|unique:users,email,' . $staff->user_id,
            'role_id'    => 'required|exists:roles,id',
            'status'     => 'required',
        ]);

        DB::beginTransaction();
        try {
            // 1. Sync User Table
            $user = User::find($staff->user_id);
            if ($user) {
                $userUpdate = [
                    'name'    => $request->first_name . ' ' . $request->last_name,
                    'email'   => $request->email,
                    'role_id' => $request->role_id,
                    'status'  => $request->status === 'active' ? 1 : 0,
                ];
                if ($request->filled('password')) {
                    $userUpdate['password'] = Hash::make($request->password);
                }
                $user->update($userUpdate);
            }

            // 2. Update Staff Table
            $data = $request->all();
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }
            $data['updated_by'] = Auth::id();
            $staff->update($data);

            DB::commit();
            return redirect()->route('staffs.index')->with('success', 'Profile and Login credentials updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    public function destroy(Staff $staff)
    {
        DB::beginTransaction();
        try {
            // Delete login account first
            User::where('id', $staff->user_id)->delete();
            $staff->delete();

            DB::commit();
            return redirect()->route('staffs.index')->with('success', 'Staff and linked User account removed.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Delete failed.');
        }
    }

    public function printIDCard($id)
    {
        $staff = Staff::with(['department', 'role'])->findOrFail($id);
        return view('hrm.staffs.print-id', compact('staff'));
    }

    public function printBusinessCard($id)
    {
        $staff = Staff::with(['department'])->findOrFail($id);
        return view('hrm.staffs.print-business', compact('staff'));
    }
}
