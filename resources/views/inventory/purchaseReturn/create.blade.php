@extends('layouts.app')

@section('title', 'Create Purchase Return')

@section('content')
<div class="page-content">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bx bx-undo me-2"></i>Create Purchase Return</h4>
        </div>
        <div class="card-body">
            {{-- Modern error card (shows server validation errors in a neat card) --}}
            @if ($errors->any())
                <div class="mb-3">
                    <div class="card border-danger shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <i class="bx bx-error text-danger" style="font-size:28px;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 text-danger">Please fix the following errors</h6>
                                    <ul class="mb-0" style="line-height:1.6;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Laravel session flash messages will be shown via SweetAlert toasts as well --}}
            <form action="{{ route('purchase-returns.store') }}" method="POST" enctype="multipart/form-data" id="purchaseReturnForm">
                @csrf

                {{-- Hidden total that Laravel expects --}}
                <input type="hidden" name="total_return_amount" id="totalReturnAmount" value="{{ old('total_return_amount', '0.00') }}">

                {{-- Purchase & Supplier Details --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-receipt me-2"></i>Return Details</h5>
                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Select Original Purchase <span class="text-danger">*</span></label>
                        <select name="purchase_id" class="form-select @error('purchase_id') is-invalid @enderror" id="purchaseSelect" required>
                            <option value="">Select Purchase</option>
                            @foreach($purchases as $purchase)
                                <option value="{{ $purchase->id }}"
                                        data-supplier-id="{{ $purchase->supplier_id }}"
                                        data-warehouse-id="{{ $purchase->warehouse_id ?? '' }}"
                                        data-total-amount="{{ number_format($purchase->grand_total, 2, '.', '') }}">
                                    {{ $purchase->reference_no }} - {{ $purchase->supplier->company_name ?? $purchase->supplier->name }} (Total: {{ $purchase->grand_total }})
                                </option>
                            @endforeach
                        </select>
                        @error('purchase_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Supplier</label>
                        <input type="hidden" name="supplier_id" id="selectedSupplierId" value="{{ old('supplier_id') }}">
                        <input type="text" id="displaySupplier" class="form-control" readonly placeholder="Select a Purchase to see supplier">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Return Date <span class="text-danger">*</span></label>
                        <input type="date" name="return_date" class="form-control @error('return_date') is-invalid @enderror" value="{{ old('return_date', date('Y-m-d')) }}" required>
                        @error('return_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Dynamic Warehouse Field --}}
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Warehouse</label>
                        <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" id="warehouseSelect">
                            <option value="">Select Warehouse (Optional)</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Reason</label>
                        <input type="text" name="reason" class="form-control" placeholder="Reason for return" value="{{ old('reason') }}">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <hr>

                {{-- RETURN ITEMS - Will be populated by AJAX --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-package me-2"></i>Return Items</h5>
                <p class="text-info" id="itemsPlaceholder">Select a Purchase to load the items for return.</p>

                <div class="table-responsive mb-4" id="itemsTableContainer" style="display: none;">
                    <table class="table table-bordered align-middle" id="returnItemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:250px">Product</th>
                                <th style="width:100px">Qty to Return <span class="text-danger">*</span></th>
                                <th style="width:120px">Unit Price <span class="text-danger">*</span></th>
                                <th style="width:120px">Reason</th>
                                <th class="text-end" style="width:140px">Subtotal</th>
                                <th style="width:80px">Action</th>
                            </tr>
                        </thead>
                        <tbody id="returnItemRows">
                            {{-- AJAX Populated Rows Go Here --}}
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end bg-primary text-white align-middle"><strong>Total Return:</strong></td>
                                <td class="text-end bg-primary text-white align-middle"><strong id="displayReturnTotal">0.00</strong></td>
                                <td class="text-center align-middle"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>

                {{-- INITIAL REFUND PAYMENT --}}
                <h5 class="mb-3 text-primary border-bottom pb-2 pt-2"><i class="bx bx-credit-card me-2"></i>Initial Refund (Optional)</h5>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Amount</label>
                        <input type="number" name="total_refunded" id="totalRefunded" class="form-control" value="{{ old('total_refunded', '0.00') }}" min="0" step="0.01">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Payment Method</label>
                        <select name="initial_payment_method_id" class="form-select">
                            <option value="">Select Method</option>
                            @foreach ($paymentMethods as $method)
                                <option value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Reference</label>
                        <input type="text" name="initial_payment_reference" class="form-control" placeholder="Payment Reference">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4"><i class="bx bx-save me-2"></i>Save Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Include SweetAlert2 for toasts & improved alerts --}}
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        showCloseButton: true,
        timerProgressBar: true,
        timer: 3500,
        customClass: { popup: 'shadow' }
    });

    // Show flash messages (if any) via toasts
    @if (session('success'))
        Toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif

    @if (session('error'))
        Toast.fire({ icon: 'error', title: @json(session('error')) });
    @endif

    // If there were server-side validation errors, show a subtle toast too:
    @if ($errors->any())
        Toast.fire({ icon: 'error', title: 'There are validation errors — please review the highlighted list.' });
    @endif

    // Utility: format numbers to 2 decimals (keeps as string)
    const formatNumber = num => parseFloat(num || 0).toFixed(2);

    // --- helper: reindex rows so Laravel receives items[0] .. items[N]
    function reindexRows() {
        $('#returnItemRows tr.return-item-row').each(function(index) {
            const $row = $(this);
            // product_id
            $row.find('input[name$="[product_id]"]').attr('name', `items[${index}][product_id]`);
            // purchase_item_id (hidden)
            $row.find('input[name$="[purchase_item_id]"]').attr('name', `items[${index}][purchase_item_id]`);
            // quantity
            $row.find('input[name$="[quantity]"]').attr('name', `items[${index}][quantity]`);
            // unit_price
            $row.find('input[name$="[unit_price]"]').attr('name', `items[${index}][unit_price]`);
            // reason
            $row.find('input[name$="[reason]"]').attr('name', `items[${index}][reason]`);
        });
    }

    // calculate a single row subtotal and display it
    function calculateItemSubtotal($row) {
        const qty = parseFloat($row.find('.qty').val()) || 0;
        const price = parseFloat($row.find('.unitPrice').val()) || 0;
        const subtotal = qty * price;
        $row.find('.subtotal').text(formatNumber(subtotal));
        // inline validation indicator for qty
        showInlineQtyValidation($row, qty, parseFloat($row.find('.qty').attr('max')||0));
        return subtotal;
    }

    // inline validation messages for quantity (non-blocking)
    function showInlineQtyValidation($row, qty, maxQty) {
        // remove any previous small text
        $row.find('.qtyHelp').remove();
        if (qty <= 0) {
            $row.find('.qty').addClass('is-invalid');
            $row.find('td').eq(1).append(`<div class="form-text text-danger qtyHelp">Quantity must be at least 0.01</div>`);
        } else if (maxQty > 0 && qty > maxQty) {
            $row.find('.qty').addClass('is-invalid');
            $row.find('td').eq(1).append(`<div class="form-text text-danger qtyHelp">Cannot exceed max ${maxQty}</div>`);
        } else {
            $row.find('.qty').removeClass('is-invalid');
        }
    }

    // calculate overall total, update hidden input and display
    function calculateReturnTotal() {
        let total = 0;
        $('#returnItemRows tr.return-item-row').each(function() {
            total += calculateItemSubtotal($(this));
        });
        $('#displayReturnTotal').text(formatNumber(total));
        $('#totalReturnAmount').val(formatNumber(total));
        return total;
    }

    // reset items UI
    function resetItemsUI() {
        $('#returnItemRows').empty();
        $('#itemsPlaceholder').show();
        $('#itemsTableContainer').hide();
        calculateReturnTotal();
    }

    // AJAX load purchase items for return
    $('#purchaseSelect').change(function() {
        const purchaseId = $(this).val();
        const $selectedOption = $(this).find('option:selected');

        // Reset UI
        resetItemsUI();
        $('#displaySupplier').val('');
        $('#selectedSupplierId').val('');
        $('#warehouseSelect').val('');

        if (!purchaseId) return;

        const supplierId = $selectedOption.data('supplier-id');
        const warehouseId = $selectedOption.data('warehouse-id') || '';
        $('#selectedSupplierId').val(supplierId);

        // try to display supplier name from option text; fallback to empty
        let optText = $selectedOption.text();
        let supplierName = '';
        if (optText.includes(' - ')) {
            supplierName = optText.split(' - ')[1].split(' (Total:')[0].trim();
        } else {
            supplierName = optText;
        }
        $('#displaySupplier').val(supplierName);
        if (warehouseId) $('#warehouseSelect').val(warehouseId);

        // fetch items - ensure route exists and returns purchase_item_id, product_id, product_name, product_sku, unit_cost, max_qty, image_url (optional)
        const url = `/api/purchases/${purchaseId}/items-for-return`;

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            beforeSend() {
                // friendly loading toast (dismiss automatically)
                Toast.fire({ icon: 'info', title: 'Loading items...', timer: 1200 });
            },
            success: function(response) {
                if (!response.items || !response.items.length) {
                    $('#returnItemRows').html('<tr><td colspan="6" class="text-center text-muted">No items available for return on this purchase or this purchase is a service.</td></tr>');
                    $('#itemsPlaceholder').hide();
                    $('#itemsTableContainer').show();
                    calculateReturnTotal();
                    return;
                }

                let rowsHtml = '';
                $.each(response.items, function(i, item) {
                    // ensure API returns item.purchase_item_id
                    const purchaseItemId = item.purchase_item_id ?? item.purchase_item ?? item.id ?? '';
                    const unitPrice = formatNumber(item.unit_cost ?? 0);
                    const maxQty = item.max_qty ?? 0;

                    // NOTE: Default quantity is left blank to enforce user input (quantity must be >= 0.01)
                    rowsHtml += `
                        <tr class="return-item-row">
                            <td>
                                <div class="d-flex align-items-center">
                                    <input type="hidden" name="items[${i}][product_id]" value="${item.product_id}">
                                    <input type="hidden" name="items[${i}][purchase_item_id]" value="${purchaseItemId}">
                                    <div>
                                        <span class="fw-bold">${item.product_name}${item.product_sku ? ' (' + item.product_sku + ')' : ''}</span>
                                        ${item.image_url ? `<div><img src="${item.image_url}" alt="Preview" style="max-width:50px; max-height:50px; object-fit:contain; border:1px solid #ddd; padding:2px; border-radius:4px; margin-top:6px;"></div>` : ''}
                                        <div><small class="text-muted">Max: ${maxQty}</small></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="number" name="items[${i}][quantity]" class="form-control form-control-sm qty text-end" value="" min="0.01" max="${maxQty}" step="0.01" required>
                            </td>
                            <td>
                                <input type="number" name="items[${i}][unit_price]" class="form-control form-control-sm unitPrice text-end" value="${unitPrice}" min="0" step="0.01" required>
                            </td>
                            <td>
                                <input type="text" name="items[${i}][reason]" class="form-control form-control-sm itemReason" placeholder="Optional">
                            </td>
                            <td class="text-end align-middle subtotal fw-bold">0.00</td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-danger btn-sm removeReturnItem" title="Remove Item"><i class="bx bx-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });

                $('#returnItemRows').html(rowsHtml);
                $('#itemsPlaceholder').hide();
                $('#itemsTableContainer').show();
                reindexRows();
                calculateReturnTotal();

                // success toast
                Toast.fire({ icon: 'success', title: 'Items loaded' });
            },
            error: function(xhr) {
                console.error("Error loading purchase items:", xhr);
                // extract message if exists
                let msg = 'Could not load items for the selected purchase.';
                try {
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                } catch(e) {}
                Toast.fire({ icon: 'error', title: msg });
                resetItemsUI();
            }
        });
    });

    // change handlers for qty & price
    $('#returnItemsTable').on('input', '.qty, .unitPrice', function() {
        const $input = $(this);
        const maxQty = parseFloat($input.attr('max')) || 0;
        const currentQty = parseFloat($input.val()) || 0;

        if (maxQty > 0 && currentQty > maxQty) {
            // non-blocking toast + clamp
            Toast.fire({ icon: 'warning', title: `Quantity cannot exceed the maximum: ${maxQty}` });
            $input.val(maxQty);
        }

        calculateReturnTotal();
    });

    // remove row
    $('#returnItemsTable').on('click', '.removeReturnItem', function() {
        $(this).closest('tr').remove();
        reindexRows();
        calculateReturnTotal();

        if ($('#returnItemRows tr.return-item-row').length === 0) {
            // Reset everything if no rows remain (optional UX)
            $('#itemsPlaceholder').show();
            $('#itemsTableContainer').hide();
            $('#purchaseSelect').val('');
            $('#displaySupplier').val('');
            $('#selectedSupplierId').val('');
            $('#warehouseSelect').val('');
        }
    });

    // On form submit ensure total >= 0.01 and at least one item row exists
    $('#purchaseReturnForm').on('submit', function(e) {
        const total = parseFloat($('#totalReturnAmount').val()) || 0;
        const rowCount = $('#returnItemRows tr.return-item-row').length;

        if (rowCount === 0) {
            e.preventDefault();
            Toast.fire({ icon: 'warning', title: 'Please select at least one item to return.' });
            return false;
        }

        // Ensure every row has a positive quantity >= 0.01
        let invalidRow = null;
        $('#returnItemRows tr.return-item-row').each(function() {
            const $row = $(this);
            const qty = parseFloat($row.find('.qty').val()) || 0;
            const maxQty = parseFloat($row.find('.qty').attr('max')) || 0;

            if (qty < 0.01) {
                invalidRow = {reason: 'qty', row: $row, message: 'Quantity must be at least 0.01'};
                return false; // break each loop
            }
            if (maxQty > 0 && qty > maxQty) {
                invalidRow = {reason: 'qty_max', row: $row, message: `Quantity cannot exceed max ${maxQty}`};
                return false; // break each loop
            }
        });

        if (invalidRow) {
            e.preventDefault();
            // highlight the problem and show toast
            invalidRow.row.find('.qty').addClass('is-invalid');
            Toast.fire({ icon: 'error', title: invalidRow.message });
            return false;
        }

        if (total < 0.01) {
            e.preventDefault();
            Toast.fire({ icon: 'warning', title: 'Total return amount must be at least 0.01. Please enter quantities/prices for items to return.' });
            return false;
        }

        // final reindex (safety)
        reindexRows();
        // ensure totalReturnAmount is up to date
        calculateReturnTotal();
        // Show a saving toast (optional) and allow form to submit normally
        Toast.fire({ icon: 'info', title: 'Saving return...' });
        return true;
    });

    // initial total calc
    calculateReturnTotal();
});
</script>
@endsection
