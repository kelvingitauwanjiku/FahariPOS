@extends('layouts.app')

@section('title', 'Purchase Return Details: ' . $purchaseReturn->return_no)

@section('content')
    <div class="page-content">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bx bx-show me-2"></i>Purchase Return Details:
                    **{{ $purchaseReturn->return_no }}**</h4>

                {{-- Status Badge (Dynamic) --}}
                @php
                    $status_class =
                        [
                            'draft' => 'secondary',
                            'pending' => 'warning',
                            'approved' => 'info',
                            'partial_refund' => 'primary',
                            'refunded' => 'success',
                            'closed' => 'dark',
                        ][$purchaseReturn->status] ?? 'danger';
                @endphp
                <span
                    class="badge bg-{{ $status_class }} fs-6 text-uppercase">{{ str_replace('_', ' ', $purchaseReturn->status) }}</span>
            </div>

            <div class="card-body">
                {{-- Action Buttons & Alerts --}}
                <div class="d-flex flex-wrap gap-2 mb-4 p-3 border rounded bg-light-subtle">
                    @if ($purchaseReturn->status == 'draft' || $purchaseReturn->status == 'pending')
                        @can('edit-purchase-return')
                            <form action="{{ route('purchase-returns.approve', $purchaseReturn->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to approve this return? This action may affect inventory.')">
                                @csrf
                                <button type="submit" class="btn btn-success"><i class="bx bx-check-circle me-1"></i> Approve
                                    Return</button>
                            </form>
                        @endcan
                    @endif

                    @if ($purchaseReturn->status != 'refunded' && $purchaseReturn->total_return_amount > $purchaseReturn->total_refunded)
                        @can('edit-purchase-return')
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#refundModal">
                                <i class="bx bx-wallet me-1"></i> Process Refund
                            </button>
                        @endcan
                    @endif

                    @can('edit-purchase-return')
                        <a href="{{ route('purchase-returns.edit', $purchaseReturn->id) }}" class="btn btn-info text-white"><i
                                class="bx bx-edit me-1"></i> Edit Return</a>
                    @endcan

                    <a href="{{ route('purchase-returns.print-invoice', $purchaseReturn->id) }}" target="_blank"
                        class="btn btn-outline-primary"><i class="bx bx-printer me-1"></i> Print Credit Note</a>

                    {{-- ADDED PRINT RECEIPT BUTTON --}}
                    @if ($purchaseReturn->total_refunded > 0)
                        <a href="{{ route('purchase-returns.print-receipt', $purchaseReturn->id) }}" target="_blank"
                            class="btn btn-outline-secondary">
                            <i class="bx bx-receipt me-1"></i> Print Receipt
                        </a>
                    @endif
                </div>

                <hr>

                {{-- 1. HEADER DETAILS & KEY METRICS --}}
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <h5 class="text-primary border-bottom pb-2"><i class="bx bx-receipt me-2"></i>Return & Purchase Info
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Return Date:</label>
                                <p class="form-control-static">
                                    {{ \Carbon\Carbon::parse($purchaseReturn->return_date)->format('M d, Y') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Original Purchase:</label>
                                <p class="form-control-static">
                                    <a href="{{ route('purchases.show', $purchaseReturn->purchase->id) }}"
                                        class="text-primary fw-bold">
                                        {{ $purchaseReturn->purchase->reference_no }}
                                    </a>
                                    ({{ \Carbon\Carbon::parse($purchaseReturn->purchase->purchase_date)->format('M d, Y') }})
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Supplier:</label>
                                <p class="form-control-static">
                                    {{ $purchaseReturn->supplier->company_name ?? $purchaseReturn->supplier->name }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Warehouse:</label>
                                <p class="form-control-static">{{ $purchaseReturn->warehouse->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Reason:</label>
                                <p class="form-control-static text-wrap">
                                    {{ $purchaseReturn->reason ?? 'No reason provided.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <h5 class="text-success border-bottom pb-2"><i class="bx bx-dollar-circle me-2"></i>Financial
                            Summary</h5>
                        <div class="list-group">
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center bg-primary text-white">
                                **Total Return Value:**
                                <span
                                    class="fs-5 fw-bold">{{ number_format($purchaseReturn->total_return_amount, 2) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total Refunded:
                                <span
                                    class="fw-bold text-success">{{ number_format($purchaseReturn->total_refunded, 2) }}</span>
                            </li>
                            @php
                                $balance = $purchaseReturn->total_return_amount - $purchaseReturn->total_refunded;
                                $balance_class = $balance > 0 ? 'text-danger fw-bold' : 'text-success fw-bold';
                            @endphp
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                **Refund Balance Due:**
                                <span class="{{ $balance_class }}">{{ number_format($balance, 2) }}</span>
                            </li>
                        </div>
                    </div>
                </div>

                ---

                {{-- 2. RETURNED ITEMS DETAIL --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-package me-2"></i>Returned Products
                </h5>
                <div class="table-responsive mb-4">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th style="min-width: 250px;">Product Details</th>
                                <th class="text-end">Qty Returned</th>
                                <th class="text-end">Unit Cost</th>
                                <th style="min-width: 150px;">Return Reason</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchaseReturn->items as $i => $item)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{-- Image placeholder if applicable --}}
                                            {{--
                                        @if ($item->product->image_url ?? false)
                                            <img src="{{ $item->product->image_url }}" alt="Prod" style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px; border-radius: 4px;">
                                        @endif
                                        --}}
                                            <div>
                                                <span
                                                    class="fw-bold">{{ $item->product->name ?? 'Product Not Found' }}</span>
                                                <div class="text-muted small">SKU: {{ $item->product->sku ?? 'N/A' }}</div>
                                                <div class="text-info small">Purchase Item ID:
                                                    #{{ $item->purchase_item_id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($item->quantity, 2) }}</td>
                                    <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->reason ?? '-' }}</td>
                                    <td class="text-end fw-bold text-primary">
                                        {{ number_format($item->quantity * $item->unit_price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end fw-bold">GRAND TOTAL RETURN:</td>
                                <td class="text-end bg-primary text-white fw-bold fs-6">
                                    {{ number_format($purchaseReturn->total_return_amount, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                ---

                {{-- 3. REFUND HISTORY / PAYMENTS --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-history me-2"></i>Refund History</h5>
                @if ($purchaseReturn->payments->isEmpty())
                    <p class="text-muted">No refunds have been processed for this purchase return yet.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-info">
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference</th>
                                    <th>Processed By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchaseReturn->payments as $payment)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                                        <td class="fw-bold text-success">{{ number_format($payment->amount, 2) }}</td>
                                        <td>{{ $payment->method->name ?? 'N/A' }}</td>
                                        <td>{{ $payment->reference ?? '-' }}</td>
                                        <td>{{ $payment->createdBy->name ?? 'System' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="1" class="text-end fw-bold">TOTAL REFUNDED:</td>
                                    <td class="fw-bold text-success">
                                        {{ number_format($purchaseReturn->total_refunded, 2) }}</td>
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif

                ---

                {{-- 4. Audit/Notes --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-file me-2"></i>Notes</h5>
                        <p class="form-control-static">{{ $purchaseReturn->notes ?? 'No additional notes.' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-user-circle me-2"></i>Audit
                            Information</h5>
                        <p class="small mb-1">Created By: **{{ $purchaseReturn->createdBy->name ?? 'System' }}** on
                            **{{ \Carbon\Carbon::parse($purchaseReturn->created_at)->format('M d, Y H:i A') }}**</p>
                        @if ($purchaseReturn->updated_at != $purchaseReturn->created_at)
                            <p class="small mb-1">Last Updated:
                                **{{ \Carbon\Carbon::parse($purchaseReturn->updated_at)->format('M d, Y H:i A') }}**</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL FOR PROCESSING REFUND --}}
    @if ($balance > 0)
        <div class="modal fade" id="refundModal" tabindex="-1" aria-labelledby="refundModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('purchase-returns.refund', $purchaseReturn->id) }}" method="POST">
                        @csrf
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="refundModalLabel"><i class="bx bx-dollar-circle me-1"></i>
                                Process New Refund</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-info">
                                **Remaining Refundable Balance:** **{{ number_format($balance, 2) }}**
                            </div>

                            <div class="mb-3">
                                <label for="amount" class="form-label fw-bold">Refund Amount <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="amount" id="amount"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount', number_format($balance, 2, '.', '')) }}" min="0.01"
                                    max="{{ number_format($balance, 2, '.', '') }}" step="0.01" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="payment_method_id" class="form-label fw-bold">Payment Method <span
                                        class="text-danger">*</span></label>
                                <select name="payment_method_id" id="payment_method_id"
                                    class="form-select @error('payment_method_id') is-invalid @enderror" required>
                                    <option value="">Select Method</option>
                                    @foreach ($paymentMethods as $method)
                                        <option value="{{ $method->id }}"
                                            {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>
                                            {{ $method->name }}</option>
                                    @endforeach
                                </select>
                                @error('payment_method_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reference" class="form-label fw-bold">Reference (e.g., Bank Txn ID)</label>
                                <input type="text" name="reference" id="reference" class="form-control"
                                    value="{{ old('reference') }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning"><i class="bx bx-check me-1"></i> Record
                                Refund</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Optional: Add a script to display validation errors in the modal after submission failure --}}
    @if ($errors->has('amount') || $errors->has('payment_method_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var refundModal = new bootstrap.Modal(document.getElementById('refundModal'));
                refundModal.show();
            });
        </script>
    @endif
@endsection
