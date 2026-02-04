<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ optional($setting)->company_logo ? asset('storage/' . $setting->company_logo) : asset('assets/images/logo-icon.png') }}"
                class="logo-icon" alt="Company Logo">
        </div>
        <div>
            <h4 class="logo-text">{{ $setting->company_name ?? 'Transacta' }}</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class='bx bx-arrow-to-left'></i>
        </div>
    </div>

    @php
        // Helper to check active state
        if (!function_exists('isActiveRoute')) {
            function isActiveRoute($routes) {
                $routes = is_array($routes) ? $routes : [$routes];
                return collect($routes)->contains(fn($route) => request()->routeIs($route)) ? 'mm-active' : '';
            }
        }

        // Helper to check submenu open state
        if (!function_exists('isSubmenuOpen')) {
            function isSubmenuOpen($routes) {
                $routes = is_array($routes) ? $routes : [$routes];
                return collect($routes)->contains(fn($route) => request()->routeIs($route)) ? 'mm-show' : '';
            }
        }

        // Real-time actionable badges
        $pendingSales = \App\Models\Sale::where('payment_status', 'pending')->count();
        $lowStock = \App\Models\Product::whereColumn('stock', '<=', 'alert_quantity')->count();
        $pendingLeaves = \App\Models\Leave::where('status', 'pending')->count();
        $unpaidExpenses = \App\Models\Expense::where('status', 'unpaid')->count();
    @endphp

    <ul class="metismenu" id="menu">

        {{-- MAIN --}}
        <li class="menu-label">Main</li>
        @if (auth()->user()->hasPermission('dashboard.view'))
            <li class="{{ isActiveRoute('dashboard') }}">
                <a href="{{ route('dashboard') }}">
                    <div class="parent-icon"><i class="bx bx-home-circle"></i></div>
                    <div class="menu-title">Dashboard</div>
                </a>
            </li>
        @endif

        @if (auth()->user()->hasPermission('access-pos'))
            <li class="{{ isActiveRoute('pos.*') }}">
                <a href="{{ route('pos.index') }}">
                    <div class="parent-icon"><i class="bx bx-desktop"></i></div>
                    <div class="menu-title">POS Terminal</div>
                </a>
            </li>
        @endif

        {{-- HUMAN RESOURCES --}}
        @php
            $hrmRoutes = ['departments.*', 'role-permissions.*', 'staffs.*', 'attendance.*', 'payroll.*', 'leave.*', 'appraisal.*'];
            $hasHrmAccess = auth()->user()->hasAnyPermission(['department.manage', 'role_permissions.manage', 'staff.manage', 'attendance.manage', 'payroll.manage', 'leave.manage', 'appraisal.manage']);
        @endphp
        @if ($hasHrmAccess)
            <li class="menu-label">Human Resources</li>
            <li class="{{ isSubmenuOpen($hrmRoutes) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class="bx bx-group"></i></div>
                    <div class="menu-title">HRM</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen($hrmRoutes) }}">
                    @if (auth()->user()->hasPermission('department.manage'))
                        <li class="{{ isActiveRoute('departments.*') }}"><a href="{{ route('departments.index') }}">Departments</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('role_permissions.manage'))
                        <li class="{{ isActiveRoute('role-permissions.*') }}"><a href="{{ route('role-permissions.index') }}">Roles & Permissions</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('staff.manage'))
                        <li class="{{ isActiveRoute('staffs.*') }}"><a href="{{ route('staffs.index') }}">Staff Members</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('attendance.manage'))
                        <li class="{{ isActiveRoute('attendance.*') }}"><a href="{{ route('attendance.index') }}">Attendance</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('payroll.manage'))
                        <li class="{{ isActiveRoute('payroll.*') }}"><a href="{{ route('payroll.index') }}">Payroll</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('appraisal.manage'))
                        <li class="{{ isActiveRoute('appraisal.*') }}"><a href="{{ route('appraisal.index') }}">Appraisal</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('leave.manage'))
                        <li class="{{ isActiveRoute('leave.*') }}">
                            <a href="{{ route('leave.index') }}">Leave Requests
                                @if ($pendingLeaves > 0) <span class="badge bg-danger ms-1">{{ $pendingLeaves }}</span> @endif
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        @endif

        {{-- INVENTORY --}}
        @php
            $inventoryRoutes = ['products.*', 'brands.*', 'categories.*', 'units.*', 'warehouses.*', 'stock-counts.*', 'product-adjustments.*'];
        @endphp
        @if (auth()->user()->hasPermission('product.manage'))
            <li class="menu-label">Inventory</li>
            <li class="{{ isSubmenuOpen($inventoryRoutes) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class="bx bx-box"></i></div>
                    <div class="menu-title">Warehouse</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen($inventoryRoutes) }}">
                    <li class="{{ isActiveRoute('products.*') }}">
                        <a href="{{ route('products.index') }}">Product List
                            @if ($lowStock > 0) <span class="badge bg-warning text-dark ms-1">{{ $lowStock }}</span> @endif
                        </a>
                    </li>
                    <li class="{{ isActiveRoute('product-adjustments.*') }}"><a href="{{ route('product-adjustments.index') }}">Adjustments</a></li>
                    <li class="{{ isActiveRoute('stock-counts.*') }}"><a href="{{ route('stock-counts.index') }}">Stock Count</a></li>
                    <li class="{{ isActiveRoute('warehouses.*') }}"><a href="{{ route('warehouses.index') }}">Warehouses</a></li>
                    <li class="{{ isActiveRoute('categories.*') }}"><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li class="{{ isActiveRoute('brands.*') }}"><a href="{{ route('brands.index') }}">Brands</a></li>
                    <li class="{{ isActiveRoute('units.*') }}"><a href="{{ route('units.index') }}">Units</a></li>
                </ul>
            </li>
        @endif

        {{-- TRADING --}}
        <li class="menu-label">Commercial</li>
        @if (auth()->user()->hasPermission('purchase.manage'))
            <li class="{{ isSubmenuOpen(['purchases.*', 'purchase-returns.*']) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class='bx bx-cart-download'></i></div>
                    <div class="menu-title">Purchases</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen(['purchases.*', 'purchase-returns.*']) }}">
                    <li class="{{ isActiveRoute('purchases.*') }}"><a href="{{ route('purchases.index') }}">Purchase History</a></li>
                    <li class="{{ isActiveRoute('purchase-returns.*') }}"><a href="{{ route('purchase-returns.index') }}">Returns</a></li>
                </ul>
            </li>
        @endif

        @if (auth()->user()->hasPermission('sale.manage'))
            <li class="{{ isSubmenuOpen(['sales.*', 'sale-returns.*']) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class='bx bx-trending-up'></i></div>
                    <div class="menu-title">Sales</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen(['sales.*', 'sale-returns.*']) }}">
                    <li class="{{ isActiveRoute('sales.*') }}">
                        <a href="{{ route('sales.index') }}">Sales List
                            @if ($pendingSales > 0) <span class="badge bg-danger ms-1">{{ $pendingSales }}</span> @endif
                        </a>
                    </li>
                    @if (auth()->user()->hasPermission('sale-return.manage'))
                        <li class="{{ isActiveRoute('sale-returns.*') }}"><a href="{{ route('sale-returns.index') }}">Returns</a></li>
                    @endif
                </ul>
            </li>
        @endif

        {{-- PEOPLE --}}
        @if (auth()->user()->hasPermission('customer.manage') || auth()->user()->hasPermission('supplier.manage'))
            <li class="{{ isSubmenuOpen(['customers.*', 'suppliers.*']) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class='bx bx-user-pin'></i></div>
                    <div class="menu-title">Contacts</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen(['customers.*', 'suppliers.*']) }}">
                    @if (auth()->user()->hasPermission('customer.manage'))
                        <li class="{{ isActiveRoute('customers.*') }}"><a href="{{ route('customers.index') }}">Customers</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('supplier.manage'))
                        <li class="{{ isActiveRoute('suppliers.*') }}"><a href="{{ route('suppliers.index') }}">Suppliers</a></li>
                    @endif
                </ul>
            </li>
        @endif

        {{-- FINANCE --}}
        @if (auth()->user()->hasPermission('expense.manage'))
            <li class="menu-label">Finance</li>
            <li class="{{ isSubmenuOpen(['expenses.*', 'expense-categories.*']) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class='bx bx-wallet'></i></div>
                    <div class="menu-title">Expenses</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen(['expenses.*', 'expense-categories.*']) }}">
                    <li class="{{ isActiveRoute('expenses.*') }}">
                        <a href="{{ route('expenses.index') }}">Expense List
                            @if ($unpaidExpenses > 0) <span class="badge bg-danger ms-1">{{ $unpaidExpenses }}</span> @endif
                        </a>
                    </li>
                    <li class="{{ isActiveRoute('expense-categories.*') }}"><a href="{{ route('expense-categories.index') }}">Categories</a></li>
                </ul>
            </li>
        @endif

        {{-- REPORTS --}}
        @php
            $reportRoutes = ['reports.*'];
            $hasReportAccess = auth()->user()->hasAnyPermission(['report.sales', 'report.inventory', 'report.finance', 'report.staff']);
        @endphp
        @if ($hasReportAccess)
            <li class="{{ isSubmenuOpen($reportRoutes) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class='bx bx-line-chart'></i></div>
                    <div class="menu-title">Reports</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen($reportRoutes) }}">
                    @if (auth()->user()->hasPermission('report.sales'))
                        <li class="{{ isActiveRoute('reports.sales') }}"><a href="{{ route('reports.sales') }}">Sales Analysis</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('report.inventory'))
                        <li class="{{ isActiveRoute('reports.inventory') }}"><a href="{{ route('reports.inventory') }}">Inventory Valuation</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('report.finance'))
                        <li class="{{ isActiveRoute('reports.profit-loss') }}"><a href="{{ route('reports.profit-loss') }}">Profit & Loss</a></li>
                    @endif
                    @if (auth()->user()->hasPermission('report.staff'))
                        <li class="{{ isActiveRoute('reports.staff') }}"><a href="{{ route('reports.staff') }}">Staff Performance</a></li>
                    @endif
                </ul>
            </li>
        @endif

        {{-- SUPPORT --}}
        <li class="menu-label">Support</li>
        @if (auth()->user()->hasPermission('messages.view'))
            <li class="{{ isActiveRoute('messages.*') }}">
                <a href="{{ route('messages.index') }}">
                    <div class="parent-icon"><i class='bx bx-message-square-detail'></i></div>
                    <div class="menu-title">Messages</div>
                </a>
            </li>
        @endif
        <li class="{{ isActiveRoute('notifications.*') }}">
            <a href="{{ route('notifications.index') }}">
                <div class="parent-icon"><i class='bx bx-bell'></i></div>
                <div class="menu-title">Notifications</div>
            </a>
        </li>

        {{-- ADMINISTRATION --}}
        @if (auth()->user()->is_admin)
            <li class="menu-label">System</li>
            <li class="{{ isSubmenuOpen(['settings.*', 'tax-rates.*', 'currencies.*', 'barcodes.*']) }}">
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon"><i class='bx bx-cog'></i></div>
                    <div class="menu-title">Administration</div>
                </a>
                <ul class="mm-collapse {{ isSubmenuOpen(['settings.*', 'tax-rates.*', 'currencies.*', 'barcodes.*']) }}">
                    <li class="{{ isActiveRoute('settings.*') }}"><a href="{{ route('settings.index') }}">System Settings</a></li>
                    <li class="{{ isActiveRoute('tax-rates.*') }}"><a href="{{ route('tax-rates.index') }}">Tax Rates</a></li>
                    <li class="{{ isActiveRoute('currencies.*') }}"><a href="{{ route('currencies.index') }}">Currencies</a></li>
                    <li class="{{ isActiveRoute('barcodes.*') }}"><a href="{{ route('barcodes.index') }}">Barcodes</a></li>
                </ul>
            </li>
        @endif

    </ul>
</div>
