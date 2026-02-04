@extends('layouts.app')

@section('title', 'Purchase Return Invoice')

@section('content')
<div class="page-content">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bx bx-file me-2"></i>Purchase Return Invoice</h4>
            <button class="btn btn-light btn-sm" onclick="window.print();">
                <i class="bx bx-printer me-1"></i>Print
            </button>
        </div>

        <div class="card-body p-4" id="invoiceContent">

            {{-- Company + Header --}}
            <div class="row mb-4">
                <div class="col-md-6">

                    {{-- Logo --}}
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
                        {{ $setting->invoice_prefix }}-{{ $purchaseReturn->return_no }}
                    </h5>

                    <p class="mb-0">
                        <strong>Date:</strong>
                        {{ $purchaseReturn->return_date->format($setting->invoice_date_format) }}
                    </p>

                    <p class="mb-0">
                        <strong>Status:</strong>
                        <span class="badge
                            @if($purchaseReturn->status=='draft') bg-secondary
                            @elseif($purchaseReturn->status=='approved') bg-info
                            @elseif($purchaseReturn->status=='partial_refund') bg-warning text-dark
                            @elseif($purchaseReturn->status=='refunded') bg-success text-dark
                            @endif">
                            {{ ucfirst(str_replace('_',' ',$purchaseReturn->status)) }}
                        </span>
                    </p>
                </div>
            </div>

            <hr>

            {{-- Supplier + Warehouse --}}
            <div class="row mb-4">

                <div class="col-md-6">
                    <h6 class="fw-bold text-primary">Supplier</h6>
                    <p class="mb-0">
                        {{ $purchaseReturn->supplier->company_name ?? $purchaseReturn->supplier->name }}
                    </p>

                    @if($setting->show_supplier_phone && $purchaseReturn->supplier->phone)
                        <p class="mb-0">Phone: {{ $purchaseReturn->supplier->phone }}</p>
                    @endif

                    @if($setting->show_supplier_email && $purchaseReturn->supplier->email)
                        <p class="mb-0">Email: {{ $purchaseReturn->supplier->email }}</p>
                    @endif
                </div>

                @if($setting->show_warehouse_info)
                <div class="col-md-6 text-md-end">
                    <h6 class="fw-bold text-primary">Warehouse</h6>
                    <p class="mb-0">{{ $purchaseReturn->warehouse->name ?? 'N/A' }}</p>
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
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($purchaseReturn->items as $index => $item)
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
                                            <div class="text-muted" style="font-size:0.85rem;">
                                                SKU: {{ $item->product->sku }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                            <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->tax_amount, 2) }}</td>
                            <td class="text-end">{{ number_format($item->discount, 2) }}</td>
                            <td class="text-end">{{ number_format($item->total, 2) }}</td>
                            <td>{{ $item->reason ?? '-' }}</td>
                        </tr>
                        @endforeach

                    </tbody>

                    {{-- Totals --}}
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-end fw-bold bg-light">Subtotal:</td>
                            <td class="text-end fw-bold bg-light">
                                {{ number_format($purchaseReturn->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}
                            </td>
                            <td class="bg-light"></td>
                        </tr>

                        <tr>
                            <td colspan="6" class="text-end fw-bold bg-light">{{ $setting->tax_label }}:</td>
                            <td class="text-end fw-bold bg-light">
                                {{ number_format($purchaseReturn->items->sum('tax_amount'), 2) }}
                            </td>
                            <td></td>
                        </tr>

                        <tr>
                            <td colspan="6" class="text-end fw-bold bg-light">{{ $setting->discount_label }}:</td>
                            <td class="text-end fw-bold bg-light">
                                {{ number_format($purchaseReturn->items->sum('discount'), 2) }}
                            </td>
                            <td></td>
                        </tr>

                        <tr>
                            <td colspan="6" class="text-end fw-bold bg-light">Total Return Amount:</td>
                            <td class="text-end fw-bold bg-light">
                                {{ number_format($purchaseReturn->total_return_amount, 2) }}
                            </td>
                            <td></td>
                        </tr>

                        @if($purchaseReturn->total_refunded > 0)
                        <tr>
                            <td colspan="6" class="text-end fw-bold bg-light">Total Refunded:</td>
                            <td class="text-end fw-bold bg-light">
                                {{ number_format($purchaseReturn->total_refunded, 2) }}
                            </td>
                            <td></td>
                        </tr>
                        @endif
                    </tfoot>
                </table>
            </div>

            {{-- Notes --}}
            @if($setting->show_notes && $purchaseReturn->notes)
            <div class="mb-4">
                <h6 class="fw-bold text-primary">Notes</h6>
                <p>{{ $purchaseReturn->notes }}</p>
            </div>
            @endif

            {{-- Footer --}}
            <div class="row mt-5">
                <div class="col-md-6">
                    <p>Prepared By:
                        <strong>{{ $purchaseReturn->createdBy->name ?? Auth::user()->name }}</strong>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        {{ $setting->invoice_footer ?? 'Thank you for your business!' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Print Style --}}
<style>
@media print {
    body * { visibility: hidden; }
    #invoiceContent, #invoiceContent * { visibility: visible; }
    #invoiceContent {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn { display: none !important; }
}
</style>
@endsection
