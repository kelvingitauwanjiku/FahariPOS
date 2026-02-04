<?php

use App\Http\Controllers\AppraisalController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductAdjustmentController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleReturnController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\SettingsController;

// Public routes
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'auth_login'])->name('auth_login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('forgot-password.send');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Lockscreen
Route::get('/lockscreen', [AuthController::class, 'lockscreen'])->name('lockscreen');
Route::post('/unlock', [AuthController::class, 'unlock'])->name('unlock');

// Public safety route for AdminUserMiddleware failure
Route::get('/access-denied-admin', function () {
    return view('errors.admin-denied');
})->name('access.denied.admin');

// Protected routes
Route::middleware(['auth'])->group(function () {

    // Unauthorized fallback
    Route::get('/unauthorized', function () {
        return view('errors.unauthorized');
    })->name('unauthorized');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->middleware('role.permission:dashboard.view')
        ->name('dashboard');

    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    // Profile password update
    Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.updatePassword');


    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->middleware('role.permission:messages.view')->name('messages.index');
    Route::get('/messages/mark-all-read', [MessageController::class, 'markAllRead'])->middleware('role.permission:messages.view')->name('messages.markAllRead');

    // HRM Management
    Route::resource('departments', DepartmentController::class)->middleware('role.permission:department.manage');
    Route::resource('appraisal', AppraisalController::class)->middleware('role.permission:appraisal.manage');
    Route::resource('staffs', StaffController::class)->middleware('role.permission:staff.manage');
    Route::get('staffs/{id}/print-id', [StaffController::class, 'printIDCard'])->name('staffs.print.id');
    Route::get('staffs/{id}/print-business', [StaffController::class, 'printBusinessCard'])->name('staffs.print.card');
    Route::resource('role-permissions', RolePermissionController::class)->middleware('role.permission:role_permissions.manage');
    Route::get('attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');
    Route::post('attendance/verify-scan', [AttendanceController::class, 'verifyScan'])->name('attendance.verify-scan');
    Route::resource('attendance', AttendanceController::class)->middleware('role.permission:attendance.manage');
    Route::get('payroll/{payroll}/receipt', [PayrollController::class, 'receipt'])->name('payroll.receipt');
    Route::post('payroll/bulk-email', [PayrollController::class, 'bulkEmail'])->name('payroll.bulk-email');
    Route::resource('payroll', PayrollController::class)->middleware('role.permission:payroll.manage');
    Route::resource('leave', LeaveController::class)->middleware('role.permission:leave.manage');

    // Inventory
    Route::resource('brands', BrandController::class)->middleware('role.permission:brand.manage');
    Route::resource('categories', CategoryController::class)->middleware('role.permission:category.manage');
    Route::resource('units', UnitController::class)->middleware('role.permission:unit.manage');
    Route::resource('currencies', CurrencyController::class)->middleware('role.permission:currency.manage');
    Route::resource('tax-rates', TaxController::class)->middleware('role.permission:tax.manage');
    Route::resource('barcodes', BarcodeController::class)->middleware('role.permission:barcode.manage');
    Route::resource('warehouses', WarehouseController::class)->middleware('role.permission:warehouse.manage');
    Route::resource('products', ProductController::class)->middleware('role.permission:product.manage');
    Route::delete('products/images/{image}', [ProductController::class, 'destroyImage'])->name('products.remove-image')->middleware('role.permission:product.manage');
    Route::post('/products/import', [ProductController::class, 'import'])
        ->name('products.import');
    Route::get('product-adjustments/bulk', [ProductAdjustmentController::class, 'bulkCreate'])->name('product-adjustments.bulk-create');
    Route::post('product-adjustments/bulk', [ProductAdjustmentController::class, 'bulkStore'])->name('product-adjustments.bulk-store');
    Route::resource('product-adjustments', ProductAdjustmentController::class)->middleware('role.permission:product-adjustment.manage');
    Route::get('product-adjustments/export-pdf', [ProductAdjustmentController::class, 'exportPdf'])->name('product-adjustments.pdf');
    Route::get('stock-counts/export', [StockCountController::class, 'export'])
    ->name('stock-counts.export')
    ->middleware('role.permission:stock-count.manage');
    Route::resource('stock-counts', StockCountController::class)->middleware('role.permission:stock-count.manage');

    // Purchases
    Route::resource('purchases', PurchaseController::class)->middleware('role.permission:purchase.manage');
    Route::get('purchases/{purchase}/print-receipt', [PurchaseController::class, 'printReceipt'])->name('purchases.print-receipt');
    Route::get('purchases/{purchase}/print-invoice', [PurchaseController::class, 'printInvoice'])->name('purchases.print-invoice');

    Route::resource('purchase-returns', PurchaseReturnController::class)->middleware('role.permission:purchase-return.manage');
    Route::get('/api/purchases/{purchase}/items-for-return', [PurchaseReturnController::class, 'getItemsForReturn'])->middleware('auth')->name('purchases.itemsForReturn');
    Route::get('purchase-returns/{purchaseReturn}/print-receipt', [PurchaseReturnController::class, 'printReceipt'])->middleware('role.permission:purchase-return.manage')->name('purchase-returns.print-receipt');
    Route::get('purchase-returns/{purchaseReturn}/print-invoice', [PurchaseReturnController::class, 'printInvoice'])->middleware('role.permission:purchase-return.manage')->name('purchase-returns.print-invoice');

    // Sales
    Route::resource('sales', SaleController::class)->middleware('role.permission:sale.manage');
    Route::resource('sale-returns', SaleReturnController::class)->middleware('role.permission:sale-return.manage');
    Route::resource('payments', PaymentController::class)->middleware('role.permission:payment.manage');
    Route::get('sales/{sale}/print-receipt', [SaleController::class, 'printReceipt'])->middleware('role.permission:sale.manage')->name('sales.print-receipt');
    Route::get('sales/{sale}/print-invoice', [SaleController::class, 'printInvoice'])->middleware('role.permission:sale.manage')->name('sales.print-invoice');
    Route::get('sales/search-product', [SaleController::class, 'searchProduct'])->middleware('role.permission:sale.manage')->name('sales.searchProduct');

    /* POS Front Office */
    Route::middleware(['auth', 'role.permission:access-pos'])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/products', [PosController::class, 'products'])->name('pos.products');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        Route::post('/pos/hold', [PosController::class, 'hold'])->name('pos.hold');
        Route::get('/pos/hold/list', [PosController::class, 'holdList'])->name('pos.hold.list');
    });


    // People
    Route::resource('customers', CustomerController::class)->middleware('role.permission:customer.manage');
    Route::resource('suppliers', SupplierController::class)->middleware('role.permission:supplier.manage');

    // Finance
    Route::resource('expense-categories', ExpenseCategoryController::class)->middleware('role.permission:expense-category.manage');
    Route::resource('expenses', ExpenseController::class)->middleware('role.permission:expense.manage');

    // Reports & Invoices
    Route::prefix('reports')->name('reports.')->group(function () {
        // Sales Analysis
        Route::get('/sales', [ReportController::class, 'sales'])
            ->middleware('role.permission:report.sales')
            ->name('sales');

        // Inventory Valuation & PDF Export
        Route::get('/inventory', [ReportController::class, 'inventory'])
            ->middleware('role.permission:report.inventory')
            ->name('inventory');

        Route::get('/inventory/export-pdf', [ReportController::class, 'exportInventoryPdf'])
            ->middleware('role.permission:report.inventory')
            ->name('inventory.pdf');

        // Profit & Loss (Finance)
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])
            ->middleware('role.permission:report.finance')
            ->name('profit-loss');

        // HR Performance
        Route::get('/staff', [ReportController::class, 'staff'])
            ->middleware('role.permission:report.staff')
            ->name('staff');
    });
    Route::get('invoices', [InvoiceController::class, 'index'])->middleware('role.permission:invoice.view')->name('invoices.index');

    Route::middleware(['auth'])->group(function () {

        // General system settings
        Route::middleware(['auth'])->group(function () {
            Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::get('/settings/{id}/edit', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('/settings/{id}', [SettingsController::class, 'update'])->name('settings.update');
        });
    });
});
