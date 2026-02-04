@extends('layouts.app')

@section('title', 'Create Sale Return')

@section('content')
<div class="page-content">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0 text-danger fw-bold"><i class="bx bx-undo me-2"></i>Create Sale Return</h5>
            <a href="{{ route('sale-returns.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1"></i> Back to List
            </a>
        </div>
        <div class="card-body">
            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sale-returns.store') }}" method="POST" id="returnForm">
                @csrf
                {{-- Hidden totals for the backend --}}
                <input type="hidden" name="total_amount" id="total_amount_input">

                <div class="row g-3 mb-4">
                    {{-- Select Sale --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted">Select Original Sale <span class="text-danger">*</span></label>
                        <select name="sale_id" id="sale_id" class="form-select @error('sale_id') is-invalid @enderror" required>
                            <option value="">Choose a sale invoice...</option>
                            @foreach($sales as $sale)
                                <option value="{{ $sale->id }}"
                                    data-customer="{{ $sale->customer_id }}"
                                    data-items="{{ $sale->items->map(function($item) {
                                        return [
                                            'product_id' => $item->product_id,
                                            'product_name' => $item->product->name,
                                            'sold_qty' => $item->quantity,
                                            'unit_price' => $item->unit_price,
                                            'tax' => $item->tax_amount ?? 0,
                                            'discount' => $item->discount ?? 0,
                                            'discount_type' => $item->discount_type ?? 'fixed'
                                        ];
                                    })->toJson() }}">
                                    {{ $sale->invoice_no }} ({{ $sale->customer->full_name ?? 'Walk-in' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Customer --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted">Customer</label>
                        <select name="customer_id" id="customer_id" class="form-select">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Return Date --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted">Return Date <span class="text-danger">*</span></label>
                        <input type="date" name="return_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- Warehouse --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted">Warehouse (Stock Destination)</label>
                        <select name="warehouse_id" class="form-select">
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Return Status --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-muted">Return Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="completed">Completed (Stock Updated)</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                {{-- ITEMS TABLE --}}
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger text-white rounded-circle p-1 me-2" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                        <i class="bx bx-package" style="font-size: 14px;"></i>
                    </div>
                    <h6 class="mb-0 text-danger fw-bold">Items to Return</h6>
                </div>

                <div class="table-responsive border rounded mb-4">
                    <table class="table table-hover align-middle mb-0" id="itemsTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3">Product</th>
                                <th style="width: 100px;">Sold Qty</th>
                                <th style="width: 110px;">Return Qty</th>
                                <th style="width: 120px;">Unit Price</th>
                                <th style="width: 110px;">Tax</th>
                                <th style="width: 110px;">Discount</th>
                                <th style="width: 160px;">Return Reason</th>
                                <th class="text-end" style="width: 120px;">Subtotal</th>
                                <th class="text-center" style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="itemRows">
                            {{-- Rows populated by JS --}}
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="7" class="text-end fw-bold">Grand Total Return:</td>
                                <td class="text-end fw-bold text-danger ps-3" id="grand_total">0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- REFUND DETAILS --}}
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger text-white rounded-circle p-1 me-2" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                        <i class="bx bx-wallet" style="font-size: 14px;"></i>
                    </div>
                    <h6 class="mb-0 text-danger fw-bold">Refund Details</h6>
                </div>

                <div class="table-responsive border rounded mb-3">
                    <table class="table table-bordered mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Refund Method</th>
                                <th style="width: 250px;">Refund Amount</th>
                                <th>Reference</th>
                                <th class="text-center" style="width: 80px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="refundRows">
                            <tr class="refund-row">
                                <td>
                                    <select name="payments[0][payment_method_id]" class="form-select" required>
                                        @foreach($paymentMethods as $method)
                                            <option value="{{ $method->id }}">{{ $method->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="payments[0][type]" value="refund">
                                </td>
                                <td><input type="number" name="payments[0][amount]" class="form-control refund-amount text-end" step="0.01" value="0.00"></td>
                                <td><input type="text" name="payments[0][reference]" class="form-control" placeholder="TXN ID / Notes"></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm border-0 removeRefundRow"><i class="bx bx-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 mb-4" id="addRefundRow">
                    <i class="bx bx-plus-circle"></i> Add Refund Method
                </button>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted">Return Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Additional details about the return..."></textarea>
                </div>

                <div class="text-end border-top pt-3">
                    <button type="submit" class="btn btn-danger px-5 py-2 fw-bold shadow-sm">
                        <i class="bx bx-check-circle me-1"></i> SUBMIT SALE RETURN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let refundCount = 1;

    // 1. Populate Items when Sale is Selected
    $('#sale_id').on('change', function() {
        const option = $(this).find(':selected');
        const items = option.data('items');
        const customerId = option.data('customer');

        // Set Customer
        $('#customer_id').val(customerId).trigger('change');

        // Render Items
        let html = '';
        if (items) {
            items.forEach((item, index) => {
                html += `
                <tr class="item-row">
                    <td class="ps-3">
                        <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                        <div class="fw-bold">${item.product_name}</div>
                    </td>
                    <td><input type="number" class="form-control bg-light" value="${item.sold_qty}" readonly></td>
                    <td><input type="number" name="items[${index}][quantity]" class="form-control qty-input" value="0" min="0" max="${item.sold_qty}" step="0.01"></td>
                    <td><input type="number" name="items[${index}][unit_price]" class="form-control price-input" value="${item.unit_price}" step="0.01"></td>
                    <td><input type="number" name="items[${index}][tax_amount]" class="form-control tax-input" value="${item.tax}" step="0.01"></td>
                    <td><input type="number" name="items[${index}][discount]" class="form-control disc-input" value="${item.discount}" step="0.01">
                        <input type="hidden" name="items[${index}][discount_type]" value="${item.discount_type}"></td>
                    <td>
                        <select name="items[${index}][reason]" class="form-select form-select-sm">
                            <option value="Damaged">Damaged</option>
                            <option value="Wrong Item">Wrong Item</option>
                            <option value="Defective">Defective</option>
                            <option value="Customer Change of Mind">Customer Change of Mind</option>
                            <option value="Other">Other</option>
                        </select>
                    </td>
                    <td class="text-end fw-bold row-subtotal pe-3">0.00</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-link text-danger p-0 removeRow"><i class="bx bx-x-circle fs-5"></i></button>
                    </td>
                </tr>`;
            });
        }
        $('#itemRows').html(html);
        calculateTotal();
    });

    // 2. Calculation Logic
    $(document).on('input', '.qty-input, .price-input, .tax-input, .disc-input', function() {
        calculateTotal();
    });

    function calculateTotal() {
        let grandTotal = 0;
        $('.item-row').each(function() {
            let qty = parseFloat($(this).find('.qty-input').val()) || 0;
            let price = parseFloat($(this).find('.price-input').val()) || 0;
            let tax = parseFloat($(this).find('.tax-input').val()) || 0;
            let disc = parseFloat($(this).find('.disc-input').val()) || 0;

            let subtotal = (qty * price) + (qty * tax) - disc;
            $(this).find('.row-subtotal').text(subtotal.toFixed(2));
            grandTotal += subtotal;
        });

        $('#grand_total').text(grandTotal.toFixed(2));
        $('#total_amount_input').val(grandTotal.toFixed(2));

        // Auto-update refund amount if only one row exists
        if($('.refund-row').length === 1) {
            $('.refund-amount').val(grandTotal.toFixed(2));
        }
    }

    // 3. Dynamic Refund Rows
    $('#addRefundRow').click(function() {
        let methodHtml = $('.refund-row select:first').html();
        let html = `
        <tr class="refund-row">
            <td><select name="payments[${refundCount}][payment_method_id]" class="form-select">${methodHtml}</select>
                <input type="hidden" name="payments[${refundCount}][type]" value="refund"></td>
            <td><input type="number" name="payments[${refundCount}][amount]" class="form-control refund-amount text-end" step="0.01" value="0.00"></td>
            <td><input type="text" name="payments[${refundCount}][reference]" class="form-control"></td>
            <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm border-0 removeRefundRow"><i class="bx bx-trash"></i></button></td>
        </tr>`;
        $('#refundRows').append(html);
        refundCount++;
    });

    $(document).on('click', '.removeRefundRow', function() {
        if ($('.refund-row').length > 1) $(this).closest('tr').remove();
    });

    $(document).on('click', '.removeRow', function() {
        $(this).closest('tr').remove();
        calculateTotal();
    });
});
</script>
@endsection
