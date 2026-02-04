@extends('layouts.app')

@section('title', 'Edit Sale #' . $sale->invoice_no)

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0"><i class="bx bx-edit me-2"></i>Edit Sale #{{ $sale->invoice_no }}</h4>
        </div>
        <div class="card-body">
            {{-- Display Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sales.update', $sale->id) }}" method="POST" id="saleForm">
                @csrf
                @method('PUT') {{-- IMPORTANT: Use PUT/PATCH for update --}}

                {{-- Hidden fields to hold calculated totals for validation/storage --}}
                <input type="hidden" name="total_amount" id="totalSaleAmount" value="{{ old('total_amount', $sale->total_amount ?? '0.00') }}">
                <input type="hidden" name="paid_amount" id="totalPaidAmount" value="{{ old('paid_amount', $sale->paid_amount ?? '0.00') }}">
                <input type="hidden" name="due_amount" id="balanceDueAmount" value="{{ old('due_amount', $sale->due_amount ?? '0.00') }}">

                {{-- Customer & Sale Details --}}
                <h5 class="mb-3 text-warning border-bottom pb-2 pt-2"><i class="bx bx-receipt me-2"></i>Sale Information</h5>
                <div class="row mb-3">
                    {{-- Customer --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Customer</label>
                        {{-- NOTE: Use the current $sale->customer_id as the fallback for old() --}}
                        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" id="customerSelect">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->full_name }} {{ $customer->phone ? '('.$customer->phone.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Warehouse --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Warehouse</label>
                        <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror">
                            <option value="">Select Warehouse (Optional)</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ old('warehouse_id', $sale->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Sale Date --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Sale Date <span class="text-danger">*</span></label>
                        <input type="date" name="sale_date" class="form-control @error('sale_date') is-invalid @enderror"
                                 value="{{ old('sale_date', $sale->sale_date ? $sale->sale_date->format('Y-m-d') : date('Y-m-d')) }}" required>
                        @error('sale_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    {{-- Status --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status', $sale->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="completed" {{ old('status', $sale->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $sale->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="returned" {{ old('status', $sale->status) == 'returned' ? 'selected' : '' }}>Returned</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Channel --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Channel</label>
                        <select name="channel" class="form-select @error('channel') is-invalid @enderror">
                            <option value="pos" {{ old('channel', $sale->channel) == 'pos' ? 'selected' : '' }}>Point of Sale (POS)</option>
                            <option value="web" {{ old('channel', $sale->channel) == 'web' ? 'selected' : '' }}>Web/Online</option>
                            <option value="mobile" {{ old('channel', $sale->channel) == 'mobile' ? 'selected' : '' }}>Mobile App</option>
                        </select>
                        @error('channel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Device ID / Reference (Optional) --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Device ID / External Ref</label>
                        <input type="text" name="device_id" class="form-control" value="{{ old('device_id', $sale->device_id) }}" placeholder="POS terminal ID or external reference">
                    </div>
                </div>

                {{-- NOTES --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $sale->notes) }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr>

                {{-- SALE ITEMS --}}
                <h5 class="mb-3 text-warning border-bottom pb-2 pt-2"><i class="bx bx-package me-2"></i>Sale Items</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:260px">Product</th>
                                <th style="width:100px">Quantity <span class="text-danger">*</span></th>
                                <th style="width:120px">Price <span class="text-danger">*</span></th>
                                <th style="width:140px">Discount</th>
                                <th style="width:120px">Tax Amount/Unit</th>
                                <th class="text-end" style="width:140px">Total</th>
                                <th style="width:80px">Action</th>
                            </tr>
                        </thead>
                        <tbody id="itemRows">
                            {{-- Dynamic Item Rows populated by PHP loop --}}
                            @php $itemIndex = 0; @endphp
                            @forelse ($sale->items as $item)
                                <tr class="item-row item-row-{{ $itemIndex }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <select name="items[{{ $itemIndex }}][product_id]" class="form-select productSelect me-2" required>
                                                <option value="">Select Product</option>
                                                @foreach($products as $product)
                                                    {{-- Use $item->product_id to select the current product --}}
                                                    <option value="{{ $product->id }}"
                                                            data-price="{{ number_format($product->selling_price ?? 0, 2, '.', '') }}"
                                                            data-image="{{ $product->image_url ?? $product->image ?? '' }}"
                                                            {{ old('items.'.$itemIndex.'.product_id', $item->product_id) == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }} {{ $product->sku ? '('.$product->sku.')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <img src="{{ optional($item->product)->image_url ?? optional($item->product)->image }}" alt="Preview" class="product-img-preview"
                                                 style="max-width:50px; max-height:50px; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px; {{ optional($item->product)->image ? '' : 'display:none;' }}">
                                        </div>
                                    </td>
                                    <td><input type="number" name="items[{{ $itemIndex }}][quantity]" class="form-control form-control-sm qty text-end"
                                                value="{{ old('items.'.$itemIndex.'.quantity', number_format($item->quantity, 2, '.', '')) }}" min="0.01" step="0.01" required></td>
                                    <td><input type="number" name="items[{{ $itemIndex }}][charged_price]" class="form-control form-control-sm chargedPrice text-end"
                                                value="{{ old('items.'.$itemIndex.'.charged_price', number_format($item->charged_price, 2, '.', '')) }}" min="0" step="0.01" required></td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="items[{{ $itemIndex }}][discount]" class="form-control discount text-end"
                                                     value="{{ old('items.'.$itemIndex.'.discount', number_format($item->discount ?? 0, 2, '.', '')) }}" min="0" step="0.01">
                                            <select name="items[{{ $itemIndex }}][discount_type]" class="form-select discountType" style="max-width: 60px;">
                                                <option value="fixed" {{ old('items.'.$itemIndex.'.discount_type', $item->discount_type) == 'fixed' ? 'selected' : '' }}>Fix</option>
                                                <option value="percent" {{ old('items.'.$itemIndex.'.discount_type', $item->discount_type) == 'percent' ? 'selected' : '' }}>%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td><input type="number" name="items[{{ $itemIndex }}][tax_amount]" class="form-control form-control-sm taxAmount text-end"
                                                value="{{ old('items.'.$itemIndex.'.tax_amount', number_format($item->tax_amount ?? 0, 2, '.', '')) }}" min="0" step="0.01"></td>
                                    {{-- The lineTotal will be calculated by JS on load --}}
                                    <td class="text-end align-middle lineTotal fw-bold">0.00</td>
                                    <td class="text-center align-middle">
                                        {{-- We use a hidden field to pass the item ID for update/delete tracking in the backend --}}
                                        <input type="hidden" name="items[{{ $itemIndex }}][id]" value="{{ $item->id }}">
                                        <button type="button" class="btn btn-danger btn-sm removeItemRow" title="Remove Item"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                                @php $itemIndex++; @endphp
                            @empty
                                {{-- Fallback for brand new sale or if items relationship is empty --}}
                                <tr class="item-row item-row-0">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <select name="items[0][product_id]" class="form-select productSelect me-2" required>
                                                <option value="">Select Product</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}"
                                                            data-price="{{ number_format($product->selling_price ?? 0, 2, '.', '') }}"
                                                            data-image="{{ $product->image_url ?? $product->image ?? '' }}">
                                                        {{ $product->name }} {{ $product->sku ? '('.$product->sku.')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <img src="" alt="Preview" class="product-img-preview" style="max-width:50px; max-height:50px; display:none; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px;">
                                        </div>
                                    </td>
                                    <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm qty text-end" value="1.00" min="0.01" step="0.01" required></td>
                                    <td><input type="number" name="items[0][charged_price]" class="form-control form-control-sm chargedPrice text-end" value="0.00" min="0" step="0.01" required></td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="items[0][discount]" class="form-control discount text-end" value="0.00" min="0" step="0.01">
                                            <select name="items[0][discount_type]" class="form-select discountType" style="max-width: 60px;">
                                                <option value="fixed">Fix</option>
                                                <option value="percent">%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td><input type="number" name="items[0][tax_amount]" class="form-control form-control-sm taxAmount text-end" value="0.00" min="0" step="0.01"></td>
                                    <td class="text-end align-middle lineTotal fw-bold">0.00</td>
                                    <td class="text-center align-middle">
                                        <input type="hidden" name="items[0][id]" value="">
                                        <button type="button" class="btn btn-danger btn-sm removeItemRow" title="Remove Item"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                                @php $itemIndex = 1; @endphp
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end bg-light align-middle">Delivery/Handling Cost:</td>
                                <td class="align-middle">
                                    <input type="number" name="shipping_cost" id="shippingCost" class="form-control form-control-sm text-end"
                                             value="{{ old('shipping_cost', number_format($sale->shipping_cost ?? 0, 2, '.', '')) }}" min="0" step="0.01">
                                </td>
                                <td class="align-middle"></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end bg-warning text-dark align-middle"><strong>GRAND TOTAL:</strong></td>
                                <td class="text-end bg-warning text-dark align-middle">
                                    <strong id="displayGrandTotal" class="h5 mb-0">{{ number_format($sale->total_amount ?? 0, 2) }}</strong>
                                </td>
                                <td class="text-center align-middle">
                                    <button type="button" class="btn btn-success btn-sm" id="addItemRow" title="Add Item"><i class="bx bx-plus"></i> Add</button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>

                {{-- PAYMENT TRANSACTIONS --}}
                <h5 class="mb-3 text-warning border-bottom pb-2 pt-2"><i class="bx bx-credit-card me-2"></i>Payments</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle" id="paymentsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Method <span class="text-danger">*</span></th>
                                <th style="width:160px">Amount <span class="text-danger">*</span></th>
                                <th style="width:200px">Reference/Account (Optional)</th>
                                <th style="width:80px">Action</th>
                            </tr>
                        </thead>
                        <tbody id="paymentRows">
                            {{-- Dynamic Payment Rows populated by PHP loop --}}
                            @php $paymentIndex = 0; @endphp
                            @forelse ($sale->payments as $payment)
                                <tr class="payment-row payment-row-{{ $paymentIndex }}">
                                    <td>
                                        <select name="payments[{{ $paymentIndex }}][payment_method_id]" class="form-select form-select-sm paymentMethodSelect" required>
                                            <option value="">Select Method</option>
                                            @foreach ($paymentMethods as $method)
                                                <option value="{{ $method->id }}" {{ old('payments.'.$paymentIndex.'.payment_method_id', $payment->payment_method_id) == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" name="payments[{{ $paymentIndex }}][amount]" class="form-control form-control-sm paymentAmount text-end"
                                                value="{{ old('payments.'.$paymentIndex.'.amount', number_format($payment->amount, 2, '.', '')) }}" min="0" step="0.01" required></td>
                                    <td>
                                        <input type="text" name="payments[{{ $paymentIndex }}][reference]" class="form-control form-control-sm" placeholder="Reference/Transaction ID"
                                                value="{{ old('payments.'.$paymentIndex.'.reference', $payment->reference) }}">
                                        {{-- Pass existing payment ID and details for update --}}
                                        <input type="hidden" name="payments[{{ $paymentIndex }}][id]" value="{{ $payment->id }}">
                                        <input type="hidden" name="payments[{{ $paymentIndex }}][type]" value="{{ $payment->type ?? 'payment' }}">
                                        <input type="hidden" name="payments[{{ $paymentIndex }}][account_id]" value="{{ $payment->account_id }}">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removePaymentRow" title="Remove Payment"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                                @php $paymentIndex++; @endphp
                            @empty
                                {{-- Fallback: Keep one row for new sales, starting at index 0 --}}
                                <tr class="payment-row payment-row-0">
                                    <td>
                                        <select name="payments[0][payment_method_id]" class="form-select form-select-sm paymentMethodSelect" required>
                                            <option value="">Select Method</option>
                                            @foreach ($paymentMethods as $method)
                                                <option value="{{ $method->id }}">{{ $method->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" name="payments[0][amount]" class="form-control form-control-sm paymentAmount text-end" value="0.00" min="0" step="0.01" required></td>
                                    <td>
                                        <input type="text" name="payments[0][reference]" class="form-control form-control-sm" placeholder="Reference/Transaction ID">
                                        <input type="hidden" name="payments[0][id]" value="">
                                        <input type="hidden" name="payments[0][type]" value="payment">
                                        <input type="hidden" name="payments[0][account_id]" value="">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removePaymentRow" title="Remove Payment"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                                @php $paymentIndex = 1; @endphp
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="text-end bg-light align-middle"><strong>Total Paid:</strong></td>
                                <td class="bg-light text-end align-middle"><strong id="displayTotalPaid" class="h6 mb-0">{{ number_format($sale->paid_amount ?? 0, 2) }}</strong></td>
                                <td class="text-center align-middle"><button type="button" class="btn btn-info btn-sm" id="addPaymentRow" title="Add Payment"><i class="bx bx-plus"></i> Add</button></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end align-middle"><strong id="balanceLabel">Balance Due:</strong></td>
                                <td class="text-end align-middle"><strong id="displayBalanceDue" class="h6 mb-0 {{ ($sale->due_amount ?? 0) > 0 ? 'text-danger' : (($sale->due_amount ?? 0) < 0 ? 'text-success' : '') }}">{{ number_format(abs($sale->due_amount ?? 0), 2) }}</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-warning px-4"><i class="bx bx-save me-2"></i>Update Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize indices based on how many items/payments were loaded by PHP
        let itemIndex = {{ $itemIndex }};
        let paymentIndex = {{ $paymentIndex }};

        // --- Helper Functions ---
        const formatNumber = (num) => parseFloat(num).toFixed(2);

        // Function to generate new item row HTML (same as in create)
        const getNextItemRowHtml = (index) => {
            // Get options from the first row's select elements to maintain context
            // Ensure there is at least one row to copy from, otherwise generate bare options if possible
            const productOptions = $('#itemRows .item-row:first-child .productSelect').length ? $('#itemRows .item-row:first-child .productSelect').html() : '<option value="">Select Product</option>';
            const discountTypeOptions = $('#itemRows .item-row:first-child .discountType').length ? $('#itemRows .item-row:first-child .discountType').html() : '<option value="fixed">Fix</option><option value="percent">%</option>';

            // We include the hidden 'id' field with an empty value.
            return `
                <tr class="item-row item-row-${index}">
                    <td>
                        <div class="d-flex align-items-center">
                            <select name="items[${index}][product_id]" class="form-select productSelect me-2" required>
                                ${productOptions}
                            </select>
                            <img src="" alt="Preview" class="product-img-preview" style="max-width:50px; max-height:50px; display:none; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px;">
                        </div>
                    </td>
                    <td><input type="number" name="items[${index}][quantity]" class="form-control form-control-sm qty text-end" value="1.00" min="0.01" step="0.01" required></td>
                    <td><input type="number" name="items[${index}][charged_price]" class="form-control form-control-sm chargedPrice text-end" value="0.00" min="0" step="0.01" required></td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" name="items[${index}][discount]" class="form-control discount text-end" value="0.00" min="0" step="0.01">
                            <select name="items[${index}][discount_type]" class="form-select discountType" style="max-width: 60px;">
                                ${discountTypeOptions}
                            </select>
                        </div>
                    </td>
                    <td><input type="number" name="items[${index}][tax_amount]" class="form-control form-control-sm taxAmount text-end" value="0.00" min="0" step="0.01"></td>
                    <td class="text-end align-middle lineTotal fw-bold">0.00</td>
                    <td class="text-center align-middle">
                        <input type="hidden" name="items[${index}][id]" value="">
                        <button type="button" class="btn btn-danger btn-sm removeItemRow" title="Remove Item"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
            `;
        };

        // Function to generate new payment row HTML (same as in create)
        const getNextPaymentRowHtml = (index) => {
            const paymentOptions = $('#paymentRows .payment-row:first-child .paymentMethodSelect').length ? $('#paymentRows .payment-row:first-child .paymentMethodSelect').html() : '<option value="">Select Method</option>';
            return `
                <tr class="payment-row payment-row-${index}">
                    <td>
                        <select name="payments[${index}][payment_method_id]" class="form-select form-select-sm paymentMethodSelect" required>
                            ${paymentOptions}
                        </select>
                    </td>
                    <td><input type="number" name="payments[${index}][amount]" class="form-control form-control-sm paymentAmount text-end" value="0.00" min="0" step="0.01" required></td>
                    <td>
                        <input type="text" name="payments[${index}][reference]" class="form-control form-control-sm" placeholder="Reference/Transaction ID">
                        <input type="hidden" name="payments[${index}][id]" value="">
                        <input type="hidden" name="payments[${index}][type]" value="payment">
                        <input type="hidden" name="payments[${index}][account_id]" value="">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm removePaymentRow" title="Remove Payment"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
            `;
        };

        // Function to re-index rows after removal to maintain sequential array keys
        function reindexRows(containerId, namePrefix) {
            $(`#${containerId} .${namePrefix}-row`).each(function(index) {
                const $row = $(this);
                // Update class for consistency
                $row.removeClass().addClass(`${namePrefix}-row ${namePrefix}-row-${index}`);

                $row.find('input, select').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        // Regex to replace [oldIndex] with [newIndex]
                        $(this).attr('name', name.replace(/\[\d+\]/, `[${index}]`));
                    }
                });
            });
            // Update the global index tracker
            if (namePrefix === 'items') {
                itemIndex = $(`#${containerId} .${namePrefix}-row`).length;
            } else if (namePrefix === 'payments') {
                paymentIndex = $(`#${containerId} .${namePrefix}-row`).length;
            }
        }

        // --- Core Calculation Logic ---

        function calculateLineTotal(row) {
            const $row = $(row);
            let qty = parseFloat($row.find('.qty').val()) || 0;
            let chargedPrice = parseFloat($row.find('.chargedPrice').val()) || 0;
            let discountInput = parseFloat($row.find('.discount').val()) || 0;
            let discountType = $row.find('.discountType').val();
            let taxPerUnit = parseFloat($row.find('.taxAmount').val()) || 0;

            let lineSubtotal = (qty * chargedPrice);
            let totalDiscount = 0;
            let totalTax = (qty * taxPerUnit);

            if (discountType === 'percent') {
                // Discount is a percentage of the subtotal
                totalDiscount = (lineSubtotal * (discountInput / 100));
            } else {
                // Discount is a fixed amount (per line, as per table structure)
                totalDiscount = discountInput;
            }

            // Ensure discount does not exceed subtotal
            totalDiscount = Math.min(totalDiscount, lineSubtotal);

            // Final Formula: (Quantity * Price) - Discount + (Quantity * Tax/Unit)
            let finalTotal = lineSubtotal - totalDiscount + totalTax;

            $row.find('.lineTotal').text(formatNumber(finalTotal));
            return finalTotal;
        }

        function calculateGrandTotal() {
            let grandTotal = 0;
            $('.item-row').each(function() {
                grandTotal += calculateLineTotal(this);
            });
            let shippingCost = parseFloat($('#shippingCost').val()) || 0;
            grandTotal += shippingCost;

            $('#displayGrandTotal').text(formatNumber(grandTotal));
            $('#totalSaleAmount').val(formatNumber(grandTotal));
            return grandTotal;
        }

        function calculateTotalPaid() {
            let totalPaid = 0;
            $('.paymentAmount').each(function() {
                totalPaid += parseFloat($(this).val()) || 0;
            });
            $('#displayTotalPaid').text(formatNumber(totalPaid));
            $('#totalPaidAmount').val(formatNumber(totalPaid));
            return totalPaid;
        }

        function updateBalanceDue() {
            const grandTotal = calculateGrandTotal(); // Get the latest grand total
            const totalPaid = calculateTotalPaid(); // Get the latest total paid
            const balance = grandTotal - totalPaid;

            // Update hidden field for server
            $('#balanceDueAmount').val(formatNumber(balance));

            // Update display text and color
            const displayAmount = formatNumber(Math.abs(balance));
            $('#displayBalanceDue').text(displayAmount);

            const $balanceDisplay = $('#displayBalanceDue');
            const $balanceLabel = $('#balanceLabel');

            $balanceDisplay.removeClass('text-danger text-success');

            if (balance > 0.01) {
                // Customer owes money
                $balanceLabel.text('Balance Due:');
                $balanceDisplay.addClass('text-danger');
            } else if (balance < -0.01) {
                // Overpaid / Change due
                $balanceLabel.text('Change/Overpaid:');
                $balanceDisplay.addClass('text-success');
            } else {
                // Paid in full
                $balanceLabel.text('Balance Due:'); // Stays consistent, but could be "Paid in Full"
            }
        }

        function updateAllTotals() {
            calculateGrandTotal();
            calculateTotalPaid();
            updateBalanceDue();
        }

        // --- Event Bindings (Delegation for dynamic rows) ---

        // 1. Item Row Calculation Triggers (Qty, Price, Discount, Tax)
        // Bind to change/input on all numeric fields in the table, including the shipping cost in the footer.
        $('#itemsTable').on('input change', '.qty, .chargedPrice, .discount, .discountType, .taxAmount, #shippingCost', function() {
            // Only calculate the line total if the change was within an item row
            if ($(this).closest('.item-row').length) {
                calculateLineTotal($(this).closest('.item-row'));
            }
            updateAllTotals();
        });

        // 2. Product Selection Logic (Set price and image)
        $('#itemsTable').on('change', '.productSelect', function() {
            const $row = $(this).closest('.item-row');
            const $selectedOption = $(this).find('option:selected');
            const price = $selectedOption.data('price') || '0.00';
            const imageUrl = $selectedOption.data('image');

            // Update Charged Price and trigger 'change' to fire the line calculation
            $row.find('.chargedPrice').val(formatNumber(price)).trigger('change');

            // Update Image Preview
            const $imgPreview = $row.find('.product-img-preview');
            if (imageUrl) {
                $imgPreview.attr('src', imageUrl).show();
            } else {
                $imgPreview.attr('src', '').hide();
            }
        });

        // 3. Add Item Row
        $('#addItemRow').on('click', function() {
            $('#itemRows').append(getNextItemRowHtml(itemIndex));
            itemIndex++;
            // New row automatically selects first product and sets quantity to 1.00, triggering calculation.
            updateAllTotals();
        });

        // 4. Remove Item Row
        $('#itemsTable').on('click', '.removeItemRow', function() {
            // Ensure at least one item row remains for validation/data structure integrity
            if ($('#itemRows .item-row').length > 1) {
                $(this).closest('.item-row').remove();
                reindexRows('itemRows', 'items');
                updateAllTotals();
            } else {
                alert('A sale must have at least one item.');
            }
        });

        // 5. Payment Amount Calculation Trigger
        $('#paymentsTable').on('input change', '.paymentAmount', function() {
            updateBalanceDue();
        });

        // 6. Add Payment Row
        $('#addPaymentRow').on('click', function() {
            $('#paymentRows').append(getNextPaymentRowHtml(paymentIndex));
            paymentIndex++;
        });

        // 7. Remove Payment Row
        $('#paymentsTable').on('click', '.removePaymentRow', function() {
            // Allow removal even if it results in zero payments
            $(this).closest('.payment-row').remove();
            reindexRows('paymentRows', 'payments');
            updateAllTotals();
        });

        // --- Initial Setup/Load ---
        // 1. Calculate line totals for existing rows (from PHP loop)
        $('.item-row').each(function() {
            calculateLineTotal(this);
        });

        // 2. Calculate and display all final totals/balance
        updateAllTotals();

    });
</script>
@endsection
