@extends('layouts.app')

@section('title', 'Edit System Settings')

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bx bx-edit me-2"></i>Edit System Settings</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('settings.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h5>Company Information</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $setting->company_name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="company_logo" class="form-label">Company Logo</label>
                        <input type="file" name="company_logo" class="form-control">
                        @if($setting->company_logo)
                            <img src="{{ asset($setting->company_logo) }}" alt="Logo" height="50" class="mt-2">
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="company_address" value="{{ old('company_address', $setting->company_address) }}" class="form-control">
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" name="company_city" value="{{ old('company_city', $setting->company_city) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Country</label>
                        <input type="text" name="company_country" value="{{ old('company_country', $setting->company_country) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone</label>
                        <input type="text" name="company_phone" value="{{ old('company_phone', $setting->company_phone) }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="company_email" value="{{ old('company_email', $setting->company_email) }}" class="form-control">
                </div>

                <hr>
                <h5>Invoice Settings</h5>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Invoice Prefix</label>
                        <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $setting->invoice_prefix) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Number</label>
                        <input type="number" name="invoice_start_number" value="{{ old('invoice_start_number', $setting->invoice_start_number) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date Format</label>
                        <input type="text" name="invoice_date_format" value="{{ old('invoice_date_format', $setting->invoice_date_format) }}" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-center">
                        <div class="form-check mt-3">
                            <input type="checkbox" name="invoice_include_logo" value="1" class="form-check-input" {{ $setting->invoice_include_logo ? 'checked' : '' }}>
                            <label class="form-check-label">Include Logo</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Invoice Footer</label>
                    <textarea name="invoice_footer" class="form-control" rows="2">{{ old('invoice_footer', $setting->invoice_footer) }}</textarea>
                </div>

                <hr>
                <h5>Receipt Settings</h5>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Receipt Prefix</label>
                        <input type="text" name="receipt_prefix" value="{{ old('receipt_prefix', $setting->receipt_prefix) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Number</label>
                        <input type="number" name="receipt_start_number" value="{{ old('receipt_start_number', $setting->receipt_start_number) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date Format</label>
                        <input type="text" name="receipt_date_format" value="{{ old('receipt_date_format', $setting->receipt_date_format) }}" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-center">
                        <div class="form-check mt-3">
                            <input type="checkbox" name="receipt_include_logo" value="1" class="form-check-input" {{ $setting->receipt_include_logo ? 'checked' : '' }}>
                            <label class="form-check-label">Include Logo</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Receipt Footer</label>
                    <textarea name="receipt_footer" class="form-control" rows="2">{{ old('receipt_footer', $setting->receipt_footer) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Receipt Width (mm)</label>
                    <input type="number" name="receipt_width_mm" value="{{ old('receipt_width_mm', $setting->receipt_width_mm) }}" class="form-control">
                </div>

                <hr>
                <h5>Display Options</h5>
                <div class="form-check mb-2">
                    <input type="checkbox" name="show_supplier_email" value="1" class="form-check-input" {{ $setting->show_supplier_email ? 'checked' : '' }}>
                    <label class="form-check-label">Show Supplier Email</label>
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="show_supplier_phone" value="1" class="form-check-input" {{ $setting->show_supplier_phone ? 'checked' : '' }}>
                    <label class="form-check-label">Show Supplier Phone</label>
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="show_warehouse_info" value="1" class="form-check-input" {{ $setting->show_warehouse_info ? 'checked' : '' }}>
                    <label class="form-check-label">Show Warehouse Info</label>
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="show_qr_code" value="1" class="form-check-input" {{ $setting->show_qr_code ? 'checked' : '' }}>
                    <label class="form-check-label">Show QR Code</label>
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="show_notes" value="1" class="form-check-input" {{ $setting->show_notes ? 'checked' : '' }}>
                    <label class="form-check-label">Show Notes</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">QR Code Size (px)</label>
                    <input type="number" name="qr_code_size" value="{{ old('qr_code_size', $setting->qr_code_size) }}" class="form-control">
                </div>

                <hr>
                <h5>Currency & Labels</h5>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $setting->currency_symbol) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tax Label</label>
                        <input type="text" name="tax_label" value="{{ old('tax_label', $setting->tax_label) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Label</label>
                        <input type="text" name="discount_label" value="{{ old('discount_label', $setting->discount_label) }}" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Update Settings</button>
            </form>
        </div>
    </div>
</div>
@endsection
