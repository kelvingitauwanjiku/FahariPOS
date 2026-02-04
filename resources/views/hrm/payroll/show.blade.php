@extends('layouts.app')

@section('title', 'Payroll Audit Intelligence')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; }

    /* Layout Components */
    .audit-card {
        border: none;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    }

    .stats-bubble {
        background: #f1f5f9;
        border-radius: 15px;
        padding: 15px;
        text-align: center;
        border: 1px solid #e2e8f0;
    }

    /* Financial Table Styling */
    .table-luxury thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 1px;
        padding: 15px;
        color: #64748b;
    }

    .net-banner {
        background: var(--primary-gradient);
        border-radius: 20px;
        padding: 40px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .net-banner::after {
        content: 'CONFIDENTIAL';
        position: absolute;
        right: -20px;
        bottom: 10px;
        font-size: 4rem;
        font-weight: 900;
        opacity: 0.05;
        transform: rotate(-10deg);
    }

    .action-fab {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }

    @media print { .no-print { display: none !important; } }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5 no-print">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Payroll Intelligence Audit</h2>
            <p class="text-muted mb-0 small">Transaction Hash: <span class="font-monospace">{{ md5($payroll->id . $payroll->created_at) }}</span></p>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="{{ route('payroll.receipt', $payroll->id) }}" target="_blank" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bx bx-receipt me-1"></i> Print 80mm Voucher
            </a>

            <button onclick="window.print()" class="btn btn-white rounded-pill px-4 shadow-sm border">
                <i class="bx bx-printer me-1"></i> Full PDF Report
            </button>

            @if(auth()->user()->hasPermission('payroll.edit'))
            <a href="{{ route('payroll.edit', $payroll->id) }}" class="btn btn-dark rounded-pill px-4">
                <i class="bx bx-edit-alt me-1"></i> Modify
            </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card audit-card mb-4">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-start mb-5">
                        <div>
                            <span class="badge bg-light-primary text-primary mb-2">Compensation Summary</span>
                            <h3 class="fw-bold text-dark">Salary Ledger</h3>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small">CYCLE PERIOD</div>
                            <div class="fw-bold">{{ \Carbon\Carbon::parse($payroll->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($payroll->end_date)->format('M d, Y') }}</div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="fw-800 text-uppercase small text-muted mb-3">Revenue Components</h6>
                            <table class="table table-luxury border rounded-3 overflow-hidden">
                                <thead><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
                                <tbody>
                                    <tr><td class="text-muted">Basic Base Salary</td><td class="text-end fw-bold">Ksh {{ number_format($payroll->basic_salary, 2) }}</td></tr>
                                    <tr><td class="text-muted">Total Allowances</td><td class="text-end fw-bold text-success">+ {{ number_format($payroll->allowances, 2) }}</td></tr>
                                    <tr class="bg-light">
                                        <td class="fw-bold">Gross Earnings</td>
                                        <td class="text-end fw-bold">Ksh {{ number_format($payroll->basic_salary + $payroll->allowances, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6 class="fw-800 text-uppercase small text-muted mb-3">Statutory Deductions</h6>
                            <table class="table table-luxury border rounded-3 overflow-hidden">
                                <thead><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
                                <tbody>
                                    <tr><td class="text-muted">PAYE / Statutory Tax</td><td class="text-end fw-bold text-danger">- {{ number_format($payroll->deductions, 2) }}</td></tr>
                                    <tr><td class="text-muted">Other Penalties</td><td class="text-end fw-bold text-danger">- 0.00</td></tr>
                                    <tr class="bg-light">
                                        <td class="fw-bold">Total Withheld</td>
                                        <td class="text-end fw-bold text-danger">Ksh {{ number_format($payroll->deductions, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="net-banner mt-5">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <h6 class="text-white-50 text-uppercase fw-bold small mb-1">Final Net Disbursable</h6>
                                <h1 class="display-5 fw-900 mb-0">Ksh {{ number_format($payroll->net_salary, 2) }}</h1>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="badge bg-white text-dark px-4 py-2 rounded-pill fw-bold text-uppercase">
                                    Status: {{ $payroll->status }}
                                </div>
                                <p class="small text-white-50 mt-2 mb-0">Paid via: {{ $payroll->notes ?? 'Electronic Bank Transfer' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card audit-card border-start border-primary border-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold"><i class='bx bx-notepad me-2 text-primary'></i>Administrative Notes</h6>
                    <p class="text-muted mb-0 small">{{ $payroll->notes ?: 'No administrative remarks attached to this financial record.' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card audit-card mb-4 overflow-hidden">
                <div class="p-4 text-center bg-light border-bottom">
                    <div class="avatar-lg mx-auto mb-3" style="width: 80px; height: 80px; background: var(--primary-gradient); border-radius: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: bold;">
                        {{ substr($payroll->staff->first_name, 0, 1) }}
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $payroll->staff->first_name }} {{ $payroll->staff->last_name }}</h5>
                    <p class="text-muted small mb-0">{{ $payroll->staff->designation }}</p>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Staff Code</span>
                        <span class="fw-bold small">{{ $payroll->staff->staff_code }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Department</span>
                        <span class="fw-bold small">{{ $payroll->staff->department->name ?? 'Unassigned' }}</span>
                    </div>
                </div>
            </div>

            <div class="card audit-card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 small text-uppercase">Cycle Metadata</h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="stats-bubble">
                                <div class="text-muted extra-small">DAYS</div>
                                <div class="fw-bold">{{ \Carbon\Carbon::parse($payroll->start_date)->diffInDays($payroll->end_date) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-bubble">
                                <div class="text-muted extra-small">TYPE</div>
                                <div class="fw-bold">Monthly</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card audit-card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 small text-uppercase">System Audit</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="action-fab bg-light-success text-success me-3"><i class='bx bx-check-shield'></i></div>
                        <div>
                            <div class="fw-bold small">Authorized By</div>
                            <div class="text-muted extra-small">{{ $payroll->creator->name ?? 'System Admin' }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="action-fab bg-light-info text-info me-3"><i class='bx bx-time'></i></div>
                        <div>
                            <div class="fw-bold small">Log Created</div>
                            <div class="text-muted extra-small">{{ $payroll->created_at->format('M d, Y @ H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
