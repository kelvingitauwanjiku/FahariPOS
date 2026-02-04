@extends('layouts.app')

@section('title', 'Generate Strategic Payroll')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; }

    .main-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
    }

    .form-label {
        font-weight: 700;
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .input-group-text {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #64748b;
        font-weight: 600;
    }

    .calculation-sidebar {
        background: #1e293b;
        color: white;
        border-radius: 24px;
        padding: 30px;
        position: sticky;
        top: 20px;
    }

    .calc-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }

    .net-salary-display {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
        border: 1px dashed rgba(255, 255, 255, 0.3);
    }

    .btn-generate {
        background: var(--primary-gradient);
        border: none;
        border-radius: 14px;
        padding: 16px;
        width: 100%;
        font-weight: 700;
        color: white;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Payroll Generation</h2>
            <p class="text-muted mb-0">Disburse compensation with precision and audit trails</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('payroll.index') }}" class="btn btn-light rounded-pill px-4 border">
                <i class="bx bx-arrow-back me-1"></i> Back to List
            </a>
        </div>
    </div>

    <form action="{{ route('payroll.store') }}" method="POST" id="payrollForm">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card main-card">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="fw-bold mb-4 text-dark"><i class='bx bx-user-circle me-2 text-primary'></i>Employee & Period</h5>

                        <div class="row g-4 mb-5">
                            <div class="col-md-12">
                                <label class="form-label">Select Staff Member</label>
                                <select name="staff_id" id="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required>
                                    <option value="">Choose Employee...</option>
                                    @foreach($staffs as $staff)
                                        <option value="{{ $staff->id }}" data-salary="{{ $staff->salary }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->first_name }} {{ $staff->last_name }} (Current Base: {{ number_format($staff->salary) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cycle Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-01')) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Cycle End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', date('Y-m-t')) }}" required>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4 text-dark"><i class='bx bx-calculator me-2 text-primary'></i>Earnings & Deductions</h5>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Base Salary (Gross)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Ksh</span>
                                    <input type="number" name="basic_salary" id="basic_salary" class="form-control" step="0.01" value="{{ old('basic_salary', 0) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Total Allowances</label>
                                <div class="input-group">
                                    <span class="input-group-text">+</span>
                                    <input type="number" name="allowances" id="allowances" class="form-control" step="0.01" value="{{ old('allowances', 0) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Statutory Deductions (Tax/Insurance)</label>
                                <div class="input-group">
                                    <span class="input-group-text text-danger">-</span>
                                    <input type="number" name="deductions" id="deductions" class="form-control" step="0.01" value="{{ old('deductions', 0) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending">Pending Review</option>
                                    <option value="paid">Mark as Paid</option>
                                    <option value="partial">Partial Payment</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Payment Method & Reference</label>
                                <input type="text" name="notes" class="form-control" placeholder="Bank Transfer Ref #, Cheque No, etc.">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="calculation-sidebar shadow-lg">
                    <h5 class="fw-bold mb-4 border-bottom border-secondary pb-3">Net Pay Summary</h5>

                    <div class="calc-row">
                        <span class="text-secondary">Gross Salary</span>
                        <span id="label_gross">0.00</span>
                    </div>
                    <div class="calc-row">
                        <span class="text-secondary">Total Additions</span>
                        <span class="text-success" id="label_allowances">+ 0.00</span>
                    </div>
                    <div class="calc-row">
                        <span class="text-secondary">Total Deductions</span>
                        <span class="text-danger" id="label_deductions">- 0.00</span>
                    </div>

                    <div class="net-salary-display">
                        <div class="small text-secondary mb-1">Final Disbursable Amount</div>
                        <h2 class="fw-bold mb-0" id="label_net">Ksh 0.00</h2>
                        <input type="hidden" name="net_salary" id="net_salary_input" value="0">
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-generate">
                            <i class='bx bx-rocket me-2'></i> Authorize Payroll
                        </button>
                    </div>

                    <p class="text-center small text-secondary mt-3 mb-0">
                        <i class='bx bx-shield-check'></i> Secure Financial Transaction
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const staffSelect = document.getElementById('staff_id');
        const basicInput = document.getElementById('basic_salary');
        const allowanceInput = document.getElementById('allowances');
        const deductionInput = document.getElementById('deductions');

        const labelGross = document.getElementById('label_gross');
        const labelAllow = document.getElementById('label_allowances');
        const labelDeduct = document.getElementById('label_deductions');
        const labelNet = document.getElementById('label_net');
        const netInput = document.getElementById('net_salary_input');

        function calculateNet() {
            let gross = parseFloat(basicInput.value) || 0;
            let allow = parseFloat(allowanceInput.value) || 0;
            let deduct = parseFloat(deductionInput.value) || 0;

            let net = (gross + allow) - deduct;

            labelGross.innerText = gross.toLocaleString();
            labelAllow.innerText = '+ ' + allow.toLocaleString();
            labelDeduct.innerText = '- ' + deduct.toLocaleString();
            labelNet.innerText = 'Ksh ' + net.toLocaleString(undefined, {minimumFractionDigits: 2});
            netInput.value = net.toFixed(2);
        }

        staffSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const baseSalary = selected.getAttribute('data-salary');
            if(baseSalary) {
                basicInput.value = baseSalary;
                calculateNet();
            }
        });

        [basicInput, allowanceInput, deductionInput].forEach(input => {
            input.addEventListener('input', calculateNet);
        });
    });
</script>
@endsection
