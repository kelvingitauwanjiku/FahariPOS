@extends('layouts.app')

@section('title', 'Purchase Details')

@section('content')

<style>
    .summary-card {
        border-radius: 12px;
        padding: 20px;
        background: #fff;
        transition: 0.3s;
    }
    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.07);
    }

    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .badge-paid { background:#d1fadf; color:#067647; }
    .badge-partial { background:#fff4d6; color:#a66e04; }
    .badge-pending { background:#ffe4e4; color:#d12929; }

    .timeline {
        border-left: 3px solid #ddd;
        padding-left: 15px;
        margin-left: 10px;
    }
    .timeline-item {
        margin-bottom: 15px;
        position: relative;
    }
    .timeline-item::before {
        content: '';
        width: 13px;
        height: 13px;
        background: #0d6efd;
        border-radius: 50%;
        position: absolute;
        left: -22px;
        top: 4px;
    }
</style>

<div class="page-content">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">
                <i class="bx bx-show"></i> Purchase Details
            </h4>

            <div>
                <a href="{{ route('purchases.print-invoice', $purchase->id) }}" class="btn btn-danger me-2">
                    <i class="bx bxs-file-pdf"></i> PDF
                </a>

                <a href="{{ route('purchases.print-receipt', $purchase->id) }}" class="btn btn-primary me-2">
                    <i class="bx bx-receipt"></i> Receipt
                </a>

                <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-warning me-2">
                    <i class="bx bx-edit"></i> Edit
                </a>

                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i> Back
                </a>
            </div>
        </div>

        {{-- STATUS CARD --}}
        <div class="summary-card mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-2">Invoice: {{ $purchase->invoice_number }}</h5>
                <p class="mb-1 text-muted">
                    <i class="bx bx-hash"></i> Reference: {{ $purchase->reference_number }}
                </p>
                <p class="mb-1 text-muted">
                    <i class="bx bx-calendar"></i> Date: {{ $purchase->purchase_date->format('d M Y') }}
                </p>
            </div>

            <div>
                @if ($purchase->status == 'paid')
                    <span class="badge-status badge-paid">Paid</span>
                @elseif ($purchase->status == 'partial')
                    <span class="badge-status badge-partial">Partially Paid</span>
                @else
                    <span class="badge-status badge-pending">Pending</span>
                @endif
            </div>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1">Subtotal</h6>
                    <h4 class="fw-bold">KES {{ number_format($purchase->sub_total, 2) }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1">Tax</h6>
                    <h4 class="fw-bold text-primary">KES {{ number_format($purchase->tax_amount, 2) }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1">Discount</h6>
                    <h4 class="fw-bold text-warning">KES {{ number_format($purchase->discount, 2) }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1">Total Amount</h6>
                    <h4 class="fw-bold text-success">KES {{ number_format($purchase->total_amount, 2) }}</h4>
                </div>
            </div>
        </div>

        {{-- SECOND SUMMARY --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1"><i class="bx bx-wallet"></i> Paid Amount</h6>
                    <h4 class="fw-bold text-success">KES {{ number_format($purchase->paid_amount, 2) }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1"><i class="bx bx-money"></i> Due Amount</h6>
                    <h4 class="fw-bold text-danger">KES {{ number_format($purchase->due_amount, 2) }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card text-center">
                    <h6 class="text-muted mb-1"><i class="bx bx-credit-card"></i> Payment Status</h6>
                    <h4 class="fw-bold">
                        @if($purchase->paid_amount > $purchase->total_amount)
                            <span class="text-info">Overpaid</span>
                        @elseif($purchase->paid_amount == $purchase->total_amount)
                            <span class="text-success">Fully Paid</span>
                        @elseif($purchase->paid_amount == 0)
                            <span class="text-danger">Not Paid</span>
                        @else
                            <span class="text-warning">Partially Paid</span>
                        @endif
                    </h4>
                </div>
            </div>
        </div>

        {{-- GRID: LEFT: ITEMS --- RIGHT: DETAILS --}}
        <div class="row">

            {{-- ITEMS TABLE --}}
            <div class="col-md-8 mb-4">
                <div class="card shadow-sm p-3">
                    <h5 class="fw-bold mb-3"><i class="bx bx-package"></i> Purchased Items</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Tax</th>
                                    <th>Disc</th>
                                    <th>Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($purchase->items as $item)
                                <tr>
                                    <td>
                                        <img src="{{ $item->product->image }}"
                                             style="width:45px;height:45px;border-radius:5px;">
                                    </td>
                                    <td class="fw-bold">{{ $item->product->product_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>KES {{ number_format($item->unit_price, 2) }}</td>
                                    <td>KES {{ number_format($item->tax_amount, 2) }}</td>
                                    <td>KES {{ number_format($item->discount, 2) }}</td>
                                    <td class="fw-bold text-success">
                                        KES {{ number_format($item->total, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="6" class="text-end">Grand Total</th>
                                    <th class="fw-bold text-success">
                                        KES {{ number_format($purchase->total_amount, 2) }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDE: DETAILS --}}
            <div class="col-md-4">

                {{-- SUPPLIER --}}
                <div class="card shadow-sm p-3 mb-4">
                    <h5 class="fw-bold"><i class="bx bx-user"></i> Supplier Information</h5>
                    <hr>
                    <p class="mb-1"><strong>Name:</strong> {{ $purchase->supplier->company_name }}</p>
                    <p class="mb-1"><strong>Phone:</strong> {{ $purchase->supplier->phone }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $purchase->supplier->email }}</p>
                    <p><strong>Address:</strong> {{ $purchase->supplier->address }}</p>
                </div>

                {{-- WAREHOUSE --}}
                <div class="card shadow-sm p-3 mb-4">
                    <h5 class="fw-bold"><i class="bx bx-home"></i> Warehouse</h5>
                    <hr>
                    @if ($purchase->warehouse)
                        <p class="mb-1"><strong>Warehouse:</strong> {{ $purchase->warehouse->name }}</p>
                        <p class="mb-1"><strong>Location:</strong> {{ $purchase->warehouse->location }}</p>
                    @else
                        <p class="text-muted">No warehouse assigned</p>
                    @endif
                </div>

                {{-- NOTES --}}
                <div class="card shadow-sm p-3 mb-4">
                    <h5 class="fw-bold"><i class="bx bx-note"></i> Notes</h5>
                    <hr>
                    <p>{{ $purchase->notes ?? 'No additional notes' }}</p>
                </div>

                {{-- TIMELINE --}}
                <div class="card shadow-sm p-3 mb-4">
                    <h5 class="fw-bold"><i class="bx bx-time"></i> Timeline</h5>
                    <hr>

                    <div class="timeline">
                        <div class="timeline-item">
                            <strong>Created:</strong>
                            <p class="text-muted">{{ $purchase->created_at->format('d M Y, h:i A') }}</p>
                        </div>

                        <div class="timeline-item">
                            <strong>Last Updated:</strong>
                            <p class="text-muted">{{ $purchase->updated_at->format('d M Y, h:i A') }}</p>
                        </div>

                        @if($purchase->paid_amount > 0)
                        <div class="timeline-item">
                            <strong>Initial Payment:</strong>
                            <p class="text-muted">KES {{ number_format($purchase->paid_amount, 2) }}</p>
                        </div>
                        @endif
                    </div>

                </div>

            </div>
        </div>

</div>

@endsection
