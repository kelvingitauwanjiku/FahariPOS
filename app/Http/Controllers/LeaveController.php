<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Permissions middleware
        $this->middleware('role.permission:leave.manage')->only(['index', 'show']);
        $this->middleware('role.permission:leave.create')->only(['create', 'store']);
        $this->middleware('role.permission:leave.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:leave.delete')->only(['destroy']);
    }

    /**
     * Display a listing of leaves with Intelligence KPIs.
     */
    public function index()
    {
        $setting = Setting::first();

        // Eager load for performance
        $leaves = Leave::with(['staff', 'approvedByUser'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $kpis = [
            'total_leaves' => Leave::count(),
            'pending'      => Leave::where('status', 'pending')->count(),
            'approved'     => Leave::where('status', 'approved')->count(),
            'rejected'     => Leave::where('status', 'rejected')->count(),
        ];

        return view('hrm.leaves.index', compact('leaves', 'kpis', 'setting'));
    }

    /**
     * Show the form for creating a new leave.
     */
    public function create()
    {
        $staffs = Staff::where('status', 'active')->get(); // Only active staff
        $users = User::all(); // Potential approvers
        $setting = Setting::first();

        return view('hrm.leaves.create', compact('staffs', 'users', 'setting'));
    }

    /**
     * Store a newly created leave in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'staff_id'   => 'required|exists:staff,id',
            'type'       => 'required|string|in:annual,sick,casual,unpaid',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string|max:1000',
            'status'     => 'required|in:pending,approved,rejected',
        ]);

        // Intelligence: Backend date difference calculation
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $total_days = $start->diffInDays($end) + 1;

        Leave::create([
            'staff_id'    => $request->staff_id,
            'type'        => $request->type,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'total_days'  => $total_days,
            'reason'      => $request->reason,
            'status'      => $request->status,
            'approved_by' => ($request->status === 'approved') ? ($request->approved_by ?? Auth::id()) : null,
            'comments'    => $request->comments,
        ]);

        return redirect()->route('leave.index')->with('success', 'Leave record authorized and committed to ledger.');
    }

    /**
     * Show a single leave record with Audit Trail.
     */
    public function show(Leave $leave)
    {
        $leave->load(['staff', 'approvedByUser']);
        $setting = Setting::first();

        return view('hrm.leaves.show', compact('leave', 'setting'));
    }

    /**
     * Show the form for editing a leave record.
     */
    public function edit(Leave $leave)
    {
        $staffs = Staff::all();
        $setting = Setting::first();
        $users = User::select('id', 'name')->get();

        return view('hrm.leaves.edit', compact('leave', 'staffs', 'setting', 'users'));
    }

    /**
     * Update a leave record with recalculated duration.
     */
    public function update(Request $request, Leave $leave)
    {
        $request->validate([
            'type'       => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|in:pending,approved,rejected',
            'reason'     => 'nullable|string',
            'comments'   => 'nullable|string',
        ]);

        // Recalculate duration in case dates were changed
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $total_days = $start->diffInDays($end) + 1;

        $leave->update([
            'type'        => $request->type,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'total_days'  => $total_days,
            'status'      => $request->status,
            'reason'      => $request->reason,
            'comments'    => $request->comments,
            // Automatically assign current user as approver if status moves to approved
            'approved_by' => ($request->status === 'approved') ? ($request->approved_by ?? Auth::id()) : null,
        ]);

        return redirect()->route('leave.index')->with('success', 'Leave ledger entry updated successfully.');
    }

    /**
     * Purge a leave record.
     */
    public function destroy(Leave $leave)
    {
        $leave->delete();
        return redirect()->route('leave.index')->with('success', 'Record purged from absence ledger.');
    }
}
