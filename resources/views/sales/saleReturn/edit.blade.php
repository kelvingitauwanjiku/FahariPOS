@extends('layouts.app')

@section('title', 'Edit Sale Return')

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bx bx-edit-alt me-2"></i> Edit Sale Return</h4>
            <a href="{{ route('sale-returns.index') }}" class="btn btn-light btn-sm"><i class="bx bx-arrow-back me-1"></i> Back to Returns</a>
        </div>
        <div class="card-body">
            <form id="saleReturnForm" action="{{ route('sale-returns.update', $saleReturn->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- CUSTOMER & SALE INFO --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="sale_id" class="form-label">Original Sale</label>
                        <select name="sale_id" id="sale_id" class="form-select" required>
                            <option value="">Select Sale</option>
                            @foreach($sales as $sale)
                                <option value="{{ $sale->id }}" {{ $saleReturn->sale_id == $sale->id ? 'selected' : '' }}>
                                    {{ $sale->invoice_no }} - {{ $sale->customer?->name ?? 'Walk-in' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select name="customer_id" id="customer_id" class="form-select">
                            <option value="">Walk-in</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $saleReturn->customer_id == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="warehouse_id" class="form-label">Warehouse</label>
                        <select name="warehouse_id" id="warehouse_id" class="form-select">
                            <option value="">Select Warehouse</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ $saleReturn->warehouse_id == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ITEMS TABLE --}}
                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle" id="returnItemsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="35%">Product</th>
                                <th width="10%">Qty</th>
                                <th width="15%">Unit Price</th>
                                <th width="10%">Discount</th>
                                <th width="10%">Tax</th>
                                <th width="15%">Total</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($saleReturn->items as $index => $item)
                            <tr class="item-row">
                                <td>
                                    <select name="items[{{ $index }}][product_id]" class="form-select product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}"
                                                data-price="{{ $product->selling_price }}"
                                                {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="items[{{ $index }}][quantity]" class="form-control qty" min="1" value="{{ $item->quantity }}" required></td>
                                <td><input type="number" name="items[{{ $index }}][charged_price]" class="form-control price" min="0" step="0.01" value="{{ $item->unit_price }}" required></td>
                                <td><input type="number" name="items[{{ $index }}][discount]" class="form-control discount" min="0" step="0.01" value="{{ $item->discount }}"></td>
                                <td><input type="number" name="items[{{ $index }}][tax_amount]" class="form-control tax" min="0" step="0.01" value="{{ $item->tax_amount }}"></td>
                                <td class="text-end fw-bold line-total">0.00</td>
                                <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7">
                                    <button type="button" class="btn btn-success btn-sm" id="addRow"><i class="bx bx-plus-circle me-1"></i> Add Product</button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- SUMMARY PANEL --}}
                <div class="row mb-4">
                    <div class="col-md-4 offset-md-8">
                        <div class="card card-body bg-light shadow-sm">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Subtotal:</strong>
                                <span id="subtotal">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Total Discount:</strong>
                                <span id="totalDiscount">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Total Tax:</strong>
                                <span id="totalTax">0.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <strong>Grand Total:</strong>
                                <span id="grandTotal">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAYMENTS --}}
                <div class="card shadow-sm mb-4 p-3">
                    <h5 class="mb-3"><i class="bx bx-credit-card me-2"></i> Refund Payments</h5>
                    @foreach($saleReturn->payments as $pIndex => $payment)
                    <div class="row g-3 mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Payment Method</label>
                            <select name="payments[{{ $pIndex }}][payment_method_id]" class="form-select">
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->id }}" {{ $payment->payment_method_id == $method->id ? 'selected' : '' }}>
                                        {{ $method->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Amount</label>
                            <input type="number" name="payments[{{ $pIndex }}][amount]" class="form-control payment-amount" min="0" step="0.01" value="{{ $payment->amount }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Reference</label>
                            <input type="text" name="payments[{{ $pIndex }}][reference]" class="form-control" value="{{ $payment->reference }}">
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- NOTES & SUBMIT --}}
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ $saleReturn->notes }}</textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-warning"><i class="bx bx-save me-1"></i> Update Return</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIndex = {{ $saleReturn->items->count() }};

    function recalcTotals() {
        let subtotal = 0, totalDiscount = 0, totalTax = 0, grandTotal = 0;
        document.querySelectorAll('#returnItemsTable tbody tr.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;
            const discount = parseFloat(row.querySelector('.discount').value) || 0;
            const tax = parseFloat(row.querySelector('.tax').value) || 0;
            const lineTotal = (qty * price) - discount + tax;
            row.querySelector('.line-total').textContent = lineTotal.toFixed(2);
            subtotal += qty * price;
            totalDiscount += discount;
            totalTax += tax;
            grandTotal += lineTotal;
        });
        document.getElementById('subtotal').textContent = subtotal.toFixed(2);
        document.getElementById('totalDiscount').textContent = totalDiscount.toFixed(2);
        document.getElementById('totalTax').textContent = totalTax.toFixed(2);
        document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
    }

    // Initial calculation
    recalcTotals();

    document.getElementById('addRow').addEventListener('click', function() {
        const tableBody = document.querySelector('#returnItemsTable tbody');
        const newRow = tableBody.querySelector('tr.item-row').cloneNode(true);
        newRow.querySelectorAll('input, select').forEach(el => {
            const name = el.getAttribute('name').replace(/\d+/, rowIndex);
            el.setAttribute('name', name);
            if(el.type !== 'select-one') el.value = 0;
            else el.value = '';
        });
        newRow.querySelector('.line-total').textContent = '0.00';
        tableBody.appendChild(newRow);
        rowIndex++;
    });

    document.querySelector('#returnItemsTable').addEventListener('click', function(e) {
        if(e.target.closest('.remove-row')) {
            const row = e.target.closest('tr');
            if(document.querySelectorAll('#returnItemsTable tbody tr.item-row').length > 1) {
                row.remove();
                recalcTotals();
            }
        }
    });

    document.querySelector('#returnItemsTable').addEventListener('input', recalcTotals);

    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Success!', text: '{{ session('success') }}', timer: 2600, timerProgressBar: true, showConfirmButton: false });
    @endif
});
</script>
@endsection
