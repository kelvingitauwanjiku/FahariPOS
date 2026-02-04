@extends('layouts.app')

@section('title', 'Tax Details')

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
        box-shadow: 0 8px 26px rgba(0,0,0,0.1);
    }
    .kpi-card:hover h4 {
        transform: scale(1.06);
        transition: .2s ease-in-out;
    }
    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
    }
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-3 row-cols-xl-3 mb-4">
        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Taxes</p>
                    <h4 class="my-1 text-info fw-bold">{{ \App\Models\Tax::count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Active Taxes</p>
                    <h4 class="my-1 text-success fw-bold">{{ \App\Models\Tax::where('is_active', true)->count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Inactive Taxes</p>
                    <h4 class="my-1 text-danger fw-bold">{{ \App\Models\Tax::where('is_active', false)->count() }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= TAX DETAILS ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Tax Details: {{ $tax->name }}</h5>
            <div>
                {{-- <a href="{{ route('tax-rates.edit', $tax) }}" class="btn btn-warning btn-modern me-2">
                    <i class="bx bx-edit-alt"></i> Edit
                </a> --}}
                <a href="{{ route('tax-rates.index') }}" class="btn btn-secondary btn-modern">Back to List</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <p class="text-secondary mb-1">Name</p>
                    <h6 class="fw-bold">{{ $tax->name }}</h6>
                </div>
                <div class="col-md-4">
                    <p class="text-secondary mb-1">Code</p>
                    <h6 class="fw-bold">{{ $tax->code }}</h6>
                </div>
                <div class="col-md-4">
                    <p class="text-secondary mb-1">Rate (%)</p>
                    <h6 class="fw-bold">{{ number_format($tax->rate, 2) }}%</h6>
                </div>
                <div class="col-md-12">
                    <p class="text-secondary mb-1">Description</p>
                    <h6 class="fw-bold">{{ $tax->description ?? '-' }}</h6>
                </div>
                <div class="col-md-4">
                    <p class="text-secondary mb-1">Status</p>
                    @if ($tax->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
                <div class="col-md-4">
                    <p class="text-secondary mb-1">Created By</p>
                    <h6 class="fw-bold">{{ $tax->creator?->name ?? '-' }}</h6>
                </div>
                <div class="col-md-4">
                    <p class="text-secondary mb-1">Updated By</p>
                    <h6 class="fw-bold">{{ $tax->updater?->name ?? '-' }}</h6>
                </div>
                <div class="col-md-6">
                    <p class="text-secondary mb-1">Created At</p>
                    <h6 class="fw-bold"> {{ $tax->created_at?->format('d M, Y H:i') ?? '-' }}</h6>
                </div>
                <div class="col-md-6">
                    <p class="text-secondary mb-1">Updated At</p>
                    <h6 class="fw-bold">{{ $tax->updated_at?->format('d M, Y H:i') ?? '-' }}</h6>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
