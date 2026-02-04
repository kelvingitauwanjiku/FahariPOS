<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Roles & Permissions
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
            RolePermissionsTableSeeder::class,

            // Users & Audit
            UsersTableSeeder::class,
            UserAuditLogsTableSeeder::class,

            // HRM Modules
            StaffSeeder::class,
            DepartmentSeeder::class,
            AttendanceSeeder::class,
            PayrollSeeder::class,
            LeaveSeeder::class,

            // Inventory Modules
            BrandSeeder::class,
            CategorySeeder::class,
            UnitSeeder::class,
            WarehouseSeeder::class,
            CurrencySeeder::class,
            TaxSeeder::class,
            ProductSeeder::class,
            BarcodeSeeder::class,
            // ProductAdjustmentSeeder::class,
            // StockCountSeeder::class,
            // PurchaseSeeder::class,
            // PurchaseReturnSeeder::class,

            // Sales Modules
            // SaleSeeder::class,
            // SaleReturnSeeder::class,
            // PaymentSeeder::class,

            // People
            // CustomerSeeder::class,
            // SupplierSeeder::class,

            // Finance
            // ExpenseCategorySeeder::class,
            // ExpenseSeeder::class,

            // Settings
            // SystemSettingsSeeder::class,
            // InvoiceSettingsSeeder::class,
            // ReceiptSettingsSeeder::class,
            // BarcodeSettingsSeeder::class,
            // PaymentSettingsSeeder::class,
            // ThemeSettingsSeeder::class,
        ]);
    }
}
