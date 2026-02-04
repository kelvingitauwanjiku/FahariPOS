@extends('layouts.app')

@section('title', 'Expense Details')

@section('content')

<style>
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
    .kpi-card:hover h4 {
        transform: scale(1.06);
        transition: .2s ease-in-out;
    }
    .badge {
        border-radius: 30px !important;
        padding: 6px 14px;
        font-size: 0.75rem;
    }
    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
    }
    .info-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.875rem;
    }
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-3 mb-4">
        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Amount</p>
                    <h4 class="my-1 text-info fw-bold">Ksh {{ number_format($expense->amount, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Paid Amount</p>
                    <h4 class="my-1 text-success fw-bold">Ksh {{ number_format($expense->paid_amount ?? 0, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Due Amount</p>
                    <h4 class="my-1 text-warning fw-bold">Ksh {{ number_format(max($expense->amount - $expense->paid_amount,0), 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= EXPENSE DETAILS ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bx bx-receipt"></i> Expense Details</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-warning btn-modern">
                    <i class="bx bx-edit-alt"></i> Edit
                </a>
                <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-modern">
                        <i class="bx bx-trash"></i> Delete
                    </button>
                </form>
                <a href="{{ route('expenses.index') }}" class="btn btn-secondary btn-modern">
                    <i class="bx bx-arrow-back"></i> Back
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <p class="info-label">Title</p>
                    <h6 class="fw-semibold">{{ $expense->title }}</h6>
                </div>

                <div class="col-md-6">
                    <p class="info-label">Category</p>
                    <h6 class="fw-semibold">{{ $expense->category?->name ?? '-' }}</h6>
                </div>

                <div class="col-md-4">
                    <p class="info-label">Payment Method</p>
                    <h6 class="fw-semibold">{{ $expense->payment_method ?? '-' }}</h6>
                </div>

                <div class="col-md-4">
                    <p class="info-label">Status</p>
                    @if($expense->status == 'paid')
                        <span class="badge bg-success">Paid</span>
                    @elseif($expense->status == 'partial')
                        <span class="badge bg-warning">Partial</span>
                    @else
                        <span class="badge bg-danger">Pending</span>
                    @endif
                </div>

                <div class="col-md-4">
                    <p class="info-label">Date</p>
                    <h6 class="fw-semibold">{{ $expense->created_at->format('d M Y') }}</h6>
                </div>

                <div class="col-md-6">
                    <p class="info-label">Created By</p>
                    <h6 class="fw-semibold">{{ $expense->creator?->name ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <p class="info-label">Last Updated By</p>
                    <h6 class="fw-semibold">{{ $expense->updater?->name ?? '-' }}</h6>
                </div>

                <div class="col-12 mt-3">
                    <p class="info-label">Notes</p>
                    <div class="p-3 border rounded bg-light">{{ $expense->notes ?? '-' }}</div>
                </div>

            </div>
        </div>
    </div>

</div>

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delete confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This action is permanent.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
            }).then(result => {
                if(result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection

@endsection
