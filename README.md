<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="#"><img src="https://img.shields.io/badge/FadhiriPOS-UBMS-blue?style=for-the-badge" alt="FadhiriPOS Badge"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Laravel Version"></a>
  <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
  <a href="https://opensource.org/licenses/MIT"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License"></a>
</p>

# FadhiriPOS – Advanced Unified Business Management System (UBMS)

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/dashboard.png" width="700" alt="FadhiriPOS Dashboard Screenshot">
</p>

**Author:** Nairobi CodeLab
**Technology Stack:** Laravel 12+, Blade, MySQL
**Target Market:** SMEs, Retail, Wholesale, Hospitality, Multi-Branch Businesses (Africa-first)

**FadhiriPOS** is an **enterprise-grade, modular, and scalable business platform**, designed for **high-transaction environments**, fully ready for **IoT, API integrations, and multi-branch operations**.



## ⚡ Key Features

* ![inventory](https://img.shields.io/badge/Inventory-Management-orange) Unified **Inventory Management System (IMS)**
* ![pos](https://img.shields.io/badge/POS-System-red) Frontend + Backend **Point of Sale**
* ![hrm](https://img.shields.io/badge/HRM-Human%20Resource-blue) Employee, Attendance, Leave, Payroll
* ![realtime](https://img.shields.io/badge/Realtime-Events-yellow) WebSockets / Pusher **real-time notifications**
* ![offline](https://img.shields.io/badge/Offline-POS-gray) Offline POS support with **auto-sync**
* ![payments](https://img.shields.io/badge/Payments-MPESA%20%2F%20Cards-green) Payment integrations & compliance
* Modular and future-ready for **IoT & REST APIs**



## 📦 Core Modules

<details>
<summary>📚 Inventory Management System (IMS)</summary>

**Features:**

* Categories, brands, units
* Product variants (size, color, packaging)
* Barcode & SKU support
* Cost & selling price management

**Stock Architecture:**

* Tables: `products`, `warehouses`, `stocks`, `stock_movements`
* Movements: purchase, sale, return, adjustment, transfer
* FIFO/LIFO/AVG valuation, audit-ready, multi-branch

**Purchasing & Suppliers:**

* Supplier profiles, purchase orders, invoices, GRNs, returns

**Reports:**

* Stock levels, aging, valuation, movement history, low-stock alerts

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/inventory.png" width="600" alt="Inventory Screenshot">
</p>
</details>

<details>
<summary>💳 Point of Sale (POS)</summary>

**Frontend POS:**

* Cashier-optimized UI
* Barcode scanning & product search
* Draft / hold sales
* Multi-payment support

**Workflow:**

1. Add items
2. Validate stock
3. Hold transaction
4. Process payment
5. Finalize sale
6. Trigger events (stock, receipt, logs)

**Backend POS:**

* Sales dashboard, returns & refunds
* Cash reconciliation, shift management

**Offline Mode:**

* LocalStorage / IndexedDB
* Auto-sync with conflict resolution

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/pos.png" width="600" alt="POS Screenshot">
</p>
</details>

<details>
<summary>👥 Human Resource Management (HRM)</summary>

**Employee Management:**

* Personal data, employment history, documents
* Role-based access control

**Attendance & Leave:**

* Clock in/out, device/IP tracking
* Leave requests & approvals
* Overtime & lateness tracking

**Payroll:**

* Tables: `payrolls`, `payroll_items`, `salary_structures`, `allowances`, `deductions`
* Payroll is **generated automatically**, payslip history is immutable

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/hrm.png" width="600" alt="HRM Screenshot">
</p>
</details>

<details>
<summary>⏱ Real-Time Features</summary>

* **Technology:** Laravel Echo + WebSockets / Pusher
* **Events:** `SaleCompleted`, `StockUpdated`, `LowStockAlert`, `LeaveRequestSubmitted`, `PayrollGenerated`
* **Channels:** `private-user.{id}`, `private-warehouse.{id}`

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/realtime.png" width="600" alt="Real-Time Screenshot">
</p>
</details>

<details>
<summary>💰 Payments & Compliance</summary>

* MPESA (STK Push), Card payments, PayPal
* ETIMS integration (Kenya)
* Fiscal logs & immutable sales records

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/payments.png" width="600" alt="Payments Screenshot">
</p>
</details>

<details>
<summary>🔮 Future Integrations</summary>

* IoT smart shelves
* Temperature & humidity sensors
* Accounting software APIs
* Public REST APIs

<p align="center">
  <img src="https://raw.githubusercontent.com/yourusername/fadhiri-pos/main/docs/screenshots/future.png" width="600" alt="Future Integrations Screenshot">
</p>
</details>



## 🏗 System Architecture

**Backend:** Laravel 12+, Service & Repository pattern, Events & Listeners, Policies & Guards
**Frontend:** Blade templates (Phase 1), Vue 3 SPA (Phase 2)
**Database:** MySQL / PostgreSQL, optimized queries & indexing
**Auth & Security:** Sanctum, Spatie Permissions, activity logs, soft deletes, rate limiting



## 📁 Folder Structure

```
app/
 ├─ Modules/
 │   ├─ Inventory/
 │   ├─ POS/
 │   ├─ HRM/
 │   ├─ Reports/
 ├─ Services/
 ├─ Repositories/
 ├─ Events/
 ├─ Listeners/
 ├─ Policies/
 └─ Observers/
```



## 🛠 Installation

```bash
# Clone repo
git clone https://github.com/yourusername/fadhiri-pos.git
cd fadhiri-pos

# Install dependencies
composer install
npm install
npm run build

# Configure environment
cp .env.example .env
php artisan key:generate

# Migrate and seed database
php artisan migrate --seed

# Serve application
php artisan serve
```



## 👤 Default Users (Seeded)

| Role        | Name         | Email                                                                 | Password |
| -------- | ------------ | --------------------------------------------------------------------- | -------- |
| Super Admin | Super Admin  | [superadmin@rafikiistore.co.ke](mailto:superadmin@rafikiistore.co.ke) | qwertyui |
| Admin       | Admin User   | [admin@rafikiistore.co.ke](mailto:admin@rafikiistore.co.ke)           | qwertyui |
| Manager     | Manager User | [manager@rafikiistore.co.ke](mailto:manager@rafikiistore.co.ke)       | qwertyui |
| Staff       | Staff User   | [staff@rafikiistore.co.ke](mailto:staff@rafikiistore.co.ke)           | qwertyui |

> Change passwords after first login.



## 🚀 Development Roadmap

* **Phase 1:** Auth & RBAC, Inventory core, Basic POS, Reports
* **Phase 2:** HRM, Payroll, Advanced reports
* **Phase 3:** Real-time features, Notifications, Multi-branch
* **Phase 4:** Payments, ETIMS, Offline POS
* **Phase 5:** IoT, API ecosystem



## 📜 License

MIT License – [Open Source](https://opensource.org/licenses/MIT)
