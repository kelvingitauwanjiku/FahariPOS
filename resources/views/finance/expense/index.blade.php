@extends('layouts.app')

@section('title', 'Expenses')

@section('content')

<style>
    /* Modern card shadow */
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: 0.25s ease-in-out;
    }
    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 26px rgba(0,0,0,0.10);
    }

    /* KPI hover */
    .kpi-card:hover h4 {
        transform: scale(1.06);
        transition: 0.2s ease-in-out;
    }

    /* Table modern look */
    table.table-modern thead {
        background: #f7f9fc;
        border-bottom: 2px solid #e6e9ef;
    }
    table.table-modern tbody tr {
        transition: 0.2s ease;
    }
    table.table-modern tbody tr:hover {
        background: #f5fafe;
    }

    /* Badge rounded */
    .badge {
        border-radius: 30px !important;
        padding: 6px 14px;
        font-size: 0.75rem;
    }

    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
    }

    .progress {
        height: 10px;
        border-radius: 20px;
    }

    .filter-select {
        max-width: 200px;
        margin-right: 10px;
    }
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-4">

        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-secondary">Total Expenses</p>
                        <h4 class="my-1 text-info fw-bold">{{ number_format($kpis['total_expenses'], 2) }}</h4>
                    </div>
                    <i class="bx bx-money fs-2 text-info"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-secondary">Total Paid</p>
                        <h4 class="my-1 text-success fw-bold">{{ number_format($kpis['total_paid'], 2) }}</h4>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-success" role="progressbar"
                                 style="width: {{ $kpis['total_expenses'] > 0 ? ($kpis['total_paid']/$kpis['total_expenses'])*100 : 0 }}%"></div>
                        </div>
                    </div>
                    <i class="bx bx-check-circle fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-secondary">Total Due</p>
                        <h4 class="my-1 text-warning fw-bold">{{ number_format($kpis['total_due'], 2) }}</h4>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-warning" role="progressbar"
                                 style="width: {{ $kpis['total_expenses'] > 0 ? ($kpis['total_due']/$kpis['total_expenses'])*100 : 0 }}%"></div>
                        </div>
                    </div>
                    <i class="bx bx-time fs-2 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 text-secondary">Pending Expenses</p>
                        <h4 class="my-1 text-danger fw-bold">{{ $kpis['pending_count'] }}</h4>
                    </div>
                    <i class="bx bx-error fs-2 text-danger"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- ======= FILTERS ======= -->
    <div class="d-flex align-items-center mt-4 flex-wrap">
        <select class="form-select filter-select" id="filterStatus">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="partial">Partial</option>
            <option value="paid">Paid</option>
        </select>

        <select class="form-select filter-select" id="filterCategory">
            <option value="">All Categories</option>
            @foreach(\App\Models\ExpenseCategory::all() as $cat)
                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
            @endforeach
        </select>

        <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-modern ms-auto">
            <i class="bx bx-plus-lg"></i> Add Expense
        </a>
    </div>

    <!-- ======= EXPENSES TABLE ======= -->
    <div class="card card-modern mt-3">
        <div class="card-body table-responsive">
            <table class="table table-modern table-bordered align-middle" id="expensesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Payment Method</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($expenses as $expense)
                        <tr data-status="{{ $expense->status }}" data-category="{{ $expense->category?->name }}">
                            <td>{{ $loop->iteration + ($expenses->currentPage() - 1) * $expenses->perPage() }}</td>
                            <td class="fw-semibold">{{ $expense->title }}</td>
                            <td>{{ $expense->category?->name ?? '-' }}</td>
                            <td>{{ number_format($expense->amount, 2) }}</td>
                            <td>{{ number_format($expense->paid_amount, 2) }}</td>
                            <td>{{ number_format($expense->due_amount, 2) }}</td>
                            <td>
                                @if ($expense->status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($expense->status === 'partial')
                                    <span class="badge bg-warning">Partial</span>
                                @else
                                    <span class="badge bg-danger">Pending</span>
                                @endif
                            </td>
                            <td>{{ $expense->payment_method ?? '-' }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="fw-bold">
                    <tr>
                        <td colspan="3">Totals</td>
                        <td>{{ number_format($expenses->sum('amount'), 2) }}</td>
                        <td>{{ number_format($expenses->sum('paid_amount'), 2) }}</td>
                        <td>{{ number_format($expenses->sum('due_amount'), 2) }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>

            <div class="mt-3">
                {{ $expenses->links() }}
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2600,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endif

    // Delete confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This action is permanent.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d'
            }).then(result => {
                if(result.isConfirmed) form.submit();
            });
        });
    });

    // Filter table rows
    const statusFilter = document.getElementById('filterStatus');
    const categoryFilter = document.getElementById('filterCategory');
    const table = document.getElementById('expensesTable').getElementsByTagName('tbody')[0];

    function filterTable() {
        const status = statusFilter.value;
        const category = categoryFilter.value;

        Array.from(table.rows).forEach(row => {
            const rowStatus = row.dataset.status;
            const rowCategory = row.dataset.category;

            if ((status === '' || rowStatus === status) &&
                (category === '' || rowCategory === category)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    statusFilter.addEventListener('change', filterTable);
    categoryFilter.addEventListener('change', filterTable);
});
</script>
@endsection
