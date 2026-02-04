@extends('layouts.app')

@section('title', 'Create New Sale')

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bx bx-cart me-2"></i>Create New Sale</h4>
            {{-- Back Button Added Here --}}
            <a href="{{ route('sales.index') }}" class="btn btn-light btn-sm text-primary">
                <i class="bx bx-arrow-back me-1"></i> Back to Sales List
            </a>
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

            <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                @csrf

                {{-- Hidden fields to hold calculated totals for validation/storage --}}
                <input type="hidden" name="total_amount" id="totalSaleAmount" value="{{ old('total_amount', '0.00') }}">
                <input type="hidden" name="paid_amount" id="totalPaidAmount" value="{{ old('paid_amount', '0.00') }}">
                <input type="hidden" name="due_amount" id="balanceDueAmount" value="{{ old('due_amount', '0.00') }}">

                {{-- Customer & Sale Details --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-receipt me-2"></i>Sale Information</h5>
                <div class="row mb-3">
                    {{-- Customer --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Customer</label>
                        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" id="customerSelect">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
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
                                <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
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
                                value="{{ old('sale_date', date('Y-m-d')) }}" required>
                        @error('sale_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    {{-- Status --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="returned" {{ old('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Channel --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Channel</label>
                        <select name="channel" class="form-select @error('channel') is-invalid @enderror">
                            <option value="pos" {{ old('channel') == 'pos' ? 'selected' : '' }}>Point of Sale (POS)</option>
                            <option value="web" {{ old('channel') == 'web' ? 'selected' : '' }}>Web/Online</option>
                            <option value="mobile" {{ old('channel') == 'mobile' ? 'selected' : '' }}>Mobile App</option>
                        </select>
                        @error('channel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Device ID / Reference (Optional) --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Device ID / External Ref</label>
                        <input type="text" name="device_id" class="form-control" value="{{ old('device_id') }}" placeholder="POS terminal ID or external reference">
                    </div>
                </div>

                {{-- NOTES --}}
                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr>

                {{-- SALE ITEMS --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-package me-2"></i>Sale Items</h5>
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
                            {{-- Initial Item Row Template --}}
                            <tr class="item-row">
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- Product Select --}}
                                        <select name="items[0][product_id]" class="form-select productSelect me-2" required>
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}"
                                                            data-price="{{ number_format($product->selling_price ?? 0, 2, '.', '') }}"
                                                            data-image="{{ $product->image_url ?? $product->image ?? '' }}"
                                                            {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}>
                                                            {{ $product->name }} {{ $product->sku ? '('.$product->sku.')' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        {{-- Image Preview --}}
                                        <img src="" alt="Preview" class="product-img-preview" style="max-width:50px; max-height:50px; display:none; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px;">
                                    </div>
                                </td>
                                <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm qty text-end" value="{{ old('items.0.quantity', 1) }}" min="0.01" step="0.01" required></td>
                                <td><input type="number" name="items[0][charged_price]" class="form-control form-control-sm chargedPrice text-end" value="{{ old('items.0.charged_price', '0.00') }}" min="0" step="0.01" required></td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="items[0][discount]" class="form-control discount text-end" value="{{ old('items.0.discount', '0.00') }}" min="0" step="0.01">
                                        <select name="items[0][discount_type]" class="form-select discountType" style="max-width: 60px;">
                                            <option value="fixed" {{ old('items.0.discount_type') == 'fixed' ? 'selected' : '' }}>Fix</option>
                                            <option value="percent" {{ old('items.0.discount_type') == 'percent' ? 'selected' : '' }}>%</option>
                                        </select>
                                    </div>
                                </td>
                                <td><input type="number" name="items[0][tax_amount]" class="form-control form-control-sm taxAmount text-end" value="{{ old('items.0.tax_amount', '0.00') }}" min="0" step="0.01"></td>
                                <td class="text-end align-middle lineTotal fw-bold">0.00</td>
                                <td class="text-center align-middle">
                                    <button type="button" class="btn btn-danger btn-sm removeItemRow" title="Remove Item"><i class="bx bx-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-end bg-light align-middle">Delivery/Handling Cost:</td>
                                <td class="align-middle">
                                    <input type="number" name="shipping_cost" id="shippingCost" class="form-control form-control-sm text-end" value="{{ old('shipping_cost', '0.00') }}" min="0" step="0.01">
                                </td>
                                <td class="align-middle"></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end bg-primary text-white align-middle"><strong>GRAND TOTAL:</strong></td>
                                <td class="text-end bg-primary text-white align-middle">
                                    <strong id="displayGrandTotal" class="h5 mb-0">0.00</strong>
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
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-credit-card me-2"></i>Payments</h5>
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
                            {{-- Initial Payment Row Template --}}
                            <tr class="payment-row">
                                <td>
                                    <select name="payments[0][payment_method_id]" class="form-select form-select-sm paymentMethodSelect" required>
                                        <option value="">Select Method</option>
                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method->id }}" {{ old('payments.0.payment_method_id') == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="payments[0][amount]" class="form-control form-control-sm paymentAmount text-end" value="{{ old('payments.0.amount', '0.00') }}" min="0" step="0.01" required></td>
                                <td>
                                    <input type="text" name="payments[0][reference]" class="form-control form-control-sm" placeholder="Reference/Transaction ID" value="{{ old('payments.0.reference') }}">
                                    <input type="hidden" name="payments[0][type]" value="payment"> {{-- Default type for a new sale payment --}}
                                    <input type="hidden" name="payments[0][account_id]" value=""> {{-- Account ID is not selected here, but included for validation --}}
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm removePaymentRow" title="Remove Payment"><i class="bx bx-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" class="text-end bg-light align-middle"><strong>Total Paid:</strong></td>
                                <td class="bg-light text-end align-middle"><strong id="displayTotalPaid" class="h6 mb-0">0.00</strong></td>
                                <td class="text-center align-middle"><button type="button" class="btn btn-info btn-sm" id="addPaymentRow" title="Add Payment"><i class="bx bx-plus"></i> Add</button></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end align-middle"><strong id="balanceLabel">Balance Due:</strong></td>
                                <td class="text-end align-middle"><strong id="displayBalanceDue" class="h6 mb-0">0.00</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4"><i class="bx bx-save me-2"></i>Save Sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        let itemIndex = 1;
        let paymentIndex = 1;

        // --- Helper Functions ---
        const formatNumber = (num) => parseFloat(num).toFixed(2);

        const getNextItemRowHtml = (index) => {
            const productOptions = $('#itemRows .item-row:first-child .productSelect').html();
            const discountTypeOptions = $('#itemRows .item-row:first-child .discountType').html();
            return `
                <tr class="item-row">
                    <td>
                        <div class="d-flex align-items-center">
                            <select name="items[${index}][product_id]" class="form-select productSelect me-2" required>
                                ${productOptions}
                            </select>
                            <img src="" alt="Preview" class="product-img-preview" style="max-width:50px; max-height:50px; display:none; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px;">
                        </div>
                    </td>
                    <td><input type="number" name="items[${index}][quantity]" class="form-control form-control-sm qty text-end" value="1" min="0.01" step="0.01" required></td>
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
                        <button type="button" class="btn btn-danger btn-sm removeItemRow" title="Remove Item"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
            `;
        };

        const getNextPaymentRowHtml = (index) => {
            const paymentOptions = $('#paymentRows .payment-row:first-child .paymentMethodSelect').html();
            return `
                <tr class="payment-row">
                    <td>
                        <select name="payments[${index}][payment_method_id]" class="form-select form-select-sm paymentMethodSelect" required>
                            ${paymentOptions}
                        </select>
                    </td>
                    <td><input type="number" name="payments[${index}][amount]" class="form-control form-control-sm paymentAmount text-end" value="0.00" min="0" step="0.01" required></td>
                    <td>
                        <input type="text" name="payments[${index}][reference]" class="form-control form-control-sm" placeholder="Reference/Transaction ID">
                        <input type="hidden" name="payments[${index}][type]" value="payment">
                        <input type="hidden" name="payments[${index}][account_id]" value="">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm removePaymentRow" title="Remove Payment"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
            `;
        };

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
                totalDiscount = (lineSubtotal * (discountInput / 100));
            } else { // fixed
                // Assuming fixed is per item line
                totalDiscount = discountInput;
            }

            let finalTotal = lineSubtotal - totalDiscount + totalTax;

            $row.find('.lineTotal').text(formatNumber(finalTotal));
            return finalTotal;
        }

        function calculateGrandTotal() {
            let grandTotal = 0;
            $('.item-row').each(function() {
                grandTotal += calculateLineTotal(this);
            });

            // Add Shipping Cost
            let shippingCost = parseFloat($('#shippingCost').val()) || 0;

            grandTotal += shippingCost;

            $('#displayGrandTotal').text(formatNumber(grandTotal));
            $('#totalSaleAmount').val(formatNumber(grandTotal)); // Update hidden field

            calculatePaymentTotals(grandTotal);
            return grandTotal;
        }

        function calculatePaymentTotals(grandTotal = null) {
            if (grandTotal === null) {
                grandTotal = parseFloat($('#totalSaleAmount').val()) || 0;
            }

            let totalPaid = 0;
            $('.paymentAmount').each(function() {
                totalPaid += parseFloat($(this).val()) || 0;
            });

            let balanceDue = grandTotal - totalPaid;

            $('#displayTotalPaid').text(formatNumber(totalPaid));

            // Due amount shown must be absolute, but we need the signed value for the hidden field
            $('#displayBalanceDue').text(formatNumber(Math.abs(balanceDue)));

            // Update hidden fields
            $('#totalPaidAmount').val(formatNumber(totalPaid));
            $('#balanceDueAmount').val(formatNumber(balanceDue));

            // Update styling based on balance
            const $balanceTd = $('#displayBalanceDue').closest('td');
            const $balanceLabel = $('#balanceLabel');
            const $balanceRow = $balanceTd.closest('tr');

            // Reset classes
            $balanceRow.removeClass('bg-warning bg-danger text-white bg-success');
            $balanceLabel.closest('td').removeClass('bg-warning bg-danger text-white bg-success');

            if (balanceDue > 0.01) { // Balance Due
                $balanceLabel.text('Balance Due:');
                $balanceRow.addClass('bg-warning');
                $balanceLabel.closest('td').addClass('bg-warning');
            } else if (balanceDue < -0.01) { // Overpaid / Change
                $balanceLabel.text('Change/Overpaid:');
                $balanceRow.addClass('bg-success text-white');
                $balanceLabel.closest('td').addClass('bg-success text-white');
            } else { // Paid In Full
                $balanceLabel.text('Paid In Full:');
                $balanceRow.addClass('bg-success text-white');
                $balanceLabel.closest('td').addClass('bg-success text-white');
            }
        }

        // --- Event Handlers for Items ---
        $('#itemRows').on('change', '.productSelect', function() {
            const $row = $(this).closest('.item-row');
            const $selectedOption = $(this).find('option:selected');
            const price = $selectedOption.data('price');
            const image = $selectedOption.data('image');

            if (price !== undefined) {
                // If quantity is 0, set it to 1
                if (parseFloat($row.find('.qty').val()) === 0) {
                    $row.find('.qty').val(1);
                }
                $row.find('.chargedPrice').val(formatNumber(price));
            }

            // Handle Image Preview
            const $imgPreview = $row.find('.product-img-preview');
            if (image) {
                $imgPreview.attr('src', image).show();
            } else {
                $imgPreview.hide().attr('src', '');
            }

            calculateGrandTotal();
        });

        $('#itemsTable').on('input change', '.qty, .chargedPrice, .discount, .discountType, .taxAmount', function() {
            calculateGrandTotal();
        });

        $('#shippingCost').on('input', function() {
            calculateGrandTotal();
        });

        $('#addItemRow').on('click', function() {
            const newRowHtml = getNextItemRowHtml(itemIndex);
            $('#itemRows').append(newRowHtml);
            // Ensure newly added row uses the data from the selected product option
            $('#itemRows').find('.item-row:last-child .productSelect').trigger('change');
            itemIndex++;
        });

        $('#itemsTable').on('click', '.removeItemRow', function() {
            if ($('.item-row').length > 1) {
                $(this).closest('tr').remove();
            } else {
                // If this is the last row, just reset the inputs
                const $row = $(this).closest('tr');
                $row.find('select.productSelect').val('');
                $row.find('.chargedPrice, .qty, .discount, .taxAmount').val('0.00');
                $row.find('.product-img-preview').hide().attr('src', '');
            }
            calculateGrandTotal();
        });

        // --- Event Handlers for Payments ---
        $('#paymentsTable').on('input change', '.paymentAmount', function() {
            calculatePaymentTotals();
        });

        $('#addPaymentRow').on('click', function() {
            const newRowHtml = getNextPaymentRowHtml(paymentIndex);
            $('#paymentRows').append(newRowHtml);
            paymentIndex++;
            calculatePaymentTotals();
        });

        $('#paymentsTable').on('click', '.removePaymentRow', function() {
            // Must keep at least one payment row for the form structure
            if ($('.payment-row').length > 1) {
                $(this).closest('tr').remove();
                calculatePaymentTotals();
            } else {
                // Just reset the amount if it's the last row
                $(this).closest('tr').find('.paymentAmount').val('0.00');
                calculatePaymentTotals();
            }
        });

        // --- Form Submission Logic (Re-indexing) ---
        $('#saleForm').on('submit', function(e) {
            // Final calculation before submission to ensure hidden totals are current
            calculateGrandTotal();

            // Re-index item arrays sequentially before submission
            $('#itemRows tr.item-row').each(function(index) {
                $(this).find(':input').each(function() {
                    const name = $(this).attr('name');
                    if (name && name.startsWith('items[')) {
                        $(this).attr('name', name.replace(/items\[\d+\]/, `items[${index}]`));
                    }
                });
            });

            // Re-index payment arrays sequentially before submission
            $('#paymentRows tr.payment-row').each(function(index) {
                $(this).find(':input').each(function() {
                    const name = $(this).attr('name');
                    if (name && name.startsWith('payments[')) {
                        $(this).attr('name', name.replace(/payments\[\d+\]/, `payments[${index}]`));
                    }
                });
            });

            return true;
        });

        // Initial calculation on load
        calculateGrandTotal();
    });
</script>
@endsection
