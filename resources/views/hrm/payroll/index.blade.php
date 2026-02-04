@extends('layouts.app')

@section('title', 'Financial Intelligence Ledger')

@section('content')

<style>
    :root {
        --primary-accent: #6366f1;
        --success-accent: #10b981;
        --glass: rgba(255, 255, 255, 0.95);
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 40px; }

    /* KPI Cards with Depth */
    .kpi-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,0.03);
        box-shadow: 0 10px 20px rgba(0,0,0,0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
    }

    /* Modern Table Architecture */
    .ledger-wrapper {
        background: var(--glass);
        backdrop-filter: blur(12px);
        border-radius: 28px;
        border: 1px solid white;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .table-intel thead th {
        background: #fcfdfe;
        padding: 20px;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 1px;
        color: #94a3b8;
        border-bottom: 1px solid #f1f5f9;
        text-transform: uppercase;
    }

    .table-intel tbody td {
        padding: 20px;
        vertical-align: middle;
        color: #1e293b;
        font-size: 0.85rem;
    }

    /* Currency Styling */
    .currency-symbol { font-size: 0.7rem; color: #94a3b8; margin-right: 2px; }
    .amount-value { font-weight: 700; font-family: 'Inter', sans-serif; letter-spacing: -0.5px; }

    /* Custom Buttons */
    .btn-circle {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
    }

    .btn-circle:hover {
        background: var(--primary-accent);
        color: white;
        border-color: var(--primary-accent);
        transform: scale(1.1);
    }

    /* Status Pills */
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }

    .badge-soft {
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
    }

    .badge-soft-success { background: #ecfdf5; color: #065f46; }
    .badge-soft-warning { background: #fffbeb; color: #92400e; }
</style>

<div class="page-content">

    <div class="row align-items-center mb-4">
        <div class="col">
            <h1 class="h3 fw-bold text-slate-900 mb-1">Payroll Intelligence</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item small text-muted">Finance</li>
                    <li class="breadcrumb-item small active fw-bold" aria-current="page">Disbursements</li>
                </ol>
            </nav>
        </div>
        <div class="col-auto">
            <div class="d-flex gap-2">
                <button class="btn btn-white border rounded-pill px-4 fw-bold small shadow-sm">
                    <i class='bx bx-export me-1'></i> Export CSV
                </button>
                @if(auth()->user()->hasPermission('payroll.create'))
                <a href="{{ route('payroll.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bx bx-plus me-1"></i> New Entry
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="kpi-container">
        @foreach($stats as $stat)
        <div class="stat-card">
            <div class="d-flex justify-content-between mb-3">
                <div class="btn-circle" style="background: {{ $stat['bg'] }}; color: {{ $stat['text'] }}; border:none;">
                    <i class='bx {{ $stat['icon'] }}'></i>
                </div>
                <span class="text-success small fw-bold mt-1"><i class='bx bx-trending-up'></i> Live</span>
            </div>
            <h6 class="text-muted small fw-bold text-uppercase mb-1">{{ $stat['label'] }}</h6>
            <h2 class="fw-900 mb-0">{{ number_format($stat['value']) }}</h2>
        </div>
        @endforeach
    </div>

    <div class="ledger-wrapper">
        <div class="table-responsive">
            <table class="table table-intel mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Employee Ledger</th>
                        <th>Cycle Period</th>
                        <th>Financials</th>
                        <th>Payment Status</th>
                        <th>Disbursed On</th>
                        <th class="text-end pe-4">Tools</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="staff-avatar-mini me-3 shadow-sm">
                                    {{ substr($payroll->staff->first_name, 0, 1) }}{{ substr($payroll->staff->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $payroll->staff->first_name }} {{ $payroll->staff->last_name }}</div>
                                    <div class="text-muted extra-small font-monospace">ID: {{ $payroll->staff->staff_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ \Carbon\Carbon::parse($payroll->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($payroll->end_date)->format('d M, Y') }}</div>
                            <span class="text-muted extra-small">Standard Monthly Cycle</span>
                        </td>
                        <td>
                            <div><span class="currency-symbol">KSH</span><span class="amount-value">{{ number_format($payroll->net_salary, 2) }}</span></div>
                            <span class="text-danger extra-small fw-bold">-{{ number_format($payroll->deductions, 2) }} Tax</span>
                        </td>
                        <td>
                            @php
                                $statusStyle = $payroll->status == 'paid' ? 'success' : 'warning';
                                $statusLabel = $payroll->status == 'paid' ? 'Settled' : 'In Queue';
                            @endphp
                            <div class="badge-soft badge-soft-{{ $statusStyle }}">
                                <span class="status-dot bg-{{ $statusStyle }}"></span>
                                {{ $statusLabel }}
                            </div>
                        </td>
                        <td>
                            <div class="small fw-600">{{ $payroll->payment_date ? \Carbon\Carbon::parse($payroll->payment_date)->format('d M, Y') : 'NOT RELEASED' }}</div>
                        </td>
                        <td class="pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('payroll.receipt', $payroll->id) }}" target="_blank" class="btn-circle" title="Print 80mm Receipt">
                                    <i class='bx bx-receipt'></i>
                                </a>

                                <a href="{{ route('payroll.show', $payroll->id) }}" class="btn-circle" title="View Audit">
                                    <i class='bx bx-file-find'></i>
                                </a>

                                @if(auth()->user()->hasPermission('payroll.edit'))
                                <a href="{{ route('payroll.edit', $payroll->id) }}" class="btn-circle text-warning" title="Modify">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                @endif

                                @if(auth()->user()->hasPermission('payroll.delete'))
                                <form action="{{ route('payroll.destroy', $payroll->id) }}" method="POST" class="delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-circle text-danger" title="Purge Record">
                                        <i class='bx bx-trash-alt'></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="py-4">
                                <i class='bx bx-folder-open display-1 text-light'></i>
                                <h5 class="text-muted mt-3">The financial ledger is currently empty.</h5>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted small">Showing {{ $payrolls->firstItem() }} to {{ $payrolls->lastItem() }} of {{ $payrolls->total() }} records</div>
        <div>{{ $payrolls->links() }}</div>
    </div>
</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Confirm Purge?',
                text: "This financial record will be permanently deleted from the audit log.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4338ca',
                cancelButtonColor: '#f1f5f9',
                confirmButtonText: 'Yes, Purge Record',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) this.submit();
            });
        });
    });
</script>
@endsection
