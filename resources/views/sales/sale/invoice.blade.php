@extends('layouts.app')

@section('title', 'Sales Invoice')

@section('content')
<div class="page-content">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bx bx-file me-2"></i>Sales Invoice</h4>
            <button class="btn btn-light btn-sm" onclick="window.print();">
                <i class="bx bx-printer me-1"></i>Print
            </button>
        </div>

        <div class="card-body p-4" id="invoiceContent">

            {{-- Company + Header --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    @if($setting->invoice_include_logo && $setting->company_logo)
                        <img src="{{ asset('storage/' . $setting->company_logo) }}"
                             style="max-width: 150px; max-height: 80px; margin-bottom:10px;">
                    @endif
                    <h5 class="fw-bold text-primary">{{ $setting->company_name }}</h5>
                    <p class="mb-0">Address: {{ $setting->company_address }}</p>
                    <p class="mb-0">{{ $setting->company_city }}, {{ $setting->company_country }}</p>
                    <p class="mb-0">Phone: {{ $setting->company_phone }}</p>
                    @if($setting->company_email)
                        <p class="mb-0">Email: {{ $setting->company_email }}</p>
                    @endif
                </div>

                {{-- Invoice Details --}}
                <div class="col-md-6 text-md-end">
                    <h5 class="fw-bold text-primary">
                        {{ $setting->sale_prefix }}-{{ $sale->invoice_no }}
                    </h5>
                    <p class="mb-0">
                        <strong>Date:</strong> {{ $sale->sale_date?->format($setting->invoice_date_format) ?? '-' }}
                    </p>
                    <p class="mb-0">
                        <strong>Status:</strong>
                        <span class="badge
                            @if($sale->status=='draft') bg-warning
                            @elseif($sale->status=='completed') bg-success
                            @elseif($sale->status=='cancelled') bg-secondary
                            @elseif($sale->status=='returned') bg-info
                            @endif">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <hr>

            {{-- Customer + Warehouse --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary">Customer</h6>
                    <p class="mb-0">{{ $sale->customer->name ?? 'Walk-in' }}</p>
                    @if($sale->customer?->phone)
                        <p class="mb-0">Phone: {{ $sale->customer->phone }}</p>
                    @endif
                    @if($sale->customer?->email)
                        <p class="mb-0">Email: {{ $sale->customer->email }}</p>
                    @endif
                </div>

                @if($setting->show_warehouse_info)
                <div class="col-md-6 text-md-end">
                    <h6 class="fw-bold text-primary">Warehouse</h6>
                    <p class="mb-0">{{ $sale->warehouse->name ?? 'N/A' }}</p>
                </div>
                @endif
            </div>

            {{-- Items --}}
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">{{ $setting->tax_label }}</th>
                            <th class="text-end">{{ $setting->discount_label }}</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->product->image_url)
                                        <img src="{{ $item->product->image_url }}"
                                             class="me-2"
                                             style="width:50px; height:50px; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px;">
                                    @endif
                                    <div>
                                        <strong>{{ $item->product->name }}</strong>
                                        @if($item->product->sku)
                                            <div class="text-muted" style="font-size:0.85rem;">SKU: {{ $item->product->sku }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                            <td class="text-end">{{ number_format($item->charged_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->tax_amount, 2) }}</td>
                            <td class="text-end">{{ number_format($item->discount, 2) }}</td>
                            <td class="text-end">{{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold bg-light">Subtotal:</td>
                            <td class="text-end fw-bold bg-light" colspan="2">
                                {{ number_format($sale->items->sum(fn($i) => $i->quantity * $i->charged_price), 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold bg-light">{{ $setting->tax_label }}:</td>
                            <td class="text-end fw-bold bg-light" colspan="2">
                                {{ number_format($sale->items->sum('tax_amount'), 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold bg-light">{{ $setting->discount_label }}:</td>
                            <td class="text-end fw-bold bg-light" colspan="2">
                                {{ number_format($sale->items->sum('discount'), 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold bg-light">Total Amount:</td>
                            <td class="text-end fw-bold bg-light" colspan="2">
                                {{ number_format($sale->total_amount, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold bg-light">Paid:</td>
                            <td class="text-end fw-bold bg-light" colspan="2">
                                {{ number_format($sale->payments->sum('amount'), 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end fw-bold bg-light">Due:</td>
                            <td class="text-end fw-bold bg-light" colspan="2">
                                {{ number_format($sale->total_amount - $sale->payments->sum('amount'), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Notes --}}
            @if($setting->show_notes && $sale->notes)
            <div class="mb-4">
                <h6 class="fw-bold text-primary">Notes</h6>
                <p>{{ $sale->notes }}</p>
            </div>
            @endif

            {{-- Footer + QR --}}
            <div class="row mt-5">
                <div class="col-md-6">
                    <p>Prepared By: <strong>{{ $sale->user->name ?? Auth::user()->name }}</strong></p>
                    @if($setting->show_qr && $sale->id)
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(route('sales.show', $sale->id)) }}" alt="QR Code">
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">{{ $setting->invoice_footer ?? 'Thank you for your business!' }}</p>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #invoiceContent, #invoiceContent * { visibility: visible; }
    #invoiceContent { position: absolute; left:0; top:0; width:100%; }
    .btn { display: none !important; }
}
</style>
@endsection
