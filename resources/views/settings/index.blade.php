@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="page-content">

    <!-- Settings KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bx bx-building fs-1 text-primary"></i>
                    <h6 class="mt-2">Company Name</h6>
                    <h5 class="fw-bold">{{ $setting->company_name ?? 'N/A' }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bx bx-envelope fs-1 text-success"></i>
                    <h6 class="mt-2">Company Email</h6>
                    <h5 class="fw-bold">{{ $setting->company_email ?? 'N/A' }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bx bx-phone fs-1 text-warning"></i>
                    <h6 class="mt-2">Company Phone</h6>
                    <h5 class="fw-bold">{{ $setting->company_phone ?? 'N/A' }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bx bx-cog"></i> System Settings</h5>
            <a href="{{ route('settings.edit', $setting->id) }}" class="btn btn-primary btn-sm">
                <i class="bx bx-edit"></i> Edit Settings
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <tbody>
                        <tr>
                            <th>Company Name</th>
                            <td>{{ $setting->company_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Company Address</th>
                            <td>{{ $setting->company_address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>City</th>
                            <td>{{ $setting->company_city ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Country</th>
                            <td>{{ $setting->company_country ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $setting->company_phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $setting->company_email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Logo</th>
                            <td>
                                @if($setting->company_logo)
                                    <img src="{{ asset('storage/' . $setting->company_logo) }}" alt="Logo" height="60">
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Invoice Prefix</th>
                            <td>{{ $setting->invoice_prefix ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Invoice Start Number</th>
                            <td>{{ $setting->invoice_start_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Invoice Date Format</th>
                            <td>{{ $setting->invoice_date_format ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Invoice Footer</th>
                            <td>{{ $setting->invoice_footer ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Receipt Prefix</th>
                            <td>{{ $setting->receipt_prefix ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Receipt Start Number</th>
                            <td>{{ $setting->receipt_start_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Receipt Date Format</th>
                            <td>{{ $setting->receipt_date_format ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Receipt Footer</th>
                            <td>{{ $setting->receipt_footer ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Receipt Width (mm)</th>
                            <td>{{ $setting->receipt_width_mm ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Currency Symbol</th>
                            <td>{{ $setting->currency_symbol ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tax Label</th>
                            <td>{{ $setting->tax_label ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Discount Label</th>
                            <td>{{ $setting->discount_label ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Show Supplier Email</th>
                            <td>{{ $setting->show_supplier_email ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Show Supplier Phone</th>
                            <td>{{ $setting->show_supplier_phone ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Show Warehouse Info</th>
                            <td>{{ $setting->show_warehouse_info ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Show QR Code</th>
                            <td>{{ $setting->show_qr_code ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Show Notes</th>
                            <td>{{ $setting->show_notes ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>QR Code Size (px)</th>
                            <td>{{ $setting->qr_code_size ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
