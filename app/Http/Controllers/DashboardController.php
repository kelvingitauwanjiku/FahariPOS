<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\{DB, Cache, Auth};
use Carbon\Carbon;
use App\Models\{
    Sale, SaleReturn, Purchase, Expense, Customer, Supplier,
    Product, Setting, UserAuditLog, Warehouse, Staff,
    Attendance, Payroll, Leave, SaleItem, User
};

class DashboardController extends Controller
{
    protected $cacheTime = 300; // 5 Minutes cache for analytical data

    public function __construct()
    {
        $this->middleware(['auth', 'role.permission:dashboard.view']);
    }

    /**
     * The Main Entry Point
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        // Unique cache per role/warehouse to prevent data leakage
        $cacheKey = "ent_dash_v3_" . ($user->warehouse_id ?? 'global') . "_" . $user->role_id;

        $data = Cache::remember($cacheKey, $this->cacheTime, function () {
            return [
                'setting'      => Setting::first(),
                'financials'   => $this->getAdvancedFinancials(),
                'inventory'    => $this->getInventoryHealth(),
                'hr_summary'   => $this->getHRMPerformance(),
                'performance'  => $this->getAnalyticalTrends(),
                'rankings'     => $this->getBusinessRankings(),
                'security'     => $this->getSecurityPulse(),
            ];
        });

        // Live Operational Data (Not cached for immediate action)
        $data['operational_alerts'] = $this->getLiveAlerts();
        $data['recent_sales'] = Sale::with('customer:id,name')->latest()->take(8)->get();

        return view('dashboard', $data);
    }

    /**
     * 1. ADVANCED FINANCIALS
     * Calculates current month vs last month performance in ONE query.
     */
    private function getAdvancedFinancials(): array
    {
        $now = Carbon::now();
        $startOfCurrent = $now->copy()->startOfMonth()->toDateString();
        $startOfLast = $now->copy()->subMonth()->startOfMonth()->toDateString();
        $endOfLast = $now->copy()->subMonth()->endOfMonth()->toDateString();

        $stats = DB::table('sales')
            ->selectRaw("
                SUM(CASE WHEN sale_date >= '{$startOfCurrent}' THEN total_amount ELSE 0 END) as current_revenue,
                SUM(CASE WHEN sale_date BETWEEN '{$startOfLast}' AND '{$endOfLast}' THEN total_amount ELSE 0 END) as last_revenue,
                SUM(due_amount) as total_receivables
            ")
            ->where('status', 'completed')
            ->whereNull('deleted_at')
            ->first();

        $expenses = Expense::whereMonth('created_at', $now->month)->sum('amount');
        $returns = SaleReturn::whereMonth('created_at', $now->month)->sum('total_amount');

        $netRevenue = ($stats->current_revenue ?? 0) - $returns;
        $growth = ($stats->last_revenue ?? 0) > 0
            ? (($netRevenue - $stats->last_revenue) / $stats->last_revenue) * 100
            : 0;

        return [
            'revenue'         => (float) $netRevenue,
            'growth'          => round($growth, 1),
            'receivables'     => (float) ($stats->total_receivables ?? 0),
            'burn_rate'       => (float) $expenses,
            'cash_flow_ratio' => $stats->total_receivables > 0 ? round($netRevenue / $stats->total_receivables, 2) : 0
        ];
    }

    /**
     * 2. INVENTORY HEALTH
     */
    private function getInventoryHealth(): array
    {
        return [
            'total_value' => (float) Product::sum(DB::raw('stock * purchase_price')),
            'potential_profit' => (float) Product::sum(DB::raw('stock * (selling_price - purchase_price)')),
            'stock_status' => [
                'out'      => Product::where('stock', '<=', 0)->count(),
                'low'      => Product::whereColumn('stock', '<=', 'alert_quantity')->where('stock', '>', 0)->count(),
                'healthy'  => Product::whereColumn('stock', '>', 'alert_quantity')->count(),
            ],
            'warehouse_utilization' => Warehouse::withCount('products')->get()->map(fn($w) => [
                'name'    => $w->name,
                'count'   => $w->products_count,
                'percent' => $w->capacity > 0 ? round(($w->products_count / $w->capacity) * 100, 1) : 0
            ])
        ];
    }

    /**
     * 3. HRM PERFORMANCE
     */
    private function getHRMPerformance(): array
    {
        return [
            'total_staff'    => Staff::where('status', 'active')->count(),
            'present_today'  => Attendance::whereDate('date', today())->whereNotNull('clock_in_time')->count(),
            'pending_leaves' => Leave::where('status', 'pending')->count(),
        ];
    }

    /**
     * 4. ANALYTICAL TRENDS (Chart Data)
     * Provides data for the 30-day performance line chart.
     */
    private function getAnalyticalTrends(): array
    {
        $days = 30;
        $labels = [];
        $salesData = [];
        $purchaseData = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d M');
            $dates[] = $date;
        }

        $sales = Sale::where('sale_date', '>=', now()->subDays($days))
            ->selectRaw('DATE(sale_date) as date, SUM(total_amount) as total')
            ->groupBy('date')->pluck('total', 'date');

        $purchases = Purchase::where('purchase_date', '>=', now()->subDays($days))
            ->selectRaw('DATE(purchase_date) as date, SUM(total_amount) as total')
            ->groupBy('date')->pluck('total', 'date');

        foreach ($dates as $date) {
            $salesData[] = (float) ($sales[$date] ?? 0);
            $purchaseData[] = (float) ($purchases[$date] ?? 0);
        }

        return [
            'labels'    => $labels,
            'sales'     => $salesData,
            'purchases' => $purchaseData,
        ];
    }

    /**
     * 5. BUSINESS RANKINGS
     */
    private function getBusinessRankings(): array
    {
        return [
            'top_products' => SaleItem::select('product_id', DB::raw('SUM(quantity) as qty'))
                ->with('product:id,name')
                ->groupBy('product_id')->orderByDesc('qty')->take(5)->get(),
            'top_customers' => Sale::select('customer_id', DB::raw('SUM(total_amount) as spent'))
                ->with('customer:id,name')
                ->where('status', 'completed')->groupBy('customer_id')
                ->orderByDesc('spent')->take(5)->get(),
        ];
    }

    /**
     * 6. SECURITY PULSE
     */
    private function getSecurityPulse(): array
    {
        return [
            'active_users'  => User::where('is_online', true)->count(),
            'recent_audits' => UserAuditLog::with('user:id,name')->latest()->take(5)->get(),
            'threat_level'  => UserAuditLog::whereIn('event', ['failed_login', 'unauthorized'])
                ->where('created_at', '>=', now()->subHours(24))->count() > 10 ? 'High' : 'Low'
        ];
    }

    /**
     * 7. LIVE ALERTS
     */
    private function getLiveAlerts(): array
    {
        return [
            'low_stock'        => Product::whereColumn('stock', '<=', 'alert_quantity')->limit(5)->get(),
            'overdue_invoices' => Sale::where('due_amount', '>', 0)
                ->where('sale_date', '<', now()->subDays(30))->count()
        ];
    }
}
