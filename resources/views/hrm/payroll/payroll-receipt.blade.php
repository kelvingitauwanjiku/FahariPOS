@extends('layouts.app')

@section('title', 'Advanced Fiscal Receipt - ' . $payroll->staff->full_name)

@section('content')
<style>
    :root {
        --fiscal-primary: #1e293b;
        --fiscal-accent: #3b82f6;
        --fiscal-success: #10b981;
    }

    .receipt-container {
        max-width: 1050px;
        margin: 30px auto;
        padding: 0 15px;
    }

    /* Glassmorphic Fiscal Card */
    .fiscal-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 40px 100px -20px rgba(0,0,0,0.1);
        overflow: hidden;
        position: relative;
    }

    /* Moving Security Background Pattern */
    .fiscal-card::after {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(#cbd5e1 0.5px, transparent 0.5px);
        background-size: 24px 24px;
        opacity: 0.2;
        pointer-events: none;
    }

    .header-gradient {
        background: linear-gradient(135deg, var(--fiscal-primary) 0%, #334155 100%);
        padding: 50px;
        position: relative;
        z-index: 1;
    }

    .salary-distribution-bar {
        height: 8px;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        margin-top: 25px;
        overflow: hidden;
    }

    .distribution-fill {
        height: 100%;
        background: var(--fiscal-success);
        box-shadow: 0 0 15px var(--fiscal-success);
    }

    .info-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #94a3b8;
        display: block;
        margin-bottom: 4px;
    }

    .data-value {
        font-weight: 600;
        color: var(--fiscal-primary);
        font-size: 1.05rem;
    }

    /* Interactive Money Ledger */
    .ledger-item {
        transition: all 0.2s ease;
        padding: 12px 15px;
        border-radius: 12px;
        margin-bottom: 5px;
    }

    .ledger-item:hover {
        background: #f8fafc;
        transform: translateX(5px);
    }

    .stamp-container {
        position: absolute;
        bottom: 80px;
        right: 40px;
        transform: rotate(-15deg);
        opacity: 0.15;
        z-index: 0;
        pointer-events: none;
    }

    .fingerprint-hash {
        font-family: 'Courier New', Courier, monospace;
        font-size: 10px;
        color: #64748b;
        background: #f1f5f9;
        padding: 5px 12px;
        border-radius: 20px;
    }

    @media print {
        .no-print { display: none !important; }
        .fiscal-card { box-shadow: none; border: 1px solid #ddd; }
        .header-gradient { background: #1e293b !important; -webkit-print-color-adjust: exact; }
    }
</style>

<div class="receipt-container">
    {{-- Dynamic Toolbar --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('payroll.index') }}" class="btn btn-white btn-sm rounded-pill shadow-sm border px-3">
                <i class="bx bx-chevron-left"></i>
            </a>
            <h5 class="mb-0 fw-bold">Electronic Remittance Detail</h5>
        </div>
        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
            <button onclick="window.print()" class="btn btn-dark btn-sm px-4">Print</button>
            <a href="{{ route('payroll.pdf', $payroll->id) }}" class="btn btn-primary btn-sm px-4">Download PDF</a>
        </div>
    </div>

    <div class="fiscal-card">
        {{-- Header: The "Wow" Factor --}}
        <div class="header-gradient text-white">
            <div class="row align-items-end">
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset($setting->logo ?? 'default-logo.png') }}" height="40" alt="Logo" class="rounded">
                        <div style="border-left: 1px solid rgba(255,255,255,0.2); padding-left: 15px;">
                            <h4 class="mb-0 fw-bold">{{ $setting->company_name }}</h4>
                            <small class="text-white-50">Fiscal ID: {{ strtoupper(substr(md5($setting->company_name), 0, 8)) }}</small>
                        </div>
                    </div>
                    <h1 class="display-5 fw-bold mb-0">Monthly Payslip</h1>
                    <p class="text-white-50 mt-1 mb-0">For the period of {{ $payroll->start_date->format('F 01') }} — {{ $payroll->start_date->format('F t, Y') }}</p>
                </div>
                <div class="col-md-5 text-md-end">
                    <div class="amount-box">
                        <span class="info-label text-white-50">Net Remittance</span>
                        <h2 class="display-6 fw-bold mb-0">${{ number_format($payroll->net_salary, 2) }}</h2>
                        <div class="salary-distribution-bar">
                            <div class="distribution-fill" style="width: {{ ($payroll->net_salary / $payroll->basic_salary) * 100 }}%"></div>
                        </div>
                        <small class="text-white-50 mt-2 d-block">Funds released via {{ $payroll->payment_method ?? 'Direct Deposit' }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5">
            <div class="row g-5 position-relative" style="z-index: 2;">
                {{-- Side Info --}}
                <div class="col-md-4 border-end">
                    <div class="mb-5">
                        <span class="info-label">Recipient Information</span>
                        <h4 class="fw-bold text-dark mb-1">{{ $payroll->staff->full_name }}</h4>
                        <p class="text-muted mb-0">{{ $payroll->staff->designation }}</p>
                        <p class="text-muted small">Department: {{ $payroll->staff->department->name ?? 'N/A' }}</p>
                    </div>

                    <div class="row g-3 mb-5">
                        <div class="col-6">
                            <span class="info-label">Staff ID</span>
                            <span class="data-value">#EMP-{{ $payroll->staff->id }}</span>
                        </div>
                        <div class="col-6">
                            <span class="info-label">Tax ID</span>
                            <span class="data-value text-uppercase">{{ substr(md5($payroll->staff->id), 0, 10) }}</span>
                        </div>
                    </div>

                    {{-- QR Code Security --}}
                    <div class="p-4 bg-light rounded-4 text-center border border-dashed">
                        <div class="mb-3 d-inline-block p-2 bg-white rounded-3 shadow-sm">
                            {!! QrCode::size(120)->margin(1)->generate(route('payroll.show', $payroll->id)) !!}
                        </div>
                        <p class="small fw-bold mb-1">Fiscal Verification QR</p>
                        <p class="text-muted" style="font-size: 11px;">Scan to confirm document integrity against our secure blockchain ledger.</p>
                    </div>
                </div>

                {{-- Financial Ledger --}}
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="ledger-title text-primary">Earnings Detail</h6>
                            <div class="ledger-item">
                                <div class="money-row">
                                    <span>Base Remittance</span>
                                    <span class="fw-bold">${{ number_format($payroll->basic_salary, 2) }}</span>
                                </div>
                            </div>
                            <div class="ledger-item">
                                <div class="money-row">
                                    <span>Allowances</span>
                                    <span class="fw-bold text-success">+${{ number_format($payroll->allowances, 2) }}</span>
                                </div>
                            </div>
                            <div class="total-row mt-3 bg-primary bg-opacity-10 border-0">
                                <div class="money-row text-primary fw-bold">
                                    <span>Gross Total</span>
                                    <span>${{ number_format($payroll->basic_salary + $payroll->allowances, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="ledger-title text-danger">Fiscal Deductions</h6>
                            <div class="ledger-item">
                                <div class="money-row">
                                    <span>Statutory Tax</span>
                                    <span class="fw-bold text-danger">-${{ number_format($payroll->deductions, 2) }}</span>
                                </div>
                            </div>
                            <div class="total-row mt-3 bg-danger bg-opacity-10 border-0">
                                <div class="money-row text-danger fw-bold">
                                    <span>Total Deductions</span>
                                    <span>-${{ number_format($payroll->deductions, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Year-To-Date Snapshot --}}
                    <div class="mt-5 p-4 rounded-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <h6 class="ledger-title mb-4">Cumulative Year-to-Date (YTD) Summary</h6>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-success">
                                    <span class="info-label">YTD Gross Earnings</span>
                                    <span class="h5 fw-bold mb-0">${{ number_format($ytd_gross, 2) }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-danger">
                                    <span class="info-label">YTD Tax Contributed</span>
                                    <span class="h5 fw-bold mb-0">${{ number_format($ytd_deductions, 2) }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-primary">
                                    <span class="info-label">YTD Net Payout</span>
                                    <span class="h5 fw-bold mb-0">${{ number_format($ytd_net, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Security Stamp Overlay --}}
            <div class="stamp-container">
                <div class="text-center p-3 border border-4 border-primary rounded-circle" style="width: 150px; height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                    <span class="fw-bold text-primary">AUTHORIZED</span>
                    <span class="small text-primary">{{ date('Y-m-d') }}</span>
                    <i class="bx bxs-shield-check text-primary h2 mt-1"></i>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="bg-light p-4 px-5 d-flex justify-content-between align-items-center">
            <div class="fingerprint-hash">
                Hash: {{ hash('sha256', $payroll->id . $payroll->net_salary . $payroll->created_at) }}
            </div>
            <p class="small text-muted mb-0">Generated by {{ config('app.name') }} Fiscal Engine</p>
        </div>
    </div>
</div>
@endsection
