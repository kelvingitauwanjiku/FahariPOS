<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Setting;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\StaffPayslipMail;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
// use App\Services\EtimsService; // You will create this service next

class PayrollAdvancedController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.permission:payroll.manage')->only(['index', 'show', 'receipt', 'bulkEmail', 'downloadPdf']);
        $this->middleware('role.permission:payroll.create')->only(['create', 'store']);
        $this->middleware('role.permission:payroll.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:payroll.delete')->only(['destroy']);
    }

    /**
     * PRIVATE HELPER: Progressive Tax Engine (PAYE)
     * Aligned with KRA/eTIMS standard brackets
     */
    private function calculateTax($gross_salary)
    {
        $tax = 0;
        $remaining = $gross_salary;

        // KRA Standard Brackets Example:
        // First 24,000 @ 10%
        // Next 8,333 @ 25%
        // Above 32,333 @ 30%

        if ($remaining > 32333) {
            $tax += ($remaining - 32333) * 0.30;
            $remaining = 32333;
        }
        if ($remaining > 24000) {
            $tax += ($remaining - 24000) * 0.25;
            $remaining = 24000;
        }
        $tax += $remaining * 0.10;

        // Apply Personal Relief (KRA standard is approx 2,400)
        $personal_relief = 2400;
        $tax = ($tax > $personal_relief) ? ($tax - $personal_relief) : 0;

        return round($tax, 2);
    }

    public function index()
    {
        $setting = Setting::first();
        $payrolls = Payroll::with(['staff', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $kpis = [
            'total_payrolls' => Payroll::count(),
            'paid'           => Payroll::where('status', 'paid')->count(),
            'pending'        => Payroll::where('status', 'pending')->count(),
            'partial'        => Payroll::where('status', 'partial')->count(),
        ];

        $stats = [
            ['label' => 'Total Payrolls', 'value' => $kpis['total_payrolls'], 'icon' => 'bx-wallet', 'bg' => '#e0e7ff', 'text' => '#4f46e5'],
            ['label' => 'Paid Records', 'value' => $kpis['paid'], 'icon' => 'bx-check-double', 'bg' => '#d1fae5', 'text' => '#059669'],
            ['label' => 'Partial Payments', 'value' => $kpis['partial'], 'icon' => 'bx-pie-chart-alt', 'bg' => '#ffedd5', 'text' => '#ea580c'],
            ['label' => 'Pending Action', 'value' => $kpis['pending'], 'icon' => 'bx-time-five', 'bg' => '#fee2e2', 'text' => '#dc2626']
        ];

        return view('hrm.payroll.index', compact('payrolls', 'kpis', 'setting', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id'     => 'required|exists:staff,id',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'basic_salary' => 'required|numeric|min:0',
            'allowances'   => 'nullable|numeric|min:0',
            'status'       => 'required|in:pending,paid,partial',
            'payment_date' => 'nullable|date',
        ]);

        $gross_salary = $request->basic_salary + ($request->allowances ?? 0);
        $automated_tax = $this->calculateTax($gross_salary);
        $net_salary = $gross_salary - $automated_tax;

        /**
         * eTIMS INTEGRATION POINT
         * Here we would call the EtimsService to transmit this to KRA
         * $etimsData = $etimsService->transmitPayroll($request->all(), $automated_tax);
         */

        $payroll = Payroll::create([
            'staff_id'     => $request->staff_id,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'basic_salary' => $request->basic_salary,
            'allowances'   => $request->allowances ?? 0,
            'deductions'   => $automated_tax,
            'net_salary'   => $net_salary,
            'status'       => $request->status,
            'payment_date' => $request->payment_date,
            'created_by'   => Auth::id(),
            // eTIMS Fields (Ensure these are in your migration)
            'etims_cu_number' => 'WAITING_SYNC', // Placeholder
            'etims_qr_code'   => null,
        ]);

        return redirect()->route('payroll.index')->with('success', 'Payroll authorized and queued for eTIMS validation.');
    }

    public function receipt(Payroll $payroll)
    {
        $setting = Setting::first();
        $payroll->load('staff');
        $ytd = $this->getYtdTotals($payroll);

        // This view must now include the eTIMS QR and Control Number
        return view('hrm.payroll.receipt', [
            'payroll' => $payroll,
            'setting' => $setting,
            'ytd_gross' => $ytd->gross ?? 0,
            'ytd_deductions' => $ytd->deductions ?? 0,
            'ytd_net' => $ytd->net ?? 0
        ]);
    }

    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'basic_salary' => 'required|numeric|min:0',
            'allowances'   => 'nullable|numeric|min:0',
            'status'       => 'required|in:pending,paid,partial',
            'payment_date' => 'nullable|date',
            'notes'        => 'nullable|string|max:500'
        ]);

        $gross_salary = $request->basic_salary + ($request->allowances ?? 0);
        $automated_tax = $this->calculateTax($gross_salary);
        $net_salary = $gross_salary - $automated_tax;

        $payroll->update([
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'basic_salary' => $request->basic_salary,
            'allowances'   => $request->allowances ?? 0,
            'deductions'   => $automated_tax,
            'net_salary'   => $net_salary,
            'status'       => $request->status,
            'payment_date' => $request->payment_date,
            'notes'        => $request->notes,
            'updated_by'   => Auth::id(),
        ]);

        return redirect()->route('payroll.index')->with('success', 'Payroll updated and tax recalculated.');
    }

    public function downloadPdf(Payroll $payroll)
    {
        $setting = Setting::first();
        $payroll->load('staff');
        $ytd = $this->getYtdTotals($payroll);

        $pdf = Pdf::loadView('hrm.payroll.pdf_template', compact('payroll', 'setting', 'ytd'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Payslip-'.$payroll->staff->full_name.'-'.$payroll->start_date->format('MY').'.pdf');
    }

    public function bulkEmail(Request $request)
    {
        $payrollIds = $request->input('payroll_ids', []);
        if (empty($payrollIds)) {
            return back()->with('error', 'No payroll records selected.');
        }

        $payrolls = Payroll::with('staff')->whereIn('id', $payrollIds)->get();
        $count = 0;
        foreach ($payrolls as $payroll) {
            if ($payroll->staff && $payroll->staff->email) {
                Mail::to($payroll->staff->email)->send(new StaffPayslipMail($payroll));
                $count++;
            }
        }
        return back()->with('success', "Fiscal dispatch complete: $count payslips emailed.");
    }

    private function getYtdTotals(Payroll $payroll)
    {
        $yearStart = Carbon::parse($payroll->start_date)->startOfYear();
        $payDate = Carbon::parse($payroll->start_date)->endOfMonth();

        return Payroll::where('staff_id', $payroll->staff_id)
            ->whereBetween('start_date', [$yearStart, $payDate])
            ->selectRaw('SUM(basic_salary + allowances) as gross, SUM(deductions) as deductions, SUM(net_salary) as net')
            ->first();
    }

    public function show(Payroll $payroll)
    {
        $setting = Setting::first();
        $payroll->load(['staff.department', 'user']);
        $ytd = $this->getYtdTotals($payroll)->net ?? 0;
        return view('hrm.payroll.show', compact('payroll', 'setting', 'ytd'));
    }

    public function edit(Payroll $payroll)
    {
        $setting = Setting::first();
        $payroll->load('staff');
        return view('hrm.payroll.edit', compact('payroll', 'setting'));
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return redirect()->route('payroll.index')->with('success', 'Record purged.');
    }
}
