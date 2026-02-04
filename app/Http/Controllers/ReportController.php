<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Staff;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\Appraisal;
use App\Models\Leave;
use App\Models\Department;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:report.sales'])->only(['sales', 'exportSalesPdf']);
        $this->middleware(['role.permission:report.inventory'])->only(['inventory', 'exportInventoryPdf']);
        $this->middleware(['role.permission:report.finance'])->only(['profitLoss', 'exportFinancePdf']);
        $this->middleware(['role.permission:report.staff'])->only(['staff']);
    }

    /**
     * Sales Analysis with Growth KPIs
     */
    public function sales(Request $request)
    {
        $start = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $end = $request->get('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data['total_revenue'] = Sale::whereBetween('created_at', [$start, $end])->sum('grand_total');
        $data['sales_count'] = Sale::whereBetween('created_at', [$start, $end])->count();
        $data['avg_order_value'] = $data['sales_count'] > 0 ? $data['total_revenue'] / $data['sales_count'] : 0;

        $daysDiff = Carbon::parse($start)->diffInDays(Carbon::parse($end));
        $prevStart = Carbon::parse($start)->subDays($daysDiff)->toDateString();
        $prevEnd = Carbon::parse($start)->subDay()->toDateString();

        $prevRevenue = Sale::whereBetween('created_at', [$prevStart, $prevEnd])->sum('grand_total');
        $data['revenue_growth'] = $prevRevenue > 0 ? (($data['total_revenue'] - $prevRevenue) / $prevRevenue) * 100 : 100;

        $data['sales_chart'] = Sale::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(grand_total) as total')
        )
        ->whereBetween('created_at', [$start, $end])
        ->groupBy('date')->orderBy('date', 'ASC')->get();

        $data['setting'] = Setting::first();

        if ($request->has('download_pdf')) {
            return $this->exportSalesPdf($data, $start, $end);
        }

        return view('reports.sales', $data);
    }

    /**
     * Inventory Valuation Logic
     */
    public function inventory()
    {
        $data['products'] = Product::with(['category', 'brand', 'warehouse'])->get();
        $data['total_value'] = Product::select(DB::raw('SUM(stock * purchase_price) as val'))->first()->val;
        $data['low_stock_count'] = Product::whereRaw('stock <= min_stock_level')->count();
        $data['setting'] = Setting::first();

        return view('reports.inventory', $data);
    }

    /**
     * Profit & Loss Statement
     */
    public function profitLoss(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $revenue = Sale::whereYear('created_at', $year)->sum('grand_total');
        $cogs = Purchase::whereYear('created_at', $year)->sum('grand_total');
        $opex = Expense::whereYear('created_at', $year)->sum('amount');
        // Include Payroll in Expenses
        $payrollExpense = Payroll::whereYear('payment_date', $year)->where('status', 'paid')->sum('net_salary');

        $total_expenses = $cogs + $opex + $payrollExpense;

        $data = [
            'year' => $year,
            'revenue' => $revenue,
            'cogs' => $cogs,
            'opex' => $opex,
            'payroll_expense' => $payrollExpense,
            'gross_profit' => $revenue - $cogs,
            'net_profit' => $revenue - $total_expenses,
            'net_margin' => $revenue > 0 ? (($revenue - $total_expenses) / $revenue) * 100 : 0,
            'setting' => Setting::first(),
        ];

        if ($request->has('download_pdf')) {
            $pdf = Pdf::loadView('reports.pdf.profit_loss', $data);
            return $pdf->download("P-L-Statement-{$year}.pdf");
        }

        return view('reports.profit_loss', $data);
    }

    /**
     * HRM Performance Intelligence Report
     */
    public function staff(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $fullDate = Carbon::createFromDate($year, $month, 1);

        // Workforce KPIs
        $data['total_staff'] = Staff::count();
        $data['active_staff'] = Staff::where('status', 'active')->count();

        // Attendance Rate Analysis
        $attendance = Attendance::whereMonth('date', $month)->whereYear('date', $year);
        $totalRecords = $attendance->count();
        $presentCount = $attendance->clone()->where('status', 'present')->count();
        $data['attendance_rate'] = $totalRecords > 0 ? ($presentCount / $totalRecords) * 100 : 0;

        // Financials: Payroll Burden
        $data['monthly_payroll'] = Payroll::whereMonth('start_date', $month)
            ->whereYear('start_date', $year)
            ->sum('net_salary');

        // Performance: Appraisal Intelligence
        $data['avg_performance'] = Appraisal::whereYear('review_date', $year)->avg('final_score') ?? 0;
        $data['top_performers'] = Appraisal::with('staff.department')
            ->whereYear('review_date', $year)
            ->orderBy('final_score', 'desc')
            ->take(5)
            ->get();

        // Absence Intelligence
        $data['on_leave_now'] = Leave::where('status', 'approved')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->count();

        // Departmental Breakdown
        $data['departments'] = Department::withCount('staffs')->get();

        $data['selected_month'] = $fullDate->format('F Y');
        $data['setting'] = Setting::first();

        return view('reports.staff', $data);
    }

    /**
     * PDF Export Methods
     */
    public function exportInventoryPdf()
    {
        $data['products'] = Product::with(['category', 'brand', 'warehouse'])->get();
        $data['total_value'] = Product::select(DB::raw('SUM(stock * purchase_price) as val'))->first()->val;
        $data['date'] = Carbon::now()->format('d M, Y');
        $data['setting'] = Setting::first();

        $pdf = Pdf::loadView('reports.pdf.inventory', $data)->setPaper('a4', 'landscape');
        return $pdf->download('Inventory-Valuation-Report.pdf');
    }

    private function exportSalesPdf($data, $start, $end)
    {
        $data['start'] = $start;
        $data['end'] = $end;
        $pdf = Pdf::loadView('reports.pdf.sales', $data);
        return $pdf->download("Sales-Report-{$start}-to-{$end}.pdf");
    }
}
