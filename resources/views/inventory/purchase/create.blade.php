@extends('layouts.app')

@section('title', 'Purchases Create')

@section('content')
    <div class="page-content">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create New Purchase</h4>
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

                <form action="{{ route('purchases.store') }}" method="POST" enctype="multipart/form-data" id="purchaseForm">
                    @csrf

                    {{-- Reference Number & Purchase Details --}}
                    <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-receipt me-2"></i>Purchase Details
                    </h5>
                    <div class="row mb-3">

                        {{-- Supplier --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror"
                                required>
                                <option value="">Select Supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->company_name ?? $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Warehouse --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Warehouse</label>
                            <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror">
                                <option value="">Select Warehouse (Optional)</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}"
                                        {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('warehouse_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Purchase Date --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" name="purchase_date"
                                class="form-control @error('purchase_date') is-invalid @enderror"
                                value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                            @error('purchase_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        {{-- Status --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                {{-- Loop through the $statuses array passed from the controller --}}
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Invoice Number --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Invoice Number</label>
                            <input type="text" name="invoice_no" class="form-control" value="{{ old('invoice_no') }}">
                            @error('invoice_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Reference Number (Auto-Generated) --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Reference Number</label>
                            <input type="text" name="reference_no" id="referenceNo" class="form-control"
                                value="{{ old('reference_no', 'PUR-' . date('Ymd') . '-' . strtoupper(substr(md5(time()), 0, 6))) }}">
                            @error('reference_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Attachment --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Attachment</label>
                            <input type="file" name="attachment" class="form-control" accept=".pdf,.jpg,.png">
                        </div>
                    </div>

                    {{-- Currency & Exchange --}}
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Currency</label>
                            <select name="currency_id" class="form-select @error('currency_id') is-invalid @enderror">
                                <option value="">Default</option>
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}"
                                        {{ old('currency_id') == $currency->id ? 'selected' : '' }}>
                                        {{ $currency->code }} - {{ $currency->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Exchange Rate</label>
                            <input type="number" name="exchange_rate" class="form-control"
                                value="{{ old('exchange_rate', 1) }}" step="0.0001" min="0.0001">
                        </div>
                    </div>

                    {{-- NOTES --}}
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label fw-bold">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    ---

                    {{-- PURCHASE ITEMS --}}
                    <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-package me-2"></i>Purchase Items
                    </h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:260px">Product</th>
                                    <th style="width:100px">Quantity <span class="text-danger">*</span></th>
                                    <th style="width:120px">Unit Price <span class="text-danger">*</span></th>
                                    <th style="width:120px">Discount</th>
                                    <th style="width:120px">Tax</th>
                                    <th class="text-end" style="width:140px">Subtotal</th>
                                    <th style="width:80px">Action</th>
                                </tr>
                            </thead>
                            <tbody id="itemRows">
                                {{-- Initial Item Row Template --}}
                                <tr class="item-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{-- Product Select --}}
                                            <select name="items[0][product_id]" class="form-select productSelect me-2"
                                                required>
                                                <option value="">Select Product</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        data-cost="{{ number_format($product->purchase_price ?? 0, 2, '.', '') }}"
                                                        data-image="{{ $product->image_url ?? ($product->image ?? '') }}">
                                                        {{ $product->name }}
                                                        {{ $product->sku ? '(' . $product->sku . ')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            {{-- Image Preview --}}
                                            <img src="" alt="Preview" class="product-img-preview"
                                                style="max-width:50px; max-height:50px; display:none; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px;">
                                        </div>
                                    </td>
                                    <td><input type="number" name="items[0][quantity]"
                                            class="form-control form-control-sm qty text-end" value="1"
                                            min="0.01" step="0.01" required></td>
                                    <td><input type="number" name="items[0][unit_price]"
                                            class="form-control form-control-sm cost text-end" value="0.00"
                                            min="0" step="0.01" required></td>
                                    <td><input type="number" name="items[0][discount]"
                                            class="form-control form-control-sm discount text-end" value="0.00"
                                            min="0" step="0.01"></td>
                                    <td><input type="number" name="items[0][tax_amount]"
                                            class="form-control form-control-sm tax text-end" value="0.00"
                                            min="0" step="0.01"></td>
                                    <td class="text-end align-middle subtotal fw-bold">0.00</td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-danger btn-sm removeItemRow"
                                            title="Remove Item"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-end bg-light align-middle">Delivery Cost:</td>
                                    <td class="align-middle">
                                        <input type="number" name="delivery_cost" id="deliveryCost"
                                            class="form-control form-control-sm text-end" value="0.00" min="0"
                                            step="0.01">
                                    </td>
                                    <td class="align-middle"></td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-end bg-primary text-white align-middle"><strong>Total
                                            Amount:</strong></td>
                                    <td class="text-end bg-primary text-white align-middle">
                                        <strong id="displayGrandTotal" class="h5 mb-0">0.00</strong>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-success btn-sm" id="addItemRow"
                                            title="Add Item"><i class="bx bx-plus"></i> Add</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    ---

                    {{-- PAYMENT TRANSACTIONS --}}
                    <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-credit-card me-2"></i>Payments
                    </h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle" id="paymentsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:160px">Date <span class="text-danger">*</span></th>
                                    <th>Method <span class="text-danger">*</span></th>
                                    <th style="width:160px">Amount <span class="text-danger">*</span></th>
                                    <th style="width:80px">Action</th>
                                </tr>
                            </thead>
                            <tbody id="paymentRows">
                                {{-- Initial Payment Row Template --}}
                                <tr class="payment-row">
                                    <td><input type="date" name="payments[0][date]"
                                            class="form-control form-control-sm paymentDate" value="{{ date('Y-m-d') }}"
                                            required></td>
                                    <td>
                                        <select name="payments[0][payment_method_id]"
                                            class="form-select form-select-sm paymentMethodSelect" required>
                                            <option value="">Select Method</option>
                                            @foreach ($paymentMethods as $method)
                                                <option value="{{ $method->id }}">{{ $method->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" name="payments[0][amount]"
                                            class="form-control form-control-sm paymentAmount text-end" value="0.00"
                                            min="0" step="0.01" required></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removePaymentRow"
                                            title="Remove Payment"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-end bg-light align-middle"><strong>Total Paid:</strong>
                                    </td>
                                    <td class="bg-light text-end align-middle"><strong id="displayTotalPaid"
                                            class="h6 mb-0">0.00</strong></td>
                                    <td class="text-center align-middle"><button type="button"
                                            class="btn btn-info btn-sm" id="addPaymentRow" title="Add Payment"><i
                                                class="bx bx-plus"></i> Add</button></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end bg-warning align-middle"><strong
                                            id="balanceLabel">Balance Due:</strong></td>
                                    <td class="bg-warning text-end align-middle"><strong id="displayBalanceDue"
                                            class="h6 mb-0">0.00</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success px-4"><i class="bx bx-save me-2"></i>Save
                            Purchase</button>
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
                    <td><input type="number" name="items[${index}][unit_price]" class="form-control form-control-sm cost text-end" value="0.00" min="0" step="0.01" required></td>
                    <td><input type="number" name="items[${index}][discount]" class="form-control form-control-sm discount text-end" value="0.00" min="0" step="0.01"></td>
                    <td><input type="number" name="items[${index}][tax_amount]" class="form-control form-control-sm tax text-end" value="0.00" min="0" step="0.01"></td>
                    <td class="text-end align-middle subtotal fw-bold">0.00</td>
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
                    <td><input type="date" name="payments[${index}][date]" class="form-control form-control-sm paymentDate" value="{{ date('Y-m-d') }}" required></td>
                    <td>
                        <select name="payments[${index}][payment_method_id]" class="form-select form-select-sm paymentMethodSelect" required>
                            ${paymentOptions}
                        </select>
                    </td>
                    <td><input type="number" name="payments[${index}][amount]" class="form-control form-control-sm paymentAmount text-end" value="0.00" min="0" step="0.01" required></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm removePaymentRow" title="Remove Payment"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
            `;
            };

            // --- Core Calculation Logic ---
            function calculateItemSubtotal(row) {
                const $row = $(row);
                let qty = parseFloat($row.find('.qty').val()) || 0;
                let cost = parseFloat($row.find('.cost').val()) || 0;
                let discount = parseFloat($row.find('.discount').val()) || 0;
                let tax = parseFloat($row.find('.tax').val()) || 0; // Corrected selector to .tax

                // Subtotal Calculation: (Qty * Cost) - Discount + Tax
                let subtotal = (qty * cost) - discount + tax;

                $row.find('.subtotal').text(formatNumber(subtotal));
                return subtotal;
            }

            function calculateGrandTotal() {
                let grandTotal = 0;
                $('.item-row').each(function() {
                    grandTotal += calculateItemSubtotal(this);
                });

                // Add Delivery Cost
                let deliveryCost = parseFloat($('#deliveryCost').val()) || 0;

                grandTotal += deliveryCost;

                $('#displayGrandTotal').text(formatNumber(grandTotal));

                calculatePaymentTotals(grandTotal);
                return grandTotal;
            }

            function calculatePaymentTotals(grandTotal = null) {
                if (grandTotal === null) {
                    grandTotal = calculateGrandTotal();
                }

                let totalPaid = 0;
                $('.paymentAmount').each(function() {
                    totalPaid += parseFloat($(this).val()) || 0;
                });

                let balanceDue = grandTotal - totalPaid;

                $('#displayTotalPaid').text(formatNumber(totalPaid));
                $('#displayBalanceDue').text(formatNumber(Math.abs(balanceDue)));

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
                } else if (balanceDue < -0.01) { // Overpaid (Allow a small tolerance for floating point)
                    $balanceLabel.text('Overpaid:');
                    $balanceRow.addClass('bg-danger text-white');
                    $balanceLabel.closest('td').addClass('bg-danger text-white');
                } else { // Paid In Full (or very close)
                    $balanceLabel.text('Paid In Full:');
                    $balanceRow.addClass('bg-success text-white');
                    $balanceLabel.closest('td').addClass('bg-success text-white');
                }
            }

            // --- Event Handlers for Items ---
            $('#itemRows').on('change', '.productSelect', function() {
                const $row = $(this).closest('.item-row');
                const $selectedOption = $(this).find('option:selected');
                const cost = $selectedOption.data('cost');
                const image = $selectedOption.data('image');

                if (cost !== undefined) {
                    $row.find('.cost').val(formatNumber(cost));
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

            $('#itemsTable').on('input', '.qty, .cost, .discount, .tax', function() {
                calculateGrandTotal();
            });

            $('#deliveryCost').on('input', function() {
                calculateGrandTotal();
            });

            $('#addItemRow').on('click', function() {
                const newRowHtml = getNextItemRowHtml(itemIndex);
                $('#itemRows').append(newRowHtml);
                itemIndex++;
                // Call change event on newly added productSelect to trigger initial calculation if needed
                $('#itemRows').find('.item-row:last-child .productSelect').trigger('change');
            });

            $('#itemsTable').on('click', '.removeItemRow', function() {
                if ($('.item-row').length > 1) {
                    $(this).closest('tr').remove();
                    calculateGrandTotal();
                } else {
                    alert('A purchase must contain at least one item.');
                }
            });

            // --- Event Handlers for Payments ---
            $('#paymentsTable').on('input', '.paymentAmount', function() {
                calculatePaymentTotals();
            });

            $('#addPaymentRow').on('click', function() {
                const newRowHtml = getNextPaymentRowHtml(paymentIndex);
                $('#paymentRows').append(newRowHtml);
                paymentIndex++;
                calculatePaymentTotals(); // Recalculate totals
            });

            $('#paymentsTable').on('click', '.removePaymentRow', function() {
                $(this).closest('tr').remove();
                calculatePaymentTotals();
            });

            // Initial calculation on load
            calculateGrandTotal();
        });
    </script>
@endsection
