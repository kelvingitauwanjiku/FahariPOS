<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Setting;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');

        // Permissions middleware
        $this->middleware('role.permission:attendance.manage')->only(['index', 'show']);
        $this->middleware('role.permission:attendance.create')->only(['create', 'store']);
        $this->middleware('role.permission:attendance.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:attendance.delete')->only(['destroy']);
    }

    /**
     * Display a listing of attendance records with KPIs.
     */
    public function index()
    {
        // Fetch attendance with staff info, latest first
        $attendances = Attendance::with('staff')->orderBy('date', 'desc')->paginate(15);

        // KPIs
        $kpis = [
            'total_attendance' => Attendance::count(),
            'present' => Attendance::where('status', 'present')->count(),
            'absent' => Attendance::where('status', 'absent')->count(),
            'late' => Attendance::where('status', 'late')->count(),
            'leave' => Attendance::where('status', 'leave')->count(),
        ];

        $setting = Setting::first();

        return view('hrm.attendance.index', compact('attendances', 'kpis', 'setting'));
    }

    /**
     * Show the form for creating a new attendance record.
     */
    public function create()
    {
        $staffs = Staff::all();
        $setting = Setting::first();

        return view('hrm.attendance.create', compact('staffs', 'setting'));
    }

    /**
     * Store a newly created attendance record.
     */
    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'clock_in_time' => 'nullable|date_format:H:i',
            'clock_out_time' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,leave',
            'notes' => 'nullable|string',
        ]);

        Attendance::create(array_merge(
            $request->only([
                'staff_id',
                'date',
                'clock_in_time',
                'clock_out_time',
                'status',
                'notes'
            ]),
            ['created_by' => Auth::id()]
        ));

        return redirect()->route('attendance.index')->with('success', 'Attendance record created successfully.');
    }

    /**
     * Show a single attendance record.
     */
    public function show(Attendance $attendance)
    {
        $setting = Setting::first();

        return view('hrm.attendance.show', compact('attendance', 'setting'));
    }

    /**
     * Show the form for editing an attendance record.
     */
    public function edit(Attendance $attendance)
    {
        $staffs = Staff::all();
        $setting = Setting::first();

        return view('hrm.attendance.edit', compact('attendance', 'staffs', 'setting'));
    }

    /**
     * Update an attendance record.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'clock_in_time' => 'nullable|date_format:H:i',
            'clock_out_time' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,leave',
            'notes' => 'nullable|string',
        ]);

        $attendance->update(array_merge(
            $request->only([
                'staff_id',
                'date',
                'clock_in_time',
                'clock_out_time',
                'status',
                'notes'
            ]),
            ['updated_by' => Auth::id()]
        ));

        return redirect()->route('attendance.index')->with('success', 'Attendance record updated successfully.');
    }

    /**
     * Delete an attendance record.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendance.index')->with('success', 'Attendance record deleted successfully.');
    }

    /**
     * Show the QR Scanner Page.
     */
    public function scan()
    {
        $setting = Setting::first();
        // Adjust the view path if your blade is in a different folder
        return view('hrm.attendance.scan', compact('setting'));
    }

    /**
     * Handle the QR Scan Request via AJAX.
     */
    public function verifyScan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required'
        ]);

        // 1. Find the staff by their staff_code (which is stored in the QR)
        $staff = Staff::where('staff_code', $request->qr_code)->first();

        if (!$staff) {
            return response()->json(['success' => false, 'message' => 'Invalid ID Card. Staff not found.']);
        }

        $today = now()->toDateString();
        $currentTime = now()->toTimeString();

        // 2. Check if they already have a record for today
        $attendance = Attendance::where('staff_id', $staff->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            // ACTION: CLOCK IN
            Attendance::create([
                'staff_id' => $staff->id,
                'date' => $today,
                'clock_in_time' => $currentTime,
                'status' => 'present',
                'created_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Clock-in successful! Welcome, ' . $staff->first_name
            ]);
        }

        // 3. If they are already clocked in but haven't clocked out yet
        if (is_null($attendance->clock_out_time)) {
            $attendance->update([
                'clock_out_time' => $currentTime,
                'updated_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Clock-out successful! Goodbye, ' . $staff->first_name
            ]);
        }

        // 4. They have already clocked in and out today
        return response()->json([
            'success' => false,
            'message' => 'You have already completed your attendance for today.'
        ]);
    }
}
