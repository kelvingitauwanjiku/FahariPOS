@extends('layouts.app')

@section('title', 'Adjust Payroll Ledger')

@section('content')

<style>
    :root {
        --input-focus: #6366f1;
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 50px; }

    .edit-card {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
    }

    .form-label {
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        font-weight: 500;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--input-focus);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    /* Summary Sidebar */
    .summary-box {
        background: #1e293b;
        border-radius: 20px;
        color: white;
        padding: 30px;
        position: sticky;
        top: 20px;
    }

    .net-display {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -1px;
        color: #38bdf8;
    }

    .staff-mini-profile {
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        padding: 15px;
        margin-bottom: 20px;
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Adjust Disbursement</h2>
            <p class="text-muted mb-0 small">Modifying record for <strong>{{ $payroll->staff->first_name }} {{ $payroll->staff->last_name }}</strong></p>
        </div>
        <div class="col-auto">
            <a href="{{ route('payroll.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class='bx bx-arrow-back me-1'></i> Back to Ledger
            </a>
        </div>
    </div>

    <form action="{{ route('payroll.update', $payroll->id) }}" method="POST" id="payrollForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card edit-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-4">
                            <h5 class="fw-bold text-dark mb-2"><i class='bx bx-coin-stack me-2 text-primary'></i>Revenue Adjustments</h5>

                            <div class="col-md-12">
                                <label class="form-label">Target Employee</label>
                                <input type="text" class="form-control bg-light" value="{{ $payroll->staff->first_name }} {{ $payroll->staff->last_name }} ({{ $payroll->staff->staff_code }})" readonly>
                                <input type="hidden" name="staff_id" value="{{ $payroll->staff_id }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cycle Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ $payroll->start_date }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Cycle End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ $payroll->end_date }}" required>
                            </div>

                            <hr class="my-3 opacity-0">

                            <div class="col-md-6">
                                <label class="form-label text-success">Basic Salary (KSH)</label>
                                <input type="number" step="0.01" name="basic_salary" id="basic_salary" class="form-control calc-trigger" value="{{ $payroll->basic_salary }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-success">Allowances / Bonuses</label>
                                <input type="number" step="0.01" name="allowances" id="allowances" class="form-control calc-trigger" value="{{ $payroll->allowances }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label text-danger">Total Deductions / Tax (KSH)</label>
                                <input type="number" step="0.01" name="deductions" id="deductions" class="form-control calc-trigger" value="{{ $payroll->deductions }}">
                            </div>

                            <h5 class="fw-bold text-dark mt-5 mb-2"><i class='bx bx-badge-check me-2 text-primary'></i>Disbursement Status</h5>

                            <div class="col-md-6">
                                <label class="form-label">Release Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ $payroll->status == 'pending' ? 'selected' : '' }}>Pending Processing</option>
                                    <option value="paid" {{ $payroll->status == 'paid' ? 'selected' : '' }}>Paid / Disbursed</option>
                                    <option value="partial" {{ $payroll->status == 'partial' ? 'selected' : '' }}>Partial Payment</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Date</label>
                                <input type="date" name="payment_date" class="form-control" value="{{ $payroll->payment_date }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Internal Audit Notes</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Add notes about adjustments here...">{{ $payroll->notes }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-box">
                    <div class="staff-mini-profile">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">Editing Record for</div>
                        <div class="fw-bold">{{ $payroll->staff->first_name }} {{ $payroll->staff->last_name }}</div>
                        <div class="small text-info">{{ $payroll->staff->designation ?? 'Team Member' }}</div>
                    </div>

                    <div class="mb-4">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">New Calculated Net</div>
                        <div class="net-display" id="live_net">Ksh {{ number_format($payroll->net_salary, 2) }}</div>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                            Update Ledger Record
                        </button>
                        <p class="extra-small text-white-50 text-center px-3">
                            <i class='bx bx-info-circle'></i> This update will be logged under your administrator account for audit tracking.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const basicInput = document.getElementById('basic_salary');
        const allowanceInput = document.getElementById('allowances');
        const deductionInput = document.getElementById('deductions');
        const netDisplay = document.getElementById('live_net');

        function calculateLiveNet() {
            const basic = parseFloat(basicInput.value) || 0;
            const allowance = parseFloat(allowanceInput.value) || 0;
            const deduction = parseFloat(deductionInput.value) || 0;

            const net = (basic + allowance) - deduction;

            netDisplay.innerText = 'Ksh ' + net.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Add event listeners to all triggers
        document.querySelectorAll('.calc-trigger').forEach(input => {
            input.addEventListener('input', calculateLiveNet);
        });
    });
</script>
@endsection
