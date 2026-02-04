@extends('layouts.app')

@section('title', 'Sale Return Details')

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bx bx-rotate-left me-2"></i> Sale Return Details</h4>
            <a href="{{ route('sale-returns.index') }}" class="btn btn-light btn-sm"><i class="bx bx-arrow-back me-1"></i> Back to Returns</a>
        </div>
        <div class="card-body">
            {{-- RETURN INFO --}}
            <div class="row mb-4">
                <div class="col-md-3"><strong>Invoice:</strong> {{ $saleReturn->invoice_no }}</div>
                <div class="col-md-3"><strong>Sale:</strong> {{ $saleReturn->sale?->invoice_no ?? '-' }}</div>
                <div class="col-md-3"><strong>Customer:</strong> {{ $saleReturn->customer?->name ?? 'Walk-in' }}</div>
                <div class="col-md-3"><strong>Warehouse:</strong> {{ $saleReturn->warehouse?->name ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3"><strong>Date:</strong> {{ \Carbon\Carbon::parse($saleReturn->created_at)->format('d M Y H:i') }}</div>
                <div class="col-md-3"><strong>Status:</strong> <span class="badge bg-warning text-dark">{{ ucfirst($saleReturn->status) }}</span></div>
                <div class="col-md-6"><strong>Notes:</strong> {{ $saleReturn->notes ?? '-' }}</div>
            </div>

            {{-- ITEMS TABLE --}}
            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Discount</th>
                            <th class="text-end">Tax</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($saleReturn->items as $index => $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product?->name ?? '-' }}</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price,2) }}</td>
                            <td class="text-end">{{ number_format($item->discount,2) }}</td>
                            <td class="text-end">{{ number_format($item->tax_amount,2) }}</td>
                            <td class="text-end fw-bold">{{ number_format(($item->quantity * $item->unit_price) - $item->discount + $item->tax_amount,2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-end">Grand Total:</th>
                            <th class="text-end fw-bold">{{ number_format($saleReturn->total_amount,2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- PAYMENTS --}}
            <div class="card card-body shadow-sm mb-3">
                <h5><i class="bx bx-credit-card me-2"></i> Payments</h5>
                <div class="row">
                    @forelse($saleReturn->payments as $payment)
                    <div class="col-md-4">
                        <strong>{{ $payment->paymentMethod?->name ?? '-' }}:</strong> Ksh {{ number_format($payment->amount,2) }} <br>
                        <small>Reference: {{ $payment->reference ?? '-' }}</small>
                    </div>
                    @empty
                    <div class="col-12 text-muted">No payments recorded.</div>
                    @endforelse
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('sale-returns.printInvoice', $saleReturn->id) }}" target="_blank" class="btn btn-info me-2"><i class="bx bx-printer me-1"></i> Print Invoice</a>
                <a href="{{ route('sale-returns.edit', $saleReturn->id) }}" class="btn btn-warning"><i class="bx bx-edit me-1"></i> Edit Return</a>
            </div>
        </div>
    </div>
</div>
@endsection
