@extends('layouts.app')

@section('title', 'Expense Category Details')

@section('content')

<style>
    /* Modern card shadow */
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        transition: 0.25s ease-in-out;
    }

    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.10);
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
</style>

<div class="page-content">

    <!-- ======= KPIs ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-3 mb-4">

        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Expenses</p>
                    <h4 class="my-1 text-info fw-bold">{{ $kpis['total_expenses'] ?? 0 }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Amount</p>
                    <h4 class="my-1 text-success fw-bold">Ksh{{ number_format($kpis['total_amount'] ?? 0, 2) }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Active Status</p>
                    <h4 class="my-1 text-warning fw-bold">
                        @if($expenseCategory->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <!-- ======= CATEGORY DETAILS ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bx bx-info-circle"></i> Expense Category Details</h5>
            <div>
                <a href="{{ route('expense-categories.edit', $expenseCategory->id) }}" class="btn btn-warning btn-modern">
                    <i class="bx bx-edit-alt"></i> Edit
                </a>
                <a href="{{ route('expense-categories.index') }}" class="btn btn-secondary btn-modern">
                    <i class="bx bx-arrow-back"></i> Back
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <h6 class="text-secondary">Category Name</h6>
                    <p class="fw-semibold">{{ $expenseCategory->name }}</p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-secondary">Status</h6>
                    @if($expenseCategory->status === 'active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>

                <div class="col-md-12">
                    <h6 class="text-secondary">Description</h6>
                    <p>{{ $expenseCategory->description ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-secondary">Created By</h6>
                    <p>{{ $expenseCategory->creator?->name ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-secondary">Updated By</h6>
                    <p>{{ $expenseCategory->updater?->name ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-secondary">Created At</h6>
                    <p>{{ $expenseCategory->created_at->format('d M, Y H:i') }}</p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-secondary">Updated At</h6>
                    <p>{{ $expenseCategory->updated_at?->format('d M, Y H:i') ?? '-' }}</p>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection
