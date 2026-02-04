@extends('layouts.app')

@section('title', 'Sale Details')

@section('content')

<div class="page-content">

    <!-- ============================
         TOP BAR + ACTION BUTTONS
    ============================= -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-primary mb-1">
                <i class="bx bx-receipt me-2"></i> Sale Details — {{ $sale->invoice_no }}
            </h3>
            <span class="badge bg-dark px-3 py-2 text-uppercase">{{ $sale->status }}</span>
        </div>

        <div>
            <a href="{{ route('sales.print-invoice', $sale->id) }}" target="_blank"
               class="btn btn-outline-primary btn-sm me-2">
                <i class="bx bx-printer me-1"></i> Print Invoice
            </a>

            <a href="{{ route('sales.print-receipt', $sale->id) }}" target="_blank"
               class="btn btn-outline-success btn-sm me-2">
                <i class="bx bx-receipt me-1"></i> Print Receipt
            </a>

            <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-warning btn-sm me-2">
                <i class="bx bx-edit me-1"></i> Edit
            </a>

            <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-sm">
                <i class="bx bx-arrow-back"></i>
            </a>
        </div>
    </div>


    <!-- ============================
         KPI SUMMARY CARDS
    ============================= -->
    <div class="row mb-4">

        <!-- Total Amount -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 kpi-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary">
                        <i class="bx bx-credit-card"></i>
                    </div>
                    <div class="ms-3">
                        <h6>Total Amount</h6>
                        <h4 class="text-primary fw-bold">KES {{ number_format($sale->total_amount,2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paid -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 kpi-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success">
                        <i class="bx bx-wallet"></i>
                    </div>
                    <div class="ms-3">
                        <h6>Paid</h6>
                        <h4 class="text-success fw-bold">KES {{ number_format($sale->paid_amount,2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Due -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 kpi-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-danger bg-opacity-10 text-danger">
                        <i class="bx bx-error-circle"></i>
                    </div>
                    <div class="ms-3">
                        <h6>Amount Due</h6>
                        <h4 class="text-danger fw-bold">KES {{ number_format($sale->due_amount,2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 kpi-card">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-wrapper bg-info bg-opacity-10 text-info">
                        <i class="bx bx-shopping-bag"></i>
                    </div>
                    <div class="ms-3">
                        <h6>Total Items</h6>
                        <h4 class="text-info fw-bold">{{ $sale->items->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- ============================
          SALE META INFORMATION
    ============================= -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Customer Details</div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $sale->customer->name ?? 'Walk-in Customer' }}</p>
                    <p><strong>Phone:</strong> {{ $sale->customer->phone ?? '—' }}</p>
                    <p><strong>Email:</strong> {{ $sale->customer->email ?? '—' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Sale Information</div>
                <div class="card-body">
                    <p><strong>Invoice No:</strong> {{ $sale->invoice_no }}</p>
                    <p><strong>Date:</strong> {{ $sale->sale_date }}</p>
                    <p><strong>Channel:</strong> {{ strtoupper($sale->channel) }}</p>
                    <p>
                        <strong>Status:</strong>
                        <span class="badge bg-dark">{{ $sale->status }}</span>
                    </p>
                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Warehouse & Staff</div>
                <div class="card-body">
                    <p><strong>Warehouse:</strong> {{ $sale->warehouse->name ?? '—' }}</p>
                    <p><strong>Processed By:</strong> {{ $sale->user->name }}</p>
                    <p><strong>Device ID:</strong> {{ $sale->device_id ?? '—' }}</p>
                </div>
            </div>
        </div>

    </div>



    <!-- ============================
          SOLD ITEMS TABLE
    ============================= -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="bx bx-cart me-2"></i> Sold Items
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th width="100">Qty</th>
                            <th width="120">Price</th>
                            <th width="120">Discount</th>
                            <th width="120">Tax</th>
                            <th width="120">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sale->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product->name }}</strong><br>
                                <small class="text-muted">{{ $item->product->sku }}</small>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>KES {{ number_format($item->charged_price,2) }}</td>
                            <td>KES {{ number_format($item->discount,2) }}</td>
                            <td>KES {{ number_format($item->tax_amount,2) }}</td>
                            <td class="fw-bold text-primary">
                                KES {{ number_format($item->total,2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5" class="text-end">Grand Total:</th>
                            <th class="text-primary fw-bold">KES {{ number_format($sale->total_amount,2) }}</th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
    </div>



    <!-- ============================
         PAYMENT RECORDS TABLE
    ============================= -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-success text-white fw-bold">
            <i class="bx bx-wallet me-2"></i> Payments
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Method</th>
                        <th width="120">Amount</th>
                        <th width="150">Reference</th>
                        <th width="120">Type</th>
                        <th width="180">Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sale->payments as $payment)
                        <tr>
                            <td>{{ $payment->paymentMethod->name ?? '—' }}</td>
                            <td class="fw-bold text-success">KES {{ number_format($payment->amount,2) }}</td>
                            <td>{{ $payment->reference ?? '—' }}</td>
                            <td>
                                <span class="badge bg-dark">{{ $payment->type }}</span>
                            </td>
                            <td>{{ $payment->created_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">
                                <i>No payments recorded</i>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



    <!-- ============================
         NOTES + METADATA
    ============================= -->
    @if($sale->notes || $sale->metadata)
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light fw-bold">
            <i class="bx bx-detail me-2"></i> Additional Information
        </div>

        <div class="card-body">
            @if($sale->notes)
                <p><strong>Notes:</strong><br>{{ $sale->notes }}</p>
            @endif

            @if($sale->metadata)
                <p><strong>Metadata (JSON):</strong></p>
                <pre class="bg-dark text-white p-3 rounded">
{{ json_encode($sale->metadata, JSON_PRETTY_PRINT) }}
                </pre>
            @endif
        </div>
    </div>
    @endif


</div>


<style>
    .kpi-card .icon-wrapper {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
    }
</style>

@endsection
