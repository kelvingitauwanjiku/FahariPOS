@extends('layouts.app')

@section('title', 'Currency Details')

@section('content')

<style>
    /* Modern card style */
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
    /* KPI hover */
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

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3 mb-4">

        <div class="col">
            <div class="card card-modern kpi-card border-start border-primary border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Currency Code</p>
                    <h4 class="my-1 text-primary fw-bold">{{ $currency->code }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Currency Symbol</p>
                    <h4 class="my-1 text-success fw-bold">{{ $currency->symbol ?? '-' }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Status</p>
                    <h4 class="my-1 text-warning fw-bold">
                        @if($currency->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <!-- ======= Currency Details ======= -->
    <div class="card card-modern mb-4">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Currency Details</h5>
            <div>
                <a href="{{ route('currencies.edit', $currency->id) }}" class="btn btn-warning btn-modern me-2"><i class="bx bx-edit-alt"></i> Edit</a>
                <a href="{{ route('currencies.index') }}" class="btn btn-secondary btn-modern"><i class="bx bx-arrow-back"></i> Back</a>
            </div>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Name:</dt>
                <dd class="col-sm-9">{{ $currency->name }}</dd>

                <dt class="col-sm-3">Code:</dt>
                <dd class="col-sm-9">{{ $currency->code }}</dd>

                <dt class="col-sm-3">Symbol:</dt>
                <dd class="col-sm-9">{{ $currency->symbol ?? '-' }}</dd>

                <dt class="col-sm-3">Description:</dt>
                <dd class="col-sm-9">{{ $currency->description ?? '-' }}</dd>

                <dt class="col-sm-3">Created By:</dt>
                <dd class="col-sm-9">{{ $currency->creator?->name ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Updated By:</dt>
                <dd class="col-sm-9">{{ $currency->updater?->name ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Created At:</dt>
                <dd class="col-sm-9">{{ $currency->created_at->format('d M Y, h:i A') }}</dd>

                <dt class="col-sm-3">Updated At:</dt>
                <dd class="col-sm-9">{{ $currency->updated_at->format('d M Y, h:i A') }}</dd>
            </dl>
        </div>
    </div>

    <!-- ======= Products Using This Currency ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0 fw-bold">Products Using This Currency</h5>
        </div>
        <div class="card-body">
            @if($currency->products && $currency->products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Unit</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($currency->products as $index => $product)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->sku ?? '-' }}</td>
                                    <td>{{ $product->unit?->name ?? '-' }}</td>
                                    <td>{{ $currency->symbol ?? '' }}{{ number_format($product->selling_price ?? 0, 2) }}</td>
                                    <td>
                                        @if($product->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No products are currently using this currency.</p>
            @endif
        </div>
    </div>

</div>

@endsection
